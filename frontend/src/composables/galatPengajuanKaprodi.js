export async function tanganiGalatPengajuan(
  kesalahan,
  { muatUlang, aturPesanAksi, toastStore },
) {
  const respons = kesalahan.response;

  if (!respons) {
    toastStore.tampilkan(
      'Tidak dapat terhubung ke server. Periksa koneksi lalu coba lagi.',
      'error',
    );
    return;
  }

  const kode = respons.data?.code;

  if (kode === 'KUOTA_PENUH') {
    const pesan = respons.data?.message ?? 'Kuota bimbingan dosen ini sudah penuh.';
    aturPesanAksi(`${pesan} Daftar pengajuan dimuat ulang.`);
    await muatUlang({ tampilkanMemuat: false });
  } else if (kode === 'PENGAJUAN_SUDAH_DIPROSES') {
    const pesan = respons.data?.message ?? 'Pengajuan ini sudah diproses.';
    aturPesanAksi(`${pesan} Daftar pengajuan dimuat ulang.`);
    await muatUlang({ tampilkanMemuat: false });
  } else if (respons.status >= 500) {
    toastStore.tampilkan('Terjadi kesalahan pada server. Coba lagi.', 'error');
  }
}
