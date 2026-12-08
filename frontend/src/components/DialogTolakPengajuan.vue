<script setup>
import { computed, onMounted, ref } from 'vue';

const props = defineProps({
  pengajuan: {
    type: Object,
    required: true,
  },
  sedangMengirim: {
    type: Boolean,
    default: false,
  },
  pesanGalat: {
    type: String,
    default: '',
  },
});

const emit = defineEmits(['tutup', 'kirim']);

const alasan = ref('');
const galatLokal = ref('');
const kolomAlasan = ref(null);
const pesanGalatTampil = computed(() => galatLokal.value || props.pesanGalat);

onMounted(() => {
  kolomAlasan.value?.focus();
});

function mintaTutup() {
  if (props.sedangMengirim) {
    return;
  }

  emit('tutup');
}

function kirim() {
  const alasanBersih = alasan.value.trim();

  if (!alasanBersih) {
    galatLokal.value = 'Alasan penolakan wajib diisi.';
    return;
  }

  if (alasanBersih.length < 5) {
    galatLokal.value = 'Alasan penolakan minimal 5 karakter.';
    return;
  }

  galatLokal.value = '';
  emit('kirim', alasanBersih);
}
</script>

<template>
  <div class="dialog-tolak" @click.self="mintaTutup" @keydown.esc="mintaTutup">
    <section
      class="dialog-tolak__panel"
      role="dialog"
      aria-modal="true"
      aria-labelledby="judul-dialog-tolak"
    >
      <header class="dialog-tolak__kepala">
        <div>
          <p class="dialog-tolak__eyebrow">Penolakan pengajuan</p>
          <h2 id="judul-dialog-tolak">Tolak pengajuan</h2>
        </div>
        <button
          type="button"
          class="dialog-tolak__tutup"
          aria-label="Tutup dialog"
          :disabled="sedangMengirim"
          @click="mintaTutup"
        >
          ×
        </button>
      </header>

      <div class="dialog-tolak__ringkas">
        <p class="dialog-tolak__nama">
          {{ pengajuan.nama_mahasiswa }} · NIM {{ pengajuan.nim }}
        </p>
        <p class="dialog-tolak__judul">{{ pengajuan.judul }}</p>
      </div>

      <form class="dialog-tolak__form" novalidate @submit.prevent="kirim">
        <div class="dialog-tolak__field">
          <div class="dialog-tolak__label">
            <label for="alasan-tolak">Alasan penolakan</label>
            <span>{{ alasan.length }}/500</span>
          </div>
          <textarea
            id="alasan-tolak"
            ref="kolomAlasan"
            v-model="alasan"
            name="alasan"
            rows="4"
            maxlength="500"
            placeholder="Jelaskan alasan penolakan secara jelas."
            :disabled="sedangMengirim"
            :aria-invalid="Boolean(pesanGalatTampil)"
            :aria-describedby="pesanGalatTampil ? 'galat-alasan-tolak' : 'bantuan-alasan-tolak'"
            @input="galatLokal = ''"
          ></textarea>
          <p v-if="pesanGalatTampil" id="galat-alasan-tolak" class="dialog-tolak__galat" role="alert">
            {{ pesanGalatTampil }}
          </p>
          <p v-else id="bantuan-alasan-tolak" class="dialog-tolak__bantuan">
            Alasan wajib diisi, minimal 5 karakter.
          </p>
        </div>

        <div class="dialog-tolak__aksi">
          <button
            type="button"
            class="dialog-tolak__tombol dialog-tolak__tombol--sekunder"
            :disabled="sedangMengirim"
            @click="mintaTutup"
          >
            Batal
          </button>
          <button
            type="submit"
            class="dialog-tolak__tombol"
            :disabled="sedangMengirim"
            :aria-busy="sedangMengirim"
          >
            <span v-if="sedangMengirim" class="dialog-tolak__spinner" aria-hidden="true"></span>
            {{ sedangMengirim ? 'Menolak...' : 'Tolak Pengajuan' }}
          </button>
        </div>
      </form>
    </section>
  </div>
</template>

<style scoped src="../styles/dialog-tolak.css"></style>
