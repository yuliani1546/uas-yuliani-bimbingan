/* eslint-disable react-hooks/rules-of-hooks -- Pinia memakai konvensi use* pada aplikasi Vue, bukan React. */
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import App from './App.vue';
import router from './router';
import { aturPenangananSesi } from './api/client';
import { useAuthStore } from './stores/auth';
import { useToastStore } from './stores/toast';
import './styles/tokens.css';
import './styles/base.css';

const pinia = createPinia();
const app = createApp(App);

app.use(pinia);
app.use(router);

const authStore = useAuthStore(pinia);
const toastStore = useToastStore(pinia);

aturPenangananSesi({
  ambilToken: () => authStore.token,
  saatSesiBerakhir: () => {
    authStore.hapusSesi();
    if (router.currentRoute.value.name !== 'login') {
      router.push({ name: 'login' });
    }
  },
});

app.mount('#app');

if (authStore.token) {
  authStore.muatProfil().catch((kesalahan) => {
    const status = kesalahan.response?.status;

    if (!status) {
      toastStore.tampilkan('Tidak dapat terhubung ke server.', 'error');
    } else if (status >= 500) {
      toastStore.tampilkan('Terjadi kesalahan pada server.', 'error');
    }
  });
}
