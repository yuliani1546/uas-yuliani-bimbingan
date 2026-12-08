import { computed, ref } from 'vue';
import { ambilDaftarPengajuan } from '../api/pengajuan';

export const pilihanStatus = [
  { nilai: 'semua', label: 'Semua' },
  { nilai: 'menunggu', label: 'Menunggu' },
  { nilai: 'disetujui', label: 'Disetujui' },
  { nilai: 'ditolak', label: 'Ditolak' },
  { nilai: 'dibatalkan', label: 'Dibatalkan' },
];

export function useDaftarPengajuanKaprodi() {
  const daftarPengajuan = ref([]);
  const filterStatus = ref('semua');
  const sedangMemuat = ref(true);
  const pesanGalat = ref('');
  const pesanAksi = ref('');

  const labelFilter = computed(
    () =>
      pilihanStatus.find((pilihan) => pilihan.nilai === filterStatus.value)?.label.toLowerCase() ??
      'ini',
  );

  async function muatPengajuan({ tampilkanMemuat = true } = {}) {
    if (tampilkanMemuat) {
      sedangMemuat.value = true;
    }

    pesanGalat.value = '';

    try {
      const filter = filterStatus.value === 'semua' ? {} : { status: filterStatus.value };
      daftarPengajuan.value = await ambilDaftarPengajuan(filter);
    } catch (kesalahan) {
      pesanGalat.value =
        kesalahan.response?.data?.message ??
        'Tidak dapat memuat daftar pengajuan. Periksa koneksi lalu coba lagi.';
    } finally {
      if (tampilkanMemuat) {
        sedangMemuat.value = false;
      }
    }
  }

  async function gantiFilter(nilai) {
    if (filterStatus.value === nilai || sedangMemuat.value) {
      return;
    }

    filterStatus.value = nilai;
    pesanAksi.value = '';
    await muatPengajuan();
  }

  function aturPesanAksi(pesan) {
    pesanAksi.value = pesan;
  }

  return {
    daftarPengajuan,
    filterStatus,
    sedangMemuat,
    pesanGalat,
    pesanAksi,
    labelFilter,
    muatPengajuan,
    gantiFilter,
    aturPesanAksi,
  };
}
