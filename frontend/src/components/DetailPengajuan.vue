<script setup>
import { computed } from 'vue';
import { RouterLink } from 'vue-router';
import StatusBadge from './StatusBadge.vue';
import { formatTanggalPanjang } from '../utils/formatTanggal';

const props = defineProps({
  pengajuan: {
    type: Object,
    required: true,
  },
  sedangMembatalkan: {
    type: Boolean,
    default: false,
  },
});

defineEmits(['batalkan']);

const disetujui = computed(() => props.pengajuan.status === 'disetujui');
const ditolak = computed(() => props.pengajuan.status === 'ditolak');
const dibatalkan = computed(() => props.pengajuan.status === 'dibatalkan');
const menunggu = computed(() => props.pengajuan.status === 'menunggu');
const labelDosen = computed(() => (disetujui.value ? 'Dosen pembimbing' : 'Dosen tujuan'));
const tanggalDiajukan = computed(() => formatTanggalPanjang(props.pengajuan.created_at));

function teksAtauStrip(nilai) {
  return nilai?.trim() ? nilai : '-';
}
</script>

<template>
  <article class="status-detail">
    <header class="status-detail__header">
      <div class="status-detail__judul">
        <p class="status-detail__eyebrow">Pengajuan terbaru</p>
        <h3>{{ pengajuan.judul }}</h3>
      </div>
      <StatusBadge :status="pengajuan.status" />
    </header>

    <dl class="status-detail__meta">
      <div>
        <dt>{{ labelDosen }}</dt>
        <dd>{{ pengajuan.nama_dosen }}</dd>
      </div>
      <div>
        <dt>Bidang topik</dt>
        <dd>{{ pengajuan.bidang_dosen }}</dd>
      </div>
      <div>
        <dt>Tanggal diajukan</dt>
        <dd>{{ tanggalDiajukan }}</dd>
      </div>
    </dl>

    <section v-if="disetujui" class="status-detail__sorotan status-detail__sorotan--disetujui">
      <p class="status-detail__sorotan-label">Dosen pembimbing</p>
      <p class="status-detail__sorotan-nama">{{ pengajuan.nama_dosen }}</p>
      <p class="status-detail__sorotan-catatan">
        Pengajuan disetujui. Silakan lanjutkan proses bimbingan dengan dosen pembimbing Anda.
      </p>
    </section>

    <section v-else-if="ditolak" class="status-detail__sorotan status-detail__sorotan--ditolak">
      <p class="status-detail__sorotan-label">Alasan penolakan</p>
      <p class="status-detail__sorotan-alasan">
        {{ pengajuan.alasan_penolakan || 'Kaprodi tidak mencantumkan alasan penolakan.' }}
      </p>
      <RouterLink class="status-detail__tombol" to="/pengajuan">Ajukan Lagi</RouterLink>
    </section>

    <section v-else-if="dibatalkan" class="status-detail__sorotan status-detail__sorotan--dibatalkan">
      <p class="status-detail__sorotan-label">Pengajuan dibatalkan</p>
      <p class="status-detail__sorotan-catatan">
        Pengajuan ini telah dibatalkan. Silakan ajukan judul baru jika sudah siap.
      </p>
      <RouterLink class="status-detail__tombol" to="/pengajuan">Ajukan Judul</RouterLink>
    </section>

    <section v-if="menunggu" class="status-detail__aksi">
      <p class="status-detail__aksi-catatan">
        Pengajuan masih menunggu persetujuan Kaprodi. Anda dapat membatalkannya.
      </p>
      <button
        type="button"
        class="status-detail__tombol status-detail__tombol--sekunder"
        :disabled="sedangMembatalkan"
        :aria-busy="sedangMembatalkan"
        @click="$emit('batalkan')"
      >
        {{ sedangMembatalkan ? 'Membatalkan...' : 'Batalkan Pengajuan' }}
      </button>
    </section>

    <section class="status-detail__bagian">
      <h4>Abstrak</h4>
      <p>{{ teksAtauStrip(pengajuan.abstrak) }}</p>
    </section>

    <section class="status-detail__bagian">
      <h4>Latar belakang</h4>
      <p>{{ teksAtauStrip(pengajuan.latar_belakang) }}</p>
    </section>

    <section class="status-detail__bagian">
      <h4>Rumusan masalah</h4>
      <p>{{ teksAtauStrip(pengajuan.rumusan_masalah) }}</p>
    </section>
  </article>
</template>

<style scoped src="../styles/status-detail.css"></style>
