<script setup>
import { computed, onMounted, ref } from 'vue';
import { RouterLink } from 'vue-router';
import DosenCard from '../components/DosenCard.vue';
import StatusBadge from '../components/StatusBadge.vue';
import AppLayout from '../layouts/AppLayout.vue';
import { ambilDaftarDosen } from '../api/dosen';
import { ambilPengajuanSaya } from '../api/pengajuan';
import { useAuthStore } from '../stores/auth';

const authStore = useAuthStore();
const daftarPengajuan = ref([]);
const daftarDosen = ref([]);
const sedangMemuat = ref(true);
const pesanGalat = ref('');

const namaPengguna = computed(() => authStore.user?.nama ?? 'Mahasiswa');
const nimPengguna = computed(() => authStore.user?.username ?? '-');
const pengajuanTerbaru = computed(() => daftarPengajuan.value[0] ?? null);

const statusPengajuan = computed(() => {
  const status = pengajuanTerbaru.value?.status;

  if (status === 'menunggu' || status === 'disetujui' || status === 'ditolak') {
    return status;
  }

  return 'kosong';
});

const totalSlotTersedia = computed(() =>
  daftarDosen.value.reduce(
    (total, dosen) =>
      total + (dosen.sisa_kuota ?? Math.max(dosen.kuota_maks - dosen.kuota_terisi, 0)),
    0,
  ),
);

const ringkasanKuota = computed(
  () => `${daftarDosen.value.length} dosen, ${totalSlotTersedia.value} slot tersedia`,
);

async function muatBeranda() {
  sedangMemuat.value = true;
  pesanGalat.value = '';

  try {
    const [pengajuanSaya, dosen] = await Promise.all([
      ambilPengajuanSaya(),
      ambilDaftarDosen(),
    ]);

    daftarPengajuan.value = pengajuanSaya;
    daftarDosen.value = dosen;
  } catch (kesalahan) {
    pesanGalat.value =
      kesalahan.response?.data?.message ??
      'Tidak dapat memuat data beranda. Periksa koneksi lalu coba lagi.';
  } finally {
    sedangMemuat.value = false;
  }
}

onMounted(muatBeranda);
</script>

<template>
  <AppLayout>
    <div class="beranda-page">
      <section class="beranda-banner">
        <p class="beranda-banner__eyebrow">Ruang mahasiswa</p>
        <h2>Selamat datang, {{ namaPengguna }}</h2>
        <p class="beranda-banner__nim">NIM {{ nimPengguna }}</p>
      </section>

      <div v-if="sedangMemuat" class="beranda-state" role="status" aria-live="polite">
        <span class="beranda-state__spinner" aria-hidden="true"></span>
        <p>Memuat status pengajuan dan kuota dosen...</p>
      </div>

      <section v-else-if="pesanGalat" class="beranda-state beranda-state--galat" role="alert">
        <h3 class="beranda-state__judul">Data beranda gagal dimuat</h3>
        <p>{{ pesanGalat }}</p>
        <button type="button" class="beranda-tombol" @click="muatBeranda">Coba lagi</button>
      </section>

      <template v-else>
        <section class="beranda-panel">
          <header class="beranda-header">
            <div>
              <p class="beranda-eyebrow">Ringkasan</p>
              <h3>Status Pengajuan Saya</h3>
            </div>
            <StatusBadge v-if="statusPengajuan !== 'kosong'" :status="statusPengajuan" />
          </header>

          <div v-if="statusPengajuan === 'kosong'" class="status-kosong">
            <div>
              <p class="status-kosong__judul">Belum ada pengajuan</p>
              <p class="status-kosong__catatan">
                Anda belum mengajukan judul tugas akhir. Pilih dosen pembimbing untuk memulai.
              </p>
            </div>
            <RouterLink class="beranda-tombol" to="/pengajuan">Ajukan Judul</RouterLink>
          </div>

          <div v-else class="status-pengajuan">
            <div class="status-pengajuan__info">
              <p class="status-pengajuan__judul">{{ pengajuanTerbaru.judul }}</p>
              <p class="status-pengajuan__meta">
                {{ statusPengajuan === 'disetujui' ? 'Dosen pembimbing' : 'Dosen tujuan' }}:
                <strong>{{ pengajuanTerbaru.nama_dosen }}</strong>
              </p>
              <p v-if="statusPengajuan === 'menunggu'" class="status-pengajuan__catatan">
                Pengajuan sedang menunggu persetujuan Kaprodi.
              </p>
              <p v-else-if="statusPengajuan === 'disetujui'" class="status-pengajuan__catatan">
                Pengajuan Anda telah disetujui. Silakan lanjutkan proses bimbingan.
              </p>
              <p
                v-else-if="pengajuanTerbaru.alasan_penolakan"
                class="status-pengajuan__catatan"
              >
                Alasan penolakan: {{ pengajuanTerbaru.alasan_penolakan }}
              </p>
            </div>
            <RouterLink
              v-if="statusPengajuan === 'ditolak'"
              class="beranda-tombol"
              to="/pengajuan"
            >
              Ajukan Lagi
            </RouterLink>
          </div>
        </section>

        <section class="beranda-section">
          <header class="beranda-header">
            <div>
              <p class="beranda-eyebrow">Ketersediaan</p>
              <h3>Kuota Dosen</h3>
            </div>
            <p class="beranda-header__ringkasan">{{ ringkasanKuota }}</p>
          </header>

          <div v-if="daftarDosen.length > 0" class="dosen-grid">
            <DosenCard v-for="dosen in daftarDosen" :key="dosen.id" :dosen="dosen" />
          </div>
          <p v-else class="beranda-kosong">Data dosen belum tersedia.</p>
        </section>
      </template>
    </div>
  </AppLayout>
</template>

<style scoped src="../styles/beranda.css"></style>
<style scoped src="../styles/beranda-status.css"></style>
