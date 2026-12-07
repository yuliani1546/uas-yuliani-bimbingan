<script setup>
import { computed } from 'vue';
import DosenCard from './DosenCard.vue';

const props = defineProps({
  daftarDosen: {
    type: Array,
    required: true,
  },
  dosenTerpilih: {
    type: Object,
    default: null,
  },
});

defineEmits(['pilih', 'lanjut']);

const totalSlot = computed(() =>
  props.daftarDosen.reduce(
    (total, dosen) =>
      total + (dosen.sisa_kuota ?? Math.max(dosen.kuota_maks - dosen.kuota_terisi, 0)),
    0,
  ),
);

const ringkasanKuota = computed(
  () => `${props.daftarDosen.length} dosen, ${totalSlot.value} slot tersedia`,
);

function labelAksi(dosen) {
  if (dosen.penuh) {
    return 'Kuota penuh';
  }

  return props.dosenTerpilih?.id === dosen.id ? 'Dipilih' : 'Pilih dosen';
}
</script>

<template>
  <section class="pengajuan-panel">
    <header class="pengajuan-panel__header">
      <div>
        <p class="pengajuan-eyebrow">Langkah 1</p>
        <h3>Pilih dosen pembimbing</h3>
        <p>Tinjau bidang dan sisa kuota. Dosen dengan kuota penuh tidak dapat dipilih.</p>
      </div>
      <p class="pengajuan-panel__ringkasan">{{ ringkasanKuota }}</p>
    </header>

    <div class="pengajuan-dosen-grid">
      <label
        v-for="dosen in daftarDosen"
        :key="dosen.id"
        class="pengajuan-dosen-opsi"
        :class="{
          'pengajuan-dosen-opsi--terpilih': dosenTerpilih?.id === dosen.id,
          'pengajuan-dosen-opsi--penuh': dosen.penuh,
        }"
      >
        <input
          class="pengajuan-dosen-opsi__radio"
          type="radio"
          name="dosen-pembimbing"
          :value="dosen.id"
          :checked="dosenTerpilih?.id === dosen.id"
          :disabled="dosen.penuh"
          :aria-label="`Pilih ${dosen.nama}`"
          @change="$emit('pilih', dosen)"
        />
        <DosenCard :dosen="dosen">
          <template #aksi>
            <span
              class="pengajuan-dosen-opsi__aksi"
              :class="{ 'pengajuan-dosen-opsi__aksi--terpilih': dosenTerpilih?.id === dosen.id }"
            >
              {{ labelAksi(dosen) }}
            </span>
          </template>
        </DosenCard>
      </label>
    </div>

    <footer class="pengajuan-aksi">
      <p class="pengajuan-aksi__catatan">
        {{
          dosenTerpilih
            ? `${dosenTerpilih.nama} dipilih sebagai dosen pembimbing.`
            : 'Pilih satu dosen untuk melanjutkan.'
        }}
      </p>
      <button
        type="button"
        class="pengajuan-tombol"
        :disabled="!dosenTerpilih"
        @click="$emit('lanjut')"
      >
        Lanjut
      </button>
    </footer>
  </section>
</template>

<style src="../styles/pengajuan-dosen.css"></style>
