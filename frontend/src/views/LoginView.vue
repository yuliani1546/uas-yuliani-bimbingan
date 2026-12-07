<script setup>
import { computed, ref } from 'vue';
import { useRouter } from 'vue-router';
import AuthLayout from '../layouts/AuthLayout.vue';
import { useAuthStore } from '../stores/auth';

const authStore = useAuthStore();
const router = useRouter();

const nimNip = ref('');
const password = ref('');
const tampilkanPassword = ref(false);
const sedangMasuk = ref(false);
const pesanGalat = ref('');
const galatField = ref({ username: '', password: '' });

const tipePassword = computed(() => (tampilkanPassword.value ? 'text' : 'password'));
const labelTombol = computed(() => (sedangMasuk.value ? 'Memproses...' : 'Masuk'));

function bersihkanGalat() {
  pesanGalat.value = '';
  galatField.value = { username: '', password: '' };
}

function terapkanGalatValidasi(kesalahan) {
  const galat = kesalahan.response?.data?.errors ?? {};

  galatField.value = {
    username: galat.username?.[0] ?? '',
    password: galat.password?.[0] ?? '',
  };

  if (!galatField.value.username && !galatField.value.password) {
    pesanGalat.value = kesalahan.response?.data?.message ?? 'Isian belum benar.';
  }
}

async function kirim() {
  if (sedangMasuk.value) {
    return;
  }

  bersihkanGalat();
  sedangMasuk.value = true;

  try {
    const pengguna = await authStore.login({
      username: nimNip.value.trim(),
      password: password.value,
    });

    await router.replace({ name: pengguna.role === 'kaprodi' ? 'kaprodi' : 'beranda' });
  } catch (kesalahan) {
    if (kesalahan.response?.status === 422) {
      terapkanGalatValidasi(kesalahan);
    } else {
      pesanGalat.value =
        kesalahan.response?.data?.message ??
        'Tidak dapat masuk. Periksa koneksi lalu coba lagi.';
    }
  } finally {
    sedangMasuk.value = false;
  }
}
</script>

<template>
  <AuthLayout>
    <div class="login-panel">
      <header class="login-brand">
        <svg class="login-brand__ikon" viewBox="0 0 44 44" aria-hidden="true">
          <rect class="login-brand__ikon-dasar" x="1" y="1" width="42" height="42" rx="11" />
          <path class="login-brand__ikon-aksen" d="M22 10.5 38.5 17.5 22 24.5 5.5 17.5 22 10.5Z" />
          <path
            class="login-brand__ikon-garis"
            d="M13.5 21.8v5.6c0 2.5 3.8 4.4 8.5 4.4s8.5-1.9 8.5-4.4v-5.6"
          />
          <path class="login-brand__ikon-garis" d="M38.5 17.5v8.2" />
          <circle class="login-brand__ikon-aksen" cx="38.5" cy="27" r="1.5" />
        </svg>
        <span class="login-brand__teks">
          <strong>Thesis Guidance</strong>
          <small>Sistem Bimbingan Tugas Akhir</small>
        </span>
      </header>

      <div class="login-heading">
        <h1>Masuk</h1>
        <p>Masukkan NIM atau NIP dan password Anda.</p>
      </div>

      <form class="login-form" novalidate @submit.prevent="kirim">
        <div class="login-field">
          <label for="nim-nip">NIM/NIP</label>
          <input
            id="nim-nip"
            v-model="nimNip"
            type="text"
            name="username"
            autocomplete="username"
            autocapitalize="none"
            spellcheck="false"
            placeholder="Masukkan NIM atau NIP"
            required
            :aria-invalid="Boolean(galatField.username)"
            :aria-describedby="galatField.username ? 'galat-username' : undefined"
            @input="bersihkanGalat"
          />
          <p v-if="galatField.username" id="galat-username" class="login-field__galat">
            {{ galatField.username }}
          </p>
        </div>

        <div class="login-field">
          <label for="password">Password</label>
          <div class="login-password">
            <input
              id="password"
              v-model="password"
              :type="tipePassword"
              name="password"
              autocomplete="current-password"
              placeholder="Masukkan password"
              required
              :aria-invalid="Boolean(galatField.password)"
              :aria-describedby="galatField.password ? 'galat-password' : undefined"
              @input="bersihkanGalat"
            />
            <button
              type="button"
              class="login-password__tombol"
              :aria-label="tampilkanPassword ? 'Sembunyikan password' : 'Tampilkan password'"
              :aria-pressed="tampilkanPassword"
              @click="tampilkanPassword = !tampilkanPassword"
            >
              <svg
                v-if="tampilkanPassword"
                class="login-password__ikon"
                viewBox="0 0 24 24"
                fill="none"
                aria-hidden="true"
              >
                <path
                  d="M3 3l18 18M10.6 6.2A9.8 9.8 0 0 1 12 6c6 0 9.5 6 9.5 6a16.6 16.6 0 0 1-2.5 3.2M6.3 6.8A16.4 16.4 0 0 0 2.5 12s3.5 6 9.5 6a9.5 9.5 0 0 0 3.2-.6M9.9 9.9a3 3 0 0 0 4.2 4.2"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
              </svg>
              <svg
                v-else
                class="login-password__ikon"
                viewBox="0 0 24 24"
                fill="none"
                aria-hidden="true"
              >
                <path
                  d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
                <circle
                  cx="12"
                  cy="12"
                  r="2.5"
                  stroke="currentColor"
                  stroke-width="1.8"
                />
              </svg>
            </button>
          </div>
          <p v-if="galatField.password" id="galat-password" class="login-field__galat">
            {{ galatField.password }}
          </p>
        </div>

        <button
          type="submit"
          class="login-form__tombol"
          :disabled="sedangMasuk"
          :aria-busy="sedangMasuk"
        >
          <span v-if="sedangMasuk" class="login-form__spinner" aria-hidden="true"></span>
          {{ labelTombol }}
        </button>
      </form>

      <p v-if="pesanGalat" class="login-form__galat" role="alert">{{ pesanGalat }}</p>
    </div>

    <p class="login-copyright">
      © 2026 Thesis Guidance - Sistem Bimbingan Tugas Akhir. Seluruh hak cipta dilindungi.
    </p>
  </AuthLayout>
</template>

<style scoped src="../styles/login.css"></style>
