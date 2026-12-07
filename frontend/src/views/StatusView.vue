<script setup>
import { computed, onMounted, ref } from 'vue';
import { RouterLink } from 'vue-router';
import AppLayout from '../layouts/AppLayout.vue';
import DetailPengajuan from '../components/DetailPengajuan.vue';
import LinimasaStatus from '../components/LinimasaStatus.vue';
import RiwayatPengajuan from '../components/RiwayatPengajuan.vue';
import { ambilPengajuanSaya, batalkanPengajuan } from '../api/pengajuan';
import { useToastStore } from '../stores/toast';

const toastStore = useToastStore();

const daftarPengajuan = ref([]);
const sedangMemuat = ref(true);
const sedangMembatalkan = ref(false);
const pesanGalat = ref('');

const pengajuanTerbaru = computed(() => daftarPengajuan.value[0] ?? null);
const daftarRiwayat = computed(() => daftarPengajuan.value.slice(1));

async function muatStatus() {
  sedangMemuat.value = true;
  pesanGalat.value = '';

  try {
    daftarPengajuan.value = await ambilPengajuanSaya();
  } catch (kesalahan) {
    pesanGalat.value =
      kesalahan.response?.data?.message ??
      'Tidak dapat memuat status pengajuan. Periksa koneksi lalu coba lagi.';
  } finally {
    sedangMemuat.value = false;
  }
}

async function batalkanPengajuanTerbaru() {
  const pengajuan = pengajuanTerbaru.value;

  if (!pengajuan || sedangMembatalkan.value) {
    return;
  }

  const yakin = window.confirm(
    'Batalkan pengajuan ini? Status akan berubah menjadi dibatalkan.',
  );

  if (!yakin) {
    return;
  }

  sedangMembatalkan.value = true;

  try {
    const diperbarui = await batalkanPengajuan(pengajuan.id);

    daftarPengajuan.value = daftarPengajuan.value.map((item) =>
      item.id === diperbarui.id ? diperbarui : item,
    );
    toastStore.tampilkan('Pengajuan dibatalkan', 'success');
  } catch (kesalahan) {
    if (!kesalahan.response) {
      toastStore.tampilkan(
        'Pengajuan gagal dibatalkan. Periksa koneksi lalu coba lagi.',
        'error',
      );
    }
  } finally {
    sedangMembatalkan.value = false;
  }
}

onMounted(muatStatus);
</script>

<template>
  <AppLayout>
    <div class="status-page">
      <header class="page-intro">
        <p class="page-intro__eyebrow">Ruang mahasiswa</p>
        <h2>Status Pengajuan</h2>
        <p>
          Pantau status usulan judul tugas akhir Anda dan lihat perkembangan proses
          persetujuannya.
        </p>
      </header>

      <div v-if="sedangMemuat" class="status-state status-state--memuat" role="status" aria-live="polite">
        <span class="status-state__spinner" aria-hidden="true"></span>
        <p>Memuat status pengajuan...</p>
      </div>

      <section v-else-if="pesanGalat" class="status-state status-state--galat" role="alert">
        <h3 class="status-state__judul">Status pengajuan gagal dimuat</h3>
        <p>{{ pesanGalat }}</p>
        <button type="button" class="status-tombol" @click="muatStatus">Coba lagi</button>
      </section>

      <section v-else-if="!pengajuanTerbaru" class="status-kosong">
        <p class="status-kosong__eyebrow">Belum ada pengajuan</p>
        <h3>Anda belum mengajukan judul tugas akhir</h3>
        <p class="status-kosong__catatan">
          Pilih dosen pembimbing dan kirim usulan judul untuk memulai proses bimbingan.
        </p>
        <RouterLink class="status-tombol" to="/pengajuan">Ajukan Judul</RouterLink>
      </section>

      <div v-else class="status-grid">
        <DetailPengajuan
          :pengajuan="pengajuanTerbaru"
          :sedang-membatalkan="sedangMembatalkan"
          @batalkan="batalkanPengajuanTerbaru"
        />
        <LinimasaStatus :status="pengajuanTerbaru.status" />
      </div>

      <RiwayatPengajuan v-if="pengajuanTerbaru && daftarRiwayat.length" :daftar="daftarRiwayat" />
    </div>
  </AppLayout>
</template>

<style scoped src="../styles/status.css"></style>
