<script setup>
import { computed } from 'vue';

const props = defineProps({
  status: {
    type: String,
    required: true,
  },
});

const tahap = computed(() => {
  const langkah = [
    {
      kunci: 'diajukan',
      label: 'Diajukan',
      keterangan: 'Usulan judul dikirim mahasiswa.',
    },
    {
      kunci: 'menunggu',
      label: 'Menunggu',
      keterangan:
        props.status === 'menunggu'
          ? 'Sedang ditinjau Kaprodi.'
          : 'Sudah ditinjau Kaprodi.',
    },
    tahapAkhir(props.status),
  ];

  return langkah.map((item, indeks) => ({
    ...item,
    keadaan: keadaanLangkah(props.status, indeks),
  }));
});

function tahapAkhir(status) {
  if (status === 'disetujui') {
    return {
      kunci: 'disetujui',
      label: 'Disetujui',
      keterangan: 'Judul disetujui Kaprodi.',
    };
  }

  if (status === 'ditolak') {
    return {
      kunci: 'ditolak',
      label: 'Ditolak',
      keterangan: 'Pengajuan ditolak Kaprodi.',
    };
  }

  if (status === 'dibatalkan') {
    return {
      kunci: 'dibatalkan',
      label: 'Dibatalkan',
      keterangan: 'Pengajuan dibatalkan oleh mahasiswa.',
    };
  }

  return {
    kunci: 'keputusan',
    label: 'Disetujui / Ditolak',
    keterangan: 'Menunggu keputusan Kaprodi.',
  };
}

function keadaanLangkah(status, indeks) {
  if (status === 'menunggu') {
    return indeks === 0 ? 'selesai' : indeks === 1 ? 'aktif' : 'berikutnya';
  }

  return indeks < 2 ? 'selesai' : 'aktif';
}
</script>

<template>
  <aside class="linimasa" aria-label="Linimasa status pengajuan">
    <header class="linimasa__header">
      <p class="linimasa__eyebrow">Linimasa</p>
      <h3>Perjalanan pengajuan</h3>
    </header>

    <ol class="linimasa__daftar">
      <li
        v-for="(langkah, indeks) in tahap"
        :key="langkah.kunci"
        class="linimasa__langkah"
        :class="`linimasa__langkah--${langkah.keadaan}`"
        :aria-current="langkah.keadaan === 'aktif' ? 'step' : undefined"
      >
        <span class="linimasa__titik" aria-hidden="true">{{ indeks + 1 }}</span>
        <div class="linimasa__isi">
          <p class="linimasa__label">
            {{ langkah.label }}
            <span v-if="langkah.keadaan === 'aktif'" class="linimasa__penanda">Saat ini</span>
          </p>
          <p class="linimasa__keterangan">{{ langkah.keterangan }}</p>
        </div>
      </li>
    </ol>
  </aside>
</template>

<style scoped src="../styles/status-linimasa.css"></style>
