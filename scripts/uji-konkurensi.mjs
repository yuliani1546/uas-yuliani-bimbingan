#!/usr/bin/env node
import { spawn, spawnSync } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import net from 'node:net';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const HOST = '127.0.0.1';
const PORT_AWAL = 8001;
const JUMLAH_SERVER = 10;
const NAMA_DOSEN = 'Dr. Rizky Maulana, M.T.';
const KREDENSIAL_KAPRODI = {
  username: '198001012005011001',
  password: 'kaprodi123',
};
const BATAS_SIAP_MS = 30000;
const BATAS_PERMINTAAN_MS = 30000;
const JEDA_POLL_MS = 250;

const direktoriBackend = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', 'backend');
const daftarServer = [];
let pembersihanDijalankan = false;

function jeda(milidetik) {
  return new Promise((selesai) => setTimeout(selesai, milidetik));
}

function bacaEnv(nama) {
  const berkasEnv = path.join(direktoriBackend, '.env');
  if (!existsSync(berkasEnv)) {
    return '(tidak ada .env)';
  }

  const baris = readFileSync(berkasEnv, 'utf8')
    .split(/\r?\n/)
    .find((isi) => isi.startsWith(`${nama}=`));

  return baris === undefined ? '(tidak diatur)' : baris.slice(nama.length + 1).trim();
}

function tampilkanPeringatan() {
  const appEnv = bacaEnv('APP_ENV');
  const database = bacaEnv('DB_DATABASE');
  const alamatDatabase = `${bacaEnv('DB_HOST')}:${bacaEnv('DB_PORT')}`;

  console.log('='.repeat(68));
  console.log('PERINGATAN: UJI KONKURENSI MEMAKAI DATABASE UTAMA');
  console.log(`Database   : ${database} (${alamatDatabase}), APP_ENV=${appEnv}`);
  console.log('Skrip ini MENGHAPUS SELURUH DATA lewat POST /api/demo/reset');
  console.log('sebelum pengujian. Jangan jalankan jika data itu penting.');
  console.log('='.repeat(68));
  console.log('');

  if (appEnv === 'production') {
    throw new Error('APP_ENV=production: endpoint reset demo tidak aktif, skrip dihentikan.');
  }
}

function portTerpakai(port) {
  return new Promise((selesai) => {
    const soket = net.createConnection({ host: HOST, port });
    const tutup = (terpakai) => {
      soket.removeAllListeners();
      soket.destroy();
      selesai(terpakai);
    };

    soket.setTimeout(500);
    soket.once('connect', () => tutup(true));
    soket.once('timeout', () => tutup(false));
    soket.once('error', () => tutup(false));
  });
}

async function pastikanPortKosong() {
  const daftarPort = Array.from({ length: JUMLAH_SERVER }, (_, indeks) => PORT_AWAL + indeks);
  const hasil = await Promise.all(
    daftarPort.map(async (port) => ({ port, terpakai: await portTerpakai(port) }))
  );
  const portDipakai = hasil.filter((baris) => baris.terpakai).map((baris) => baris.port);

  if (portDipakai.length > 0) {
    throw new Error(`Port berikut sudah dipakai: ${portDipakai.join(', ')}. Hentikan proses itu dulu.`);
  }
}

function mulaiServer(port) {
  const proses = spawn('php', ['artisan', 'serve', `--host=${HOST}`, `--port=${port}`], {
    cwd: direktoriBackend,
    env: { ...process.env, PHP_CLI_SERVER_WORKERS: '1' },
    stdio: ['ignore', 'pipe', 'pipe'],
    windowsHide: true,
  });

  const server = { port, proses, keluaran: [], kodeKeluar: null };
  const catatKeluaran = (potongan) => {
    for (const baris of potongan.toString().split(/\r?\n/)) {
      if (baris.trim() !== '') {
        server.keluaran.push(baris.trim());
      }
    }
    if (server.keluaran.length > 12) {
      server.keluaran.splice(0, server.keluaran.length - 12);
    }
  };

  proses.stdout.on('data', catatKeluaran);
  proses.stderr.on('data', catatKeluaran);
  proses.once('error', (kesalahan) => {
    server.keluaran.push(`Gagal menjalankan PHP: ${kesalahan.message}`);
    server.kodeKeluar = -1;
  });
  proses.once('exit', (kode) => {
    server.kodeKeluar = kode;
  });

  daftarServer.push(server);
  return server;
}

async function serverSiap(port) {
  try {
    const respons = await fetch(`http://${HOST}:${port}/up`, { signal: AbortSignal.timeout(1000) });
    return respons.ok;
  } catch (kesalahan) {
    return false;
  }
}

