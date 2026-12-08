import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import BerandaView from '../views/BerandaView.vue';
import DashboardKaprodiView from '../views/DashboardKaprodiView.vue';
import LoginView from '../views/LoginView.vue';
import NotFoundView from '../views/NotFoundView.vue';
import PengajuanKaprodiView from '../views/PengajuanKaprodiView.vue';
import PengajuanView from '../views/PengajuanView.vue';
import StatusView from '../views/StatusView.vue';

const routes = [
  {
    path: '/',
    redirect: '/beranda',
  },
  {
    path: '/login',
    name: 'login',
    component: LoginView,
    meta: { judul: 'Masuk' },
  },
  {
    path: '/beranda',
    name: 'beranda',
    component: BerandaView,
    meta: { judul: 'Beranda Mahasiswa', peran: 'mahasiswa' },
  },
  {
    path: '/pengajuan',
    name: 'pengajuan',
    component: PengajuanView,
    meta: { judul: 'Ajukan Judul', peran: 'mahasiswa' },
  },
  {
    path: '/status',
    name: 'status',
    component: StatusView,
    meta: { judul: 'Status Pengajuan', peran: 'mahasiswa' },
  },
  {
    path: '/kaprodi',
    name: 'kaprodi',
    component: DashboardKaprodiView,
    meta: { judul: 'Dashboard Kaprodi', peran: 'kaprodi' },
  },
  {
    path: '/kaprodi/pengajuan',
    name: 'pengajuan-kaprodi',
    component: PengajuanKaprodiView,
    meta: { judul: 'Pengajuan Masuk', peran: 'kaprodi' },
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'not-found',
    component: NotFoundView,
    meta: { judul: 'Halaman Tidak Ditemukan' },
  },
];

function tujuanBeranda(peran) {
  return peran === 'kaprodi' ? { name: 'kaprodi' } : { name: 'beranda' };
}

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to) => {
  const authStore = useAuthStore();
  const peranDikenal = authStore.role === 'mahasiswa' || authStore.role === 'kaprodi';
  const sudahLogin = authStore.isAuthenticated && peranDikenal;
  const butuhLogin = Boolean(to.meta.peran);

  if (butuhLogin && !sudahLogin) {
    return { name: 'login', query: { tujuan: to.fullPath } };
  }

  if (butuhLogin && authStore.role !== to.meta.peran) {
    return tujuanBeranda(authStore.role);
  }

  if (to.name === 'login' && sudahLogin) {
    return tujuanBeranda(authStore.role);
  }

  return true;
});

export default router;
