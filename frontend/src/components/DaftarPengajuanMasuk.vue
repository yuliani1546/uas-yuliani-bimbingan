<script setup>
import StatusBadge from './StatusBadge.vue';
import { formatTanggalPanjang } from '../utils/formatTanggal';

const props = defineProps({
  daftar: {
    type: Array,
    required: true,
  },
  idDiproses: {
    type: Number,
    default: null,
  },
  aksiDiproses: {
    type: String,
    default: '',
  },
});

defineEmits(['setujui', 'tolak']);

function sedangMemproses(pengajuan, aksi) {
  return props.idDiproses === pengajuan.id && props.aksiDiproses === aksi;
}

function tombolNonaktif() {
  return props.idDiproses !== null;
}
</script>

<template>
  <section class="pengajuan-masuk" aria-label="Daftar pengajuan masuk">
    <div class="pengajuan-masuk__kepala" aria-hidden="true">
      <span>Mahasiswa</span>
      <span>Judul dan tanggal</span>
      <span>Dosen tujuan</span>
      <span>Status</span>
      <span>Aksi</span>
    </div>

    <ul class="pengajuan-masuk__daftar">
      <li v-for="pengajuan in daftar" :key="pengajuan.id" class="pengajuan-masuk__baris">
        <div class="pengajuan-masuk__mahasiswa">
          <p class="pengajuan-masuk__nama">{{ pengajuan.nama_mahasiswa }}</p>
          <p class="pengajuan-masuk__nim">NIM {{ pengajuan.nim }}</p>
        </div>

        <div class="pengajuan-masuk__judul">
          <p class="pengajuan-masuk__judul-teks">{{ pengajuan.judul }}</p>
          <p class="pengajuan-masuk__tanggal">
            Diajukan {{ formatTanggalPanjang(pengajuan.created_at) }}
          </p>
          <p
            v-if="pengajuan.status === 'ditolak' && pengajuan.alasan_penolakan"
            class="pengajuan-masuk__alasan"
          >
            Alasan: {{ pengajuan.alasan_penolakan }}
          </p>
        </div>

        <div class="pengajuan-masuk__dosen">
          <p class="pengajuan-masuk__nama-dosen">{{ pengajuan.nama_dosen }}</p>
          <span v-if="pengajuan.dosen_penuh" class="pengajuan-masuk__penuh">
            Dosen penuh
          </span>
        </div>

        <div class="pengajuan-masuk__status">
          <StatusBadge :status="pengajuan.status" />
        </div>

        <div class="pengajuan-masuk__aksi">
          <template v-if="pengajuan.status === 'menunggu'">
            <button
              type="button"
              class="pengajuan-masuk__tombol"
              :disabled="tombolNonaktif()"
              :aria-busy="sedangMemproses(pengajuan, 'setujui')"
              @click="$emit('setujui', pengajuan)"
            >
              <span
                v-if="sedangMemproses(pengajuan, 'setujui')"
                class="pengajuan-masuk__spinner"
                aria-hidden="true"
              ></span>
              {{ sedangMemproses(pengajuan, 'setujui') ? 'Menyetujui...' : 'Setujui' }}
            </button>
            <button
              type="button"
              class="pengajuan-masuk__tombol pengajuan-masuk__tombol--tolak"
              :disabled="tombolNonaktif()"
              :aria-busy="sedangMemproses(pengajuan, 'tolak')"
              @click="$emit('tolak', pengajuan)"
            >
              {{ sedangMemproses(pengajuan, 'tolak') ? 'Menolak...' : 'Tolak' }}
            </button>
          </template>
          <span v-else class="pengajuan-masuk__kosong-aksi" aria-hidden="true">—</span>
        </div>
      </li>
    </ul>
  </section>
</template>

<style scoped src="../styles/daftar-pengajuan-masuk.css"></style>
