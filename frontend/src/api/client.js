/* eslint-disable react-hooks/rules-of-hooks -- Pinia memakai konvensi use* pada aplikasi Vue, bukan React. */
import axios from 'axios';
import { useToastStore } from '../stores/toast';

const client = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api',
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
});

let ambilTokenSesi = null;
let tutupSesi = null;

export function aturPenangananSesi({ ambilToken, saatSesiBerakhir }) {
  ambilTokenSesi = ambilToken;
  tutupSesi = saatSesiBerakhir;
}

function permintaanLogin(config) {
  const url = config?.url ?? '';
  return url === '/login' || url.endsWith('/login');
}

function tampilkanPesanKesalahan(pesan) {
  if (pesan) {
    useToastStore().tampilkan(pesan, 'error');
  }
}

client.interceptors.request.use((config) => {
  const token = ambilTokenSesi?.() ?? '';
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

client.interceptors.response.use(
  (response) => response,
  (error) => {
    const status = error.response?.status;
    const pesan = error.response?.data?.message;

    if (status === 401 && !permintaanLogin(error.config)) {
      tutupSesi?.();
      tampilkanPesanKesalahan(pesan || 'Sesi berakhir. Masuk lagi.');
    } else if (status >= 400 && status < 500) {
      tampilkanPesanKesalahan(pesan);
    }

    return Promise.reject(error);
  },
);

export default client;
