<script setup>
import { computed } from 'vue';
import { RouterLink } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const authStore = useAuthStore();

const labelPeran = computed(() => (authStore.role === 'kaprodi' ? 'Kaprodi' : 'Mahasiswa'));
const tautanBeranda = computed(() => (authStore.role === 'kaprodi' ? '/kaprodi' : '/beranda'));

const menu = computed(() => {
  if (authStore.role === 'kaprodi') {
    return [
      { nama: 'kaprodi', label: 'Dashboard', tujuan: { name: 'kaprodi' } },
      {
        nama: 'pengajuan-kaprodi',
        label: 'Pengajuan masuk',
        tujuan: { name: 'pengajuan-kaprodi' },
      },
    ];
  }

  if (authStore.role === 'mahasiswa') {
    return [
      { nama: 'beranda', label: 'Beranda', tujuan: { name: 'beranda' } },
      { nama: 'status', label: 'Status', tujuan: { name: 'status' } },
    ];
  }

  return [];
});
</script>

<template>
  <aside class="app-sidebar">
    <RouterLink class="app-brand" :to="tautanBeranda">
      <span class="app-brand__mark">TG</span>
      <span class="app-brand__teks">
        <strong>Thesis Guidance</strong>
        <small>Bimbingan Tugas Akhir</small>
      </span>
    </RouterLink>

    <nav class="app-nav" aria-label="Menu utama">
      <p class="app-nav__judul">Menu {{ labelPeran }}</p>
      <RouterLink
        v-for="item in menu"
        :key="item.nama"
        class="app-nav__tautan"
        exact-active-class="app-nav__tautan--aktif"
        :to="item.tujuan"
      >
        <span class="app-nav__penanda" aria-hidden="true"></span>
        {{ item.label }}
      </RouterLink>
    </nav>

    <p class="app-sidebar__catatan">Sistem Bimbingan Tugas Akhir</p>
  </aside>
</template>

<style scoped>
.app-sidebar {
  position: sticky;
  top: 0;
  display: flex;
  flex-direction: column;
  gap: 28px;
  height: 100vh;
  padding: 24px 18px;
  background: linear-gradient(180deg, var(--wine-600), var(--wine-900));
  color: var(--gold-200);
}

.app-brand {
  display: flex;
  gap: 12px;
  align-items: center;
  color: var(--gold-200);
}

.app-brand:hover {
  color: var(--gold-200);
}

.app-brand__mark {
  display: grid;
  flex: 0 0 42px;
  place-items: center;
  width: 42px;
  height: 42px;
  border: 1px solid var(--gold-500);
  border-radius: 10px;
  font-weight: 700;
  letter-spacing: 0.04em;
}

.app-brand__teks {
  display: grid;
  line-height: 1.3;
}

.app-brand__teks strong {
  font-size: 15px;
}

.app-brand__teks small {
  color: var(--gold-200);
  font-size: 11px;
  opacity: 0.8;
}

.app-nav {
  display: grid;
  gap: 8px;
}

.app-nav__judul {
  margin: 0 0 4px;
  color: var(--gold-200);
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  opacity: 0.75;
}

.app-nav__tautan {
  display: flex;
  gap: 10px;
  align-items: center;
  padding: 11px 14px;
  border-radius: 10px;
  color: var(--gold-200);
  font-weight: 600;
}

.app-nav__tautan:hover {
  background-color: var(--wine-700);
  color: var(--gold-200);
}

.app-nav__tautan--aktif {
  background-color: var(--gold-500);
  color: var(--wine-900);
}

.app-nav__penanda {
  width: 7px;
  height: 7px;
  background-color: currentColor;
  border-radius: 50%;
}

.app-sidebar__catatan {
  margin: auto 0 0;
  color: var(--gold-200);
  font-size: 11px;
  opacity: 0.7;
}

@media (max-width: 860px) {
  .app-sidebar {
    position: static;
    gap: 18px;
    height: auto;
  }

  .app-sidebar__catatan {
    display: none;
  }
}
</style>
