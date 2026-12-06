<script setup>
import { useAuthStore } from '../stores/auth';

const authStore = useAuthStore();
</script>

<template>
  <main class="placeholder-page">
    <section class="placeholder-card">
      <h1>Sistem Bimbingan Tugas Akhir</h1>
      <p>Frontend Vue 3, Router, Pinia, dan Axios siap.</p>
      <p v-if="authStore.isAuthenticated">Sesi aktif terdeteksi.</p>
    </section>
  </main>
</template>

<style scoped>
.placeholder-page {
  min-height: 100vh;
  display: grid;
  place-items: center;
  background-color: #faf5ec;
  color: #3b1520;
  font-family: 'Segoe UI', system-ui, sans-serif;
  padding: 24px;
}

.placeholder-card {
  max-width: 440px;
  width: 100%;
  background-color: #ffffff;
  border: 1px solid #e6d9c3;
  border-top: 4px solid #7b1e3a;
  border-radius: 12px;
  padding: 32px;
  text-align: center;
}

.placeholder-card h1 {
  margin: 0 0 12px;
  font-size: 1.5rem;
  color: #7b1e3a;
}

.placeholder-card p {
  margin: 0;
  color: #7a5c63;
}
</style>
