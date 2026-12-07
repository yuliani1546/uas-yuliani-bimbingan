import { computed, ref } from 'vue';
import { defineStore } from 'pinia';
import * as authApi from '../api/auth';

function bacaUserTersimpan() {
  const tersimpan = localStorage.getItem('user');
  if (!tersimpan) {
    return null;
  }

  try {
    return JSON.parse(tersimpan);
  } catch {
    localStorage.removeItem('user');
    return null;
  }
}

export const useAuthStore = defineStore('auth', () => {
  const token = ref(localStorage.getItem('token') ?? '');
  const user = ref(bacaUserTersimpan());

  const isAuthenticated = computed(() => Boolean(token.value));
  const role = computed(() => user.value?.role ?? null);

  function simpanSesi(tokenBaru, userBaru) {
    token.value = tokenBaru;
    user.value = userBaru;
    localStorage.setItem('token', tokenBaru);
    localStorage.setItem('user', JSON.stringify(userBaru));
  }

  function hapusSesi() {
    token.value = '';
    user.value = null;
    localStorage.removeItem('token');
    localStorage.removeItem('user');
  }

  async function login(kredensial) {
    const sesi = await authApi.masuk(kredensial);
    simpanSesi(sesi.token, sesi.user);
    return sesi.user;
  }

  async function logout() {
    try {
      await authApi.keluar();
    } finally {
      hapusSesi();
    }
  }

  async function muatProfil() {
    if (!token.value) {
      return null;
    }

    try {
      const profil = await authApi.ambilProfil();
      user.value = profil;
      localStorage.setItem('user', JSON.stringify(profil));
      return profil;
    } catch (kesalahan) {
      if (kesalahan.response?.status === 401) {
        hapusSesi();
        return null;
      }

      throw kesalahan;
    }
  }

  return {
    token,
    user,
    isAuthenticated,
    role,
    login,
    logout,
    muatProfil,
    hapusSesi,
  };
});
