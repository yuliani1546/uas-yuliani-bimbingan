<script setup>
import { computed } from 'vue';
import { RouterLink } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const authStore = useAuthStore();

const tujuan = computed(() => {
  if (!authStore.isAuthenticated) {
    return { name: 'login' };
  }

  return authStore.role === 'kaprodi' ? { name: 'kaprodi' } : { name: 'beranda' };
});

const labelTautan = computed(() =>
  authStore.isAuthenticated ? 'Kembali ke halaman utama' : 'Masuk ke aplikasi',
);
</script>

<template>
  <main class="not-found">
    <section class="not-found__card">
      <p class="not-found__kode">404</p>
      <h1>Halaman tidak ditemukan</h1>
      <p>Alamat yang Anda buka tidak tersedia atau sudah dipindahkan.</p>
      <RouterLink class="not-found__tautan" :to="tujuan">{{ labelTautan }}</RouterLink>
    </section>
  </main>
</template>

<style scoped>
.not-found {
  display: grid;
  place-items: center;
  min-height: 100vh;
  padding: 24px;
  background-color: var(--cream-50);
}

.not-found__card {
  width: min(100%, 480px);
  padding: 40px 32px;
  text-align: center;
  background-color: var(--white);
  border: 1px solid var(--cream-200);
  border-top: 4px solid var(--gold-500);
  border-radius: 12px;
}

.not-found__kode {
  margin-bottom: 8px;
  color: var(--gold-500);
  font-size: 3rem;
  font-weight: 700;
  line-height: 1;
}

.not-found h1 {
  margin-bottom: 10px;
  color: var(--wine-900);
  font-size: 1.5rem;
}

.not-found p {
  margin-bottom: 24px;
  color: var(--muted);
}

.not-found__tautan {
  display: inline-block;
  padding: 10px 18px;
  color: var(--gold-200);
  background-color: var(--wine-600);
  border-radius: 8px;
  font-weight: 600;
}

.not-found__tautan:hover {
  color: var(--gold-200);
  background-color: var(--wine-700);
}
</style>
