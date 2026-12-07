<script setup>
import { computed } from 'vue';
import AppLayout from '../layouts/AppLayout.vue';
import { useAuthStore } from '../stores/auth';

const authStore = useAuthStore();
const namaPengguna = computed(() => authStore.user?.nama ?? 'Mahasiswa');
</script>

<template>
  <AppLayout>
    <section class="page-intro">
      <p class="page-intro__eyebrow">Ruang mahasiswa</p>
      <h2>Selamat datang, {{ namaPengguna }}</h2>
      <p>Pantau pengajuan judul dan ketersediaan bimbingan dari satu halaman.</p>
    </section>

    <section class="panel-informasi">
      <h3>Alur pengajuan judul</h3>
      <p>Tiga langkah utama sebelum bimbingan tugas akhir dimulai.</p>
      <ol class="panel-informasi__daftar">
        <li>
          <strong>Pilih dosen pembimbing</strong>
          Tinjau bidang keahlian dan sisa kuota setiap dosen.
        </li>
        <li>
          <strong>Lengkapi proposal</strong>
          Siapkan judul, abstrak, latar belakang, dan rumusan masalah.
        </li>
        <li>
          <strong>Pantau status</strong>
          Ikuti proses persetujuan Kaprodi sampai pengajuan selesai.
        </li>
      </ol>
    </section>
  </AppLayout>
</template>
