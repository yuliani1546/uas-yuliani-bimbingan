<script setup>
import { computed, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { useToastStore } from '../stores/toast';

const authStore = useAuthStore();
const toastStore = useToastStore();
const route = useRoute();
const router = useRouter();
const sedangKeluar = ref(false);

const labelPeran = computed(() => (authStore.role === 'kaprodi' ? 'Kaprodi' : 'Mahasiswa'));
const judulHalaman = computed(() => route.meta.judul ?? 'Thesis Guidance');

async function keluar() {
  if (sedangKeluar.value) {
    return;
  }

  sedangKeluar.value = true;

  try {
    await authStore.logout();
  } catch (kesalahan) {
    if (!kesalahan.response) {
      toastStore.tampilkan('Tidak dapat terhubung ke server saat keluar.', 'error');
    }
  } finally {
    sedangKeluar.value = false;
    await router.push({ name: 'login' });
  }
}
</script>

<template>
  <header class="app-header">
    <div>
      <p class="app-header__eyebrow">{{ labelPeran }}</p>
      <h1>{{ judulHalaman }}</h1>
    </div>

    <div class="app-header__pengguna">
      <div class="app-header__identitas">
        <strong>{{ authStore.user?.nama || 'Pengguna' }}</strong>
        <span>{{ authStore.user?.username || '-' }}</span>
      </div>
      <button
        type="button"
        class="app-header__keluar"
        :disabled="sedangKeluar"
        @click="keluar"
      >
        {{ sedangKeluar ? 'Keluar...' : 'Keluar' }}
      </button>
    </div>
  </header>
</template>

<style scoped>
.app-header {
  display: flex;
  gap: 20px;
  align-items: center;
  justify-content: space-between;
  padding: 20px 28px;
  background: linear-gradient(90deg, var(--wine-600), var(--wine-700));
  border-bottom: 3px solid var(--gold-500);
}

.app-header__eyebrow {
  margin: 0 0 2px;
  color: var(--gold-200);
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  opacity: 0.8;
}

.app-header h1 {
  margin: 0;
  color: var(--gold-200);
  font-size: 1.25rem;
}

.app-header__pengguna {
  display: flex;
  gap: 16px;
  align-items: center;
}

.app-header__identitas {
  display: grid;
  text-align: right;
}

.app-header__identitas strong {
  color: var(--gold-200);
  font-size: 14px;
}

.app-header__identitas span {
  color: var(--gold-200);
  font-size: 12px;
  opacity: 0.75;
}

.app-header__keluar {
  padding: 9px 16px;
  color: var(--gold-200);
  background-color: var(--wine-700);
  border: 1px solid var(--gold-500);
  border-radius: 8px;
  font-weight: 600;
}

.app-header__keluar:hover:not(:disabled) {
  background-color: var(--wine-900);
}

@media (max-width: 860px) {
  .app-header {
    align-items: flex-start;
    padding: 18px 20px;
  }

  .app-header__pengguna {
    flex-direction: column;
    align-items: flex-end;
  }
}
</style>
