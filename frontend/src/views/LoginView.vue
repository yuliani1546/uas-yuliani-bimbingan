<script setup>
import AuthLayout from '../layouts/AuthLayout.vue';
</script>

<template>
  <AuthLayout>
    <div class="login-intro">
      <p class="login-intro__merek">Thesis Guidance</p>
      <h1>Masuk ke ruang bimbingan</h1>
      <p class="login-intro__deskripsi">
        Kelola pengajuan judul tugas akhir dan pantau kuota dosen pembimbing dalam satu tempat.
      </p>

      <div class="login-intro__catatan">
        <span class="login-intro__label">Akses akun</span>
        <p>Mahasiswa memakai NIM. Kaprodi memakai NIP.</p>
      </div>
    </div>
  </AuthLayout>
</template>

<style scoped>
.login-intro__merek {
  margin-bottom: 18px;
  color: var(--gold-500);
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 0.16em;
  text-transform: uppercase;
}

.login-intro h1 {
  margin-bottom: 12px;
  color: var(--wine-600);
  font-size: 1.8rem;
  line-height: 1.2;
}

.login-intro__deskripsi {
  margin-bottom: 24px;
  color: var(--muted);
}

.login-intro__catatan {
  padding: 14px 16px;
  background-color: var(--cream-50);
  border: 1px solid var(--cream-200);
  border-left: 3px solid var(--gold-500);
  border-radius: 10px;
}

.login-intro__label {
  color: var(--wine-700);
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

.login-intro__catatan p {
  margin: 4px 0 0;
  color: var(--wine-900);
  font-size: 14px;
}
</style>
