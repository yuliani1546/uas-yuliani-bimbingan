<script setup>
import { onMounted } from 'vue';
import { RouterLink } from 'vue-router';
import AppLayout from '../layouts/AppLayout.vue';
import DaftarPengajuanMasuk from '../components/DaftarPengajuanMasuk.vue';
import DialogTolakPengajuan from '../components/DialogTolakPengajuan.vue';
import { usePengajuanKaprodi } from '../composables/usePengajuanKaprodi';

const {
  pilihanStatus,
  daftarPengajuan,
  filterStatus,
  sedangMemuat,
  pesanGalat,
  pesanAksi,
  idDiproses,
  aksiDiproses,
  pengajuanAkanDitolak,
  sedangMenolak,
  galatTolak,
  labelFilter,
  muatPengajuan,
  gantiFilter,
  setujuiPengajuanMasuk,
  bukaDialogTolak,
  tutupDialogTolak,
  kirimPenolakan,
} = usePengajuanKaprodi();

onMounted(muatPengajuan);
</script>

<template>
  <AppLayout>
    <div class="pengajuan-kaprodi">
      <section class="pengajuan-kaprodi__banner">
        <div class="pengajuan-kaprodi__banner-teks">
          <p class="pengajuan-kaprodi__eyebrow">Ruang Kaprodi</p>
          <h2>Pengajuan Masuk</h2>
          <p>Tinjau usulan judul tugas akhir dan tentukan persetujuan setiap pengajuan.</p>
        </div>
        <RouterLink class="pengajuan-kaprodi__banner-tautan" :to="{ name: 'kaprodi' }">
          Kembali ke dashboard
        </RouterLink>
      </section>

      <section class="pengajuan-kaprodi__panel">
        <header class="pengajuan-kaprodi__toolbar">
          <div>
            <p class="pengajuan-kaprodi__eyebrow">Daftar pengajuan</p>
            <h3>Pengajuan mahasiswa</h3>
          </div>
          <p class="pengajuan-kaprodi__ringkasan">
            {{ daftarPengajuan.length }} pengajuan
          </p>
        </header>

        <nav class="pengajuan-kaprodi__filter" aria-label="Filter status pengajuan">
          <button
            v-for="pilihan in pilihanStatus"
            :key="pilihan.nilai"
            type="button"
            class="pengajuan-kaprodi__filter-tombol"
            :class="{
              'pengajuan-kaprodi__filter-tombol--aktif': filterStatus === pilihan.nilai,
            }"
            :aria-pressed="filterStatus === pilihan.nilai"
            :disabled="sedangMemuat || idDiproses !== null"
            @click="gantiFilter(pilihan.nilai)"
          >
            {{ pilihan.label }}
          </button>
        </nav>

        <p v-if="pesanAksi" class="pengajuan-kaprodi__alert" role="alert">
          {{ pesanAksi }}
        </p>

        <div
          v-if="sedangMemuat"
          class="pengajuan-kaprodi__state pengajuan-kaprodi__state--memuat"
          role="status"
          aria-live="polite"
        >
          <span class="pengajuan-kaprodi__spinner" aria-hidden="true"></span>
          <p>Memuat daftar pengajuan...</p>
        </div>

        <section
          v-else-if="pesanGalat"
          class="pengajuan-kaprodi__state pengajuan-kaprodi__state--galat"
          role="alert"
        >
          <h3>Daftar pengajuan gagal dimuat</h3>
          <p>{{ pesanGalat }}</p>
          <button type="button" class="pengajuan-kaprodi__tombol" @click="muatPengajuan()">
            Coba lagi
          </button>
        </section>

        <section v-else-if="daftarPengajuan.length === 0" class="pengajuan-kaprodi__kosong">
          <h3>{{ filterStatus === 'semua' ? 'Belum ada pengajuan' : 'Tidak ada pengajuan' }}</h3>
          <p v-if="filterStatus === 'semua'">Belum ada pengajuan yang tercatat saat ini.</p>
          <p v-else>Tidak ada pengajuan dengan status {{ labelFilter }} saat ini.</p>
          <button
            v-if="filterStatus !== 'semua'"
            type="button"
            class="pengajuan-kaprodi__tombol"
            @click="gantiFilter('semua')"
          >
            Tampilkan semua
          </button>
        </section>

        <DaftarPengajuanMasuk
          v-else
          :daftar="daftarPengajuan"
          :id-diproses="idDiproses"
          :aksi-diproses="aksiDiproses"
          @setujui="setujuiPengajuanMasuk"
          @tolak="bukaDialogTolak"
        />
      </section>

      <DialogTolakPengajuan
        v-if="pengajuanAkanDitolak"
        :pengajuan="pengajuanAkanDitolak"
        :sedang-mengirim="sedangMenolak"
        :pesan-galat="galatTolak"
        @tutup="tutupDialogTolak"
        @kirim="kirimPenolakan"
      />
    </div>
  </AppLayout>
</template>

<style scoped src="../styles/pengajuan-kaprodi.css"></style>