async function tungguServerSiap(server) {
  const batas = Date.now() + BATAS_SIAP_MS;

  while (Date.now() < batas) {
    if (server.kodeKeluar !== null) {
      throw new Error(`Server port ${server.port} berhenti sebelum siap.\n${server.keluaran.join('\n')}`);
    }
    if (await serverSiap(server.port)) {
      return;
    }
    await jeda(JEDA_POLL_MS);
  }

  throw new Error(
    `Server port ${server.port} tidak siap dalam ${BATAS_SIAP_MS / 1000} detik.\n${server.keluaran.join('\n')}`
  );
}

async function panggilApi(port, metode, jalur, opsi = {}) {
  const headers = { Accept: 'application/json' };
  if (opsi.token) {
    headers.Authorization = `Bearer ${opsi.token}`;
  }
  if (opsi.body !== undefined) {
    headers['Content-Type'] = 'application/json';
  }

  const respons = await fetch(`http://${HOST}:${port}/api${jalur}`, {
    method: metode,
    headers,
    body: opsi.body === undefined ? undefined : JSON.stringify(opsi.body),
    signal: AbortSignal.timeout(BATAS_PERMINTAAN_MS),
  });
  const teks = await respons.text();
  let muatan = null;
  try {
    muatan = teks === '' ? null : JSON.parse(teks);
  } catch (kesalahan) {
    muatan = null;
  }

  return { port, status: respons.status, ok: respons.ok, muatan, teks };
}

function pesanKesalahan(respons) {
  return respons.muatan?.message ?? respons.teks ?? '(tanpa pesan)';
}

async function loginKaprodi(port) {
  const respons = await panggilApi(port, 'POST', '/login', { body: KREDENSIAL_KAPRODI });
  if (!respons.ok) {
    throw new Error(`Login Kaprodi gagal (HTTP ${respons.status}): ${pesanKesalahan(respons)}`);
  }

  return respons.muatan.data.token;
}

async function ambilDosenRizky(port, token) {
  const respons = await panggilApi(port, 'GET', '/dosen', { token });
  if (!respons.ok) {
    throw new Error(`Gagal mengambil daftar dosen: ${pesanKesalahan(respons)}`);
  }

  const dosen = respons.muatan.data.find((profil) => profil.nama === NAMA_DOSEN);
  if (dosen === undefined) {
    throw new Error(`Dosen ${NAMA_DOSEN} tidak ditemukan.`);
  }

  return dosen;
}

async function ambilPengajuan(port, token, status, dosenId) {
  const jalur = `/pengajuan?status=${encodeURIComponent(status)}&dosen_id=${dosenId}`;
  const respons = await panggilApi(port, 'GET', jalur, { token });
  if (!respons.ok) {
    throw new Error(`Gagal mengambil pengajuan ${status}: ${pesanKesalahan(respons)}`);
  }

  return respons.muatan.data;
}

async function kirimPersetujuan(port, token, pengajuan) {
  const mulai = Date.now();

  try {
    const respons = await panggilApi(port, 'POST', `/pengajuan/${pengajuan.id}/setujui`, { token });
    const kode = respons.muatan?.code ?? (respons.ok ? 'OK' : '-');

    return {
      port,
      pengajuanId: pengajuan.id,
      status: respons.status,
      kode,
      pesan: pesanKesalahan(respons),
      durasiMs: Date.now() - mulai,
      sukses: respons.ok,
      kuotaPenuh: respons.status === 409 && kode === 'KUOTA_PENUH',
    };
  } catch (kesalahan) {
    return {
      port,
      pengajuanId: pengajuan.id,
      status: 0,
      kode: 'ERROR',
      pesan: kesalahan.message,
      durasiMs: Date.now() - mulai,
      sukses: false,
      kuotaPenuh: false,
    };
  }
}

function cetakHasil(hasil) {
  console.log('Hasil per permintaan:');
  console.log('Port | HTTP | Code            | ms   | Pengajuan');
  console.log('-----+------+-----------------+------+----------');

  for (const baris of hasil) {
    console.log(
      `${String(baris.port).padEnd(4)} | ${String(baris.status).padEnd(4)} | ` +
        `${baris.kode.padEnd(15)} | ${String(baris.durasiMs).padEnd(4)} | ${baris.pengajuanId}`
    );
  }
}

async function verifikasiAkhir(port, token) {
  const dosen = await ambilDosenRizky(port, token);
  const disetujui = await ambilPengajuan(port, token, 'disetujui', dosen.id);
  const menunggu = await ambilPengajuan(port, token, 'menunggu', dosen.id);

  return { dosen, jumlahDisetujui: disetujui.length, jumlahMenunggu: menunggu.length };
}

function hentikanServer(server) {
  if (server.proses.exitCode !== null || server.proses.killed) {
    return;
  }

  if (process.platform === 'win32') {
    spawnSync('taskkill', ['/PID', String(server.proses.pid), '/T', '/F'], {
      stdio: 'ignore',
      windowsHide: true,
    });
    return;
  }

  server.proses.kill('SIGTERM');
}

