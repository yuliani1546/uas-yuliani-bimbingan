<script setup>
defineProps({
  sedangMemuat: {
    type: Boolean,
    default: false,
  },
  pesanGalat: {
    type: String,
    default: '',
  },
});

defineEmits(['muat-ulang']);
</script>

<template>
  <div v-if="sedangMemuat" class="pengajuan-state pengajuan-state--memuat" role="status">
    <span class="pengajuan-spinner pengajuan-spinner--besar" aria-hidden="true"></span>
    <p>Memuat daftar dosen...</p>
  </div>

  <section v-else-if="pesanGalat" class="pengajuan-state pengajuan-state--galat" role="alert">
    <h3 class="pengajuan-state__judul">Daftar dosen gagal dimuat</h3>
    <p>{{ pesanGalat }}</p>
    <button type="button" class="pengajuan-tombol" @click="$emit('muat-ulang')">Coba lagi</button>
  </section>

  <section v-else class="pengajuan-state">
    <h3 class="pengajuan-state__judul">Belum ada data dosen</h3>
    <p>Data dosen belum tersedia. Muat ulang untuk mencoba lagi.</p>
    <button type="button" class="pengajuan-tombol" @click="$emit('muat-ulang')">Muat ulang</button>
  </section>
</template>
