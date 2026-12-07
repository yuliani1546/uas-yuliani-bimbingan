import { ref } from 'vue';
import { defineStore } from 'pinia';

const DURASI_TOAST = 4500;
let urutanToast = 0;

export const useToastStore = defineStore('toast', () => {
  const daftarToast = ref([]);

  function tutup(toastId) {
    daftarToast.value = daftarToast.value.filter((toast) => toast.id !== toastId);
  }

  function tampilkan(pesan, jenis = 'info') {
    const toastId = ++urutanToast;
    daftarToast.value.push({ id: toastId, pesan, jenis });
    setTimeout(() => tutup(toastId), DURASI_TOAST);
  }

  return {
    daftarToast,
    tampilkan,
    tutup,
  };
});
