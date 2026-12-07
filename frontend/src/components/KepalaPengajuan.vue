<script setup>
defineProps({
  langkah: {
    type: Number,
    required: true,
  },
});
</script>

<template>
  <header class="pengajuan-intro">
    <div class="pengajuan-intro__teks">
      <p class="pengajuan-intro__eyebrow">Ruang mahasiswa</p>
      <h2>Ajukan Judul Tugas Akhir</h2>
      <p>Pilih dosen pembimbing, lengkapi usulan, lalu pantau statusnya.</p>
    </div>

    <ol class="pengajuan-langkah" aria-label="Tahapan pengajuan">
      <li
        class="pengajuan-langkah__item"
        :class="{
          'pengajuan-langkah__item--aktif': langkah === 1,
          'pengajuan-langkah__item--selesai': langkah === 2,
        }"
      >
        <span class="pengajuan-langkah__nomor" aria-hidden="true">1</span>
        <span>Pilih dosen</span>
      </li>
      <li
        class="pengajuan-langkah__item"
        :class="{ 'pengajuan-langkah__item--aktif': langkah === 2 }"
      >
        <span class="pengajuan-langkah__nomor" aria-hidden="true">2</span>
        <span>Isi usulan</span>
      </li>
    </ol>
  </header>

  <p class="pengajuan-langkah__status" aria-live="polite">Langkah {{ langkah }} dari 2</p>
</template>
