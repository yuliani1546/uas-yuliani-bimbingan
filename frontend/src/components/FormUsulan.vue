<script setup>
import { computed } from 'vue';
import KuotaMeter from './KuotaMeter.vue';

const props = defineProps({
  dosen: {
    type: Object,
    required: true,
  },
  isian: {
    type: Object,
    required: true,
  },
  galatField: {
    type: Object,
    required: true,
  },
  pesanGalat: {
    type: String,
    default: '',
  },
  sedangMengirim: {
    type: Boolean,
    default: false,
  },
});

defineEmits(['ubah', 'kembali', 'kirim']);

const sisaKuota = computed(() => {
  if (typeof props.dosen.sisa_kuota === 'number') {
    return props.dosen.sisa_kuota;
  }

  return Math.max(props.dosen.kuota_maks - props.dosen.kuota_terisi, 0);
});
</script>

<template>
  <section class="pengajuan-panel">
    <header class="pengajuan-panel__header">
      <div>
        <p class="pengajuan-eyebrow">Langkah 2</p>
        <h3>Isi usulan judul</h3>
        <p>Lengkapi seluruh isian berikut. Semua field wajib diisi.</p>
      </div>
    </header>

    <div class="pengajuan-ringkas">
      <div>
        <p class="pengajuan-ringkas__label">Dosen pembimbing pilihan Anda</p>
        <h4>{{ dosen.nama }}</h4>
        <p class="pengajuan-ringkas__bidang">Bidang topik: {{ dosen.bidang }}</p>
      </div>
      <div class="pengajuan-ringkas__kuota">
        <KuotaMeter :kuota-maks="dosen.kuota_maks" :kuota-terisi="dosen.kuota_terisi" />
        <p>{{ dosen.penuh ? 'Kuota bimbingan penuh' : `Sisa ${sisaKuota} slot bimbingan` }}</p>
      </div>
    </div>

    <p v-if="pesanGalat" class="pengajuan-alert" role="alert">{{ pesanGalat }}</p>

    <form class="pengajuan-form" novalidate @submit.prevent="$emit('kirim')">
      <div class="pengajuan-field">
        <div class="pengajuan-field__label">
          <label for="judul-pengajuan">Judul tugas akhir</label>
          <span class="pengajuan-field__hitung">{{ isian.judul.length }}/200</span>
        </div>
        <input
          id="judul-pengajuan"
          type="text"
          name="judul"
          maxlength="200"
          :value="isian.judul"
          placeholder="Contoh: Sistem Informasi Pemantauan Kuota Bimbingan"
          :aria-invalid="Boolean(galatField.judul)"
          :aria-describedby="galatField.judul ? 'galat-judul' : undefined"
          @input="$emit('ubah', 'judul', $event.target.value)"
        />
        <p v-if="galatField.judul" id="galat-judul" class="pengajuan-field__galat">
          {{ galatField.judul }}
        </p>
        <p v-else class="pengajuan-field__bantuan">Maksimal 200 karakter.</p>
      </div>

      <div class="pengajuan-field">
        <div class="pengajuan-field__label">
          <label for="abstrak-pengajuan">Abstrak</label>
          <span class="pengajuan-field__hitung">{{ isian.abstrak.length }} karakter</span>
        </div>
        <textarea
          id="abstrak-pengajuan"
          name="abstrak"
          rows="4"
          :value="isian.abstrak"
          placeholder="Ringkasan singkat usulan tugas akhir Anda."
          :aria-invalid="Boolean(galatField.abstrak)"
          :aria-describedby="galatField.abstrak ? 'galat-abstrak' : undefined"
          @input="$emit('ubah', 'abstrak', $event.target.value)"
        ></textarea>
        <p v-if="galatField.abstrak" id="galat-abstrak" class="pengajuan-field__galat">
          {{ galatField.abstrak }}
        </p>
        <p v-else class="pengajuan-field__bantuan">Minimal 50 karakter.</p>
      </div>

      <div class="pengajuan-field">
        <div class="pengajuan-field__label">
          <label for="latar-belakang-pengajuan">Latar belakang</label>
          <span class="pengajuan-field__hitung">{{ isian.latar_belakang.length }} karakter</span>
        </div>
        <textarea
          id="latar-belakang-pengajuan"
          name="latar_belakang"
          rows="5"
          :value="isian.latar_belakang"
          placeholder="Jelaskan masalah dan alasan pemilihan topik ini."
          :aria-invalid="Boolean(galatField.latar_belakang)"
          :aria-describedby="galatField.latar_belakang ? 'galat-latar-belakang' : undefined"
          @input="$emit('ubah', 'latar_belakang', $event.target.value)"
        ></textarea>
        <p v-if="galatField.latar_belakang" id="galat-latar-belakang" class="pengajuan-field__galat">
          {{ galatField.latar_belakang }}
        </p>
        <p v-else class="pengajuan-field__bantuan">Minimal 50 karakter.</p>
      </div>

      <div class="pengajuan-field">
        <div class="pengajuan-field__label">
          <label for="rumusan-masalah-pengajuan">Rumusan masalah</label>
          <span class="pengajuan-field__hitung">
            {{ isian.rumusan_masalah.length }} karakter
          </span>
        </div>
        <textarea
          id="rumusan-masalah-pengajuan"
          name="rumusan_masalah"
          rows="4"
          :value="isian.rumusan_masalah"
          placeholder="Tuliskan pertanyaan atau fokus masalah yang akan diselesaikan."
          :aria-invalid="Boolean(galatField.rumusan_masalah)"
          :aria-describedby="galatField.rumusan_masalah ? 'galat-rumusan-masalah' : undefined"
          @input="$emit('ubah', 'rumusan_masalah', $event.target.value)"
        ></textarea>
        <p
          v-if="galatField.rumusan_masalah"
          id="galat-rumusan-masalah"
          class="pengajuan-field__galat"
        >
          {{ galatField.rumusan_masalah }}
        </p>
        <p v-else class="pengajuan-field__bantuan">Minimal 20 karakter.</p>
      </div>

      <div class="pengajuan-form__aksi">
        <button
          type="button"
          class="pengajuan-tombol pengajuan-tombol--sekunder"
          :disabled="sedangMengirim"
          @click="$emit('kembali')"
        >
          Kembali
        </button>
        <button
          type="submit"
          class="pengajuan-tombol"
          :disabled="sedangMengirim"
          :aria-busy="sedangMengirim"
        >
          <span v-if="sedangMengirim" class="pengajuan-spinner" aria-hidden="true"></span>
          {{ sedangMengirim ? 'Mengirim...' : 'Kirim Pengajuan' }}
        </button>
      </div>
    </form>
  </section>
</template>

<style src="../styles/pengajuan-form.css"></style>
