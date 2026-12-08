<script setup>
import { computed, onMounted, ref } from 'vue';
import { RouterLink } from 'vue-router';
import AppLayout from '../layouts/AppLayout.vue';
import DosenCard from '../components/DosenCard.vue';
import StatCard from '../components/StatCard.vue';
import { ambilDaftarDosen } from '../api/dosen';
import { ambilDaftarPengajuan } from '../api/pengajuan';
import { useAuthStore } from '../stores/auth';

const authStore = useAuthStore();

const daftarPengajuan = ref([]);
const daftarDosen = ref([]);
const sedangMemuat = ref(true);
const pesanGalat = ref('');

const namaPengguna = computed(() => authStore.user?.nama ?? 'Kaprodi');
const kuotaTerisi = computed(() =>
  daftarDosen.value.reduce((total, dosen) => total + dosen.kuota_terisi, 0),
);
const kuotaMaksimal = computed(() =>
  daftarDosen.value.reduce((total, dosen) => total + dosen.kuota_maks, 0),
);

function hitungStatus(status) {
  return daftarPengajuan.value.filter((pengajuan) => pengajuan.status === status).length;
}

const kartuStatistik = computed(() => [
  {
    label: 'Pengajuan menunggu',
    nilai: hitungStatus('menunggu'),
    keterangan: 'Perlu diproses Kaprodi',
  },
  {
    label: 'Disetujui',
    nilai: hitungStatus('disetujui'),
    keterangan: 'Bimbingan sudah berjalan',
  },
  {
    label: 'Ditolak',
    nilai: hitungStatus('ditolak'),
    keterangan: 'Tidak dilanjutkan',
  },
  {
    label: 'Slot kuota terisi',
    nilai: `${kuotaTerisi.value}/${kuotaMaksimal.value}`,
    keterangan: `${daftarDosen.value.length} dosen, terisi dari total kuota`,
  },
]);

async function muatDashboard() {
  sedangMemuat.value = true;
  pesanGalat.value = '';

  try {
    const [pengajuan, dosen] = await Promise.all([
      ambilDaftarPengajuan(),
      ambilDaftarDosen(),
    ]);

    daftarPengajuan.value = pengajuan;
    daftarDosen.value = dosen;
  } catch (kesalahan) {
    pesanGalat.value =
      kesalahan.response?.data?.message ??
      'Tidak dapat memuat dashboard. Periksa koneksi lalu coba lagi.';
  } finally {
    sedangMemuat.value = false;
  }
}

onMounted(muatDashboard);
</script>

<template>
  <AppLayout>
    <div class="kaprodi-dashboard">
      <section class="kaprodi-banner">
        <div class="kaprodi-banner__teks">
          <p class="kaprodi-banner__eyebrow">Ruang Kaprodi</p>
          <h2>Selamat datang, {{ namaPengguna }}</h2>
          <p>
            Pantau pengajuan masuk dan pastikan kuota bimbingan setiap dosen tetap
            terkendali.
          </p>
        </div>
        <RouterLink class="kaprodi-banner__tautan" :to="{ name: 'pengajuan-kaprodi' }">
          Kelola pengajuan
        </RouterLink>
      </section>

      <div
        v-if="sedangMemuat"
        class="kaprodi-state kaprodi-state--memuat"
        role="status"
        aria-live="polite"
      >
        <span class="kaprodi-state__spinner" aria-hidden="true"></span>
        <p>Memuat ringkasan pengajuan dan kuota dosen...</p>
      </div>

      <section v-else-if="pesanGalat" class="kaprodi-state kaprodi-state--galat" role="alert">
        <h3 class="kaprodi-state__judul">Dashboard gagal dimuat</h3>
        <p>{{ pesanGalat }}</p>
        <button type="button" class="kaprodi-tombol" @click="muatDashboard">Coba lagi</button>
      </section>

      <template v-else>
        <section class="kaprodi-section" aria-labelledby="judul-ringkasan-kaprodi">
          <header class="kaprodi-section__header">
            <div>
              <p class="kaprodi-eyebrow">Ringkasan</p>
              <h3 id="judul-ringkasan-kaprodi">Statistik pengajuan</h3>
            </div>
            <p class="kaprodi-section__catatan">{{ daftarPengajuan.length }} pengajuan tercatat</p>
          </header>

          <div class="kaprodi-stat-grid">
            <StatCard
              v-for="kartu in kartuStatistik"
              :key="kartu.label"
              :label="kartu.label"
              :nilai="kartu.nilai"
              :keterangan="kartu.keterangan"
            />
          </div>
        </section>

        <section class="kaprodi-section" aria-labelledby="judul-kuota-kaprodi">
          <header class="kaprodi-section__header">
            <div>
              <p class="kaprodi-eyebrow">Kuota</p>
              <h3 id="judul-kuota-kaprodi">Kuota semua dosen</h3>
            </div>
            <p class="kaprodi-section__catatan">{{ daftarDosen.length }} dosen terdaftar</p>
          </header>

          <div v-if="daftarDosen.length > 0" class="kaprodi-dosen-grid">
            <DosenCard v-for="dosen in daftarDosen" :key="dosen.id" :dosen="dosen" />
          </div>
          <p v-else class="kaprodi-kosong">Data dosen belum tersedia.</p>
        </section>
      </template>
    </div>
  </AppLayout>
</template>

<style scoped src="../styles/dashboard-kaprodi.css"></style>
