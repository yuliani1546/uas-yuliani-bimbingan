<script setup>
import { computed } from 'vue';
import AppLayout from '../layouts/AppLayout.vue';
import { useAuthStore } from '../stores/auth';

const authStore = useAuthStore();
const namaPengguna = computed(() => authStore.user?.nama ?? 'Kaprodi');
</script>

<template>
  <AppLayout>
    <section class="page-intro">
      <p class="page-intro__eyebrow">Ruang Kaprodi</p>
      <h2>Selamat datang, {{ namaPengguna }}</h2>
      <p>Kelola persetujuan, kuota dosen, dan kesiapan bimbingan dari dashboard ini.</p>
    </section>

    <section class="panel-informasi">
      <h3>Tanggung jawab utama</h3>
      <p>Dashboard Kaprodi menjadi pusat kendali proses bimbingan tugas akhir.</p>
      <ol class="panel-informasi__daftar">
        <li>
          <strong>Proses pengajuan</strong>
          Setujui atau tolak pengajuan dengan alasan yang jelas.
        </li>
        <li>
          <strong>Atur kuota dosen</strong>
          Jaga batas bimbingan tetap sesuai jumlah mahasiswa yang disetujui.
        </li>
        <li>
          <strong>Uji kesiapan sistem</strong>
          Pastikan persetujuan serentak tetap menghasilkan kuota yang benar.
        </li>
      </ol>
    </section>
  </AppLayout>
</template>
