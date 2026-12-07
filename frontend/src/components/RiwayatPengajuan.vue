<script setup>
import StatusBadge from './StatusBadge.vue';
import { formatTanggalPanjang } from '../utils/formatTanggal';

defineProps({
  daftar: {
    type: Array,
    required: true,
  },
});
</script>

<template>
  <section class="status-riwayat">
    <header class="status-riwayat__header">
      <div>
        <p class="status-riwayat__eyebrow">Arsip</p>
        <h3>Riwayat pengajuan</h3>
      </div>
      <p class="status-riwayat__ringkasan">{{ daftar.length }} pengajuan sebelumnya</p>
    </header>

    <ul class="status-riwayat__daftar">
      <li v-for="item in daftar" :key="item.id" class="status-riwayat__item">
        <div class="status-riwayat__utama">
          <p class="status-riwayat__tanggal">{{ formatTanggalPanjang(item.created_at) }}</p>
          <h4>{{ item.judul }}</h4>
          <p class="status-riwayat__meta">
            Dosen tujuan: {{ item.nama_dosen }} · {{ item.bidang_dosen }}
          </p>
          <p
            v-if="item.status === 'ditolak' && item.alasan_penolakan"
            class="status-riwayat__alasan"
          >
            Alasan penolakan: {{ item.alasan_penolakan }}
          </p>
        </div>
        <StatusBadge :status="item.status" />
      </li>
    </ul>
  </section>
</template>

<style scoped src="../styles/status-riwayat.css"></style>