function bersihkanSemuaServer() {
  if (pembersihanDijalankan) {
    return;
  }
  pembersihanDijalankan = true;

  if (daftarServer.length > 0) {
    console.log('\nMenghentikan semua server...');
  }
  for (const server of daftarServer) {
    hentikanServer(server);
  }
  daftarServer.length = 0;
}

async function jalankanPengujian() {
  tampilkanPeringatan();
  await pastikanPortKosong();

  console.log(
    `Menjalankan ${JUMLAH_SERVER} instance php artisan serve di port ${PORT_AWAL}-${PORT_AWAL + JUMLAH_SERVER - 1}...`
  );
  const server = Array.from({ length: JUMLAH_SERVER }, (_, indeks) => mulaiServer(PORT_AWAL + indeks));
  await Promise.all(server.map(tungguServerSiap));
  console.log('Semua server siap.\n');

  const portUtama = PORT_AWAL;
  console.log('Login Kaprodi dan reset data demo...');
  const tokenAwal = await loginKaprodi(portUtama);
  const reset = await panggilApi(portUtama, 'POST', '/demo/reset', { token: tokenAwal });
  if (!reset.ok) {
    throw new Error(`Reset demo gagal (HTTP ${reset.status}): ${pesanKesalahan(reset)}`);
  }
  console.log(`${reset.muatan?.message ?? 'Data demo direset.'}\n`);

  const token = await loginKaprodi(portUtama);
  const dosen = await ambilDosenRizky(portUtama, token);
  if (dosen.kuota_maks !== 5 || dosen.kuota_terisi !== 0) {
    throw new Error(
      `Prasyarat gagal: kuota ${NAMA_DOSEN} = ${dosen.kuota_terisi}/${dosen.kuota_maks}, harus 0/5.`
    );
  }

  const daftarMenunggu = await ambilPengajuan(portUtama, token, 'menunggu', dosen.id);
  if (daftarMenunggu.length !== JUMLAH_SERVER) {
    throw new Error(
      `Prasyarat gagal: pengajuan menunggu ${NAMA_DOSEN} = ${daftarMenunggu.length}, harus ${JUMLAH_SERVER}.`
    );
  }
  console.log(
    `Dosen: ${dosen.nama} | kuota ${dosen.kuota_terisi}/${dosen.kuota_maks} | ` +
      `${daftarMenunggu.length} pengajuan menunggu.`
  );
  console.log(`Mengirim ${JUMLAH_SERVER} persetujuan serentak...\n`);

  const hasil = await Promise.all(
    daftarMenunggu.map((pengajuan, indeks) =>
      kirimPersetujuan(PORT_AWAL + indeks, token, pengajuan)
    )
  );

  cetakHasil(hasil);

  const jumlahSukses = hasil.filter((baris) => baris.sukses).length;
  const jumlahKuotaPenuh = hasil.filter((baris) => baris.kuotaPenuh).length;
  const jumlahLain = hasil.length - jumlahSukses - jumlahKuotaPenuh;
  console.log(
    `\nRingkasan: ${jumlahSukses} sukses, ${jumlahKuotaPenuh} KUOTA_PENUH, ${jumlahLain} hasil lain.`
  );

  const akhir = await verifikasiAkhir(portUtama, token);
  console.log(
    `Verifikasi API: kuota_terisi = ${akhir.dosen.kuota_terisi}/${akhir.dosen.kuota_maks}, ` +
      `disetujui = ${akhir.jumlahDisetujui}, menunggu = ${akhir.jumlahMenunggu}.`
  );

  const sesuaiHarapan =
    hasil.length === JUMLAH_SERVER &&
    jumlahSukses === 5 &&
    jumlahKuotaPenuh === 5 &&
    akhir.dosen.kuota_terisi === 5 &&
    akhir.dosen.kuota_maks === 5 &&
    akhir.jumlahDisetujui === 5 &&
    akhir.jumlahMenunggu === 5;

  if (sesuaiHarapan) {
    console.log('\nHASIL: LULUS - tepat 5 persetujuan berhasil dan 5 ditolak KUOTA_PENUH.');
    return 0;
  }

  console.log('\nHASIL: GAGAL - hasil bukan tepat 5 sukses dan 5 KUOTA_PENUH.');
  return 1;
}

function selesaikan(kodeKeluar) {
  bersihkanSemuaServer();
  process.exit(kodeKeluar);
}

process.once('SIGINT', () => selesaikan(130));
process.once('SIGTERM', () => selesaikan(143));

try {
  selesaikan(await jalankanPengujian());
} catch (kesalahan) {
  console.error(`\nERROR: ${kesalahan.message}`);
  selesaikan(1);
}
