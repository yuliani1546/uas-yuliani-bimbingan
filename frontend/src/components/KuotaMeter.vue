<script setup>
import { computed } from 'vue';

const props = defineProps({
  kuotaMaks: {
    type: Number,
    required: true,
  },
  kuotaTerisi: {
    type: Number,
    default: 0,
  },
});

const penuh = computed(() => props.kuotaTerisi >= props.kuotaMaks);
const jumlahTerisi = computed(() => Math.min(props.kuotaTerisi, props.kuotaMaks));
const daftarSlot = computed(() =>
  Array.from({ length: Math.max(props.kuotaMaks, 0) }, (_, indeks) => indeks + 1),
);

function kelasSlot(nomorSlot) {
  if (nomorSlot > jumlahTerisi.value) {
    return 'kuota-meter__slot--kosong';
  }

  return penuh.value ? 'kuota-meter__slot--penuh' : 'kuota-meter__slot--terisi';
}
</script>

<template>
  <div class="kuota-meter">
    <div
      class="kuota-meter__slot-list"
      role="img"
      :aria-label="`Kuota terisi ${kuotaTerisi} dari ${kuotaMaks}`"
    >
      <span
        v-for="nomorSlot in daftarSlot"
        :key="nomorSlot"
        class="kuota-meter__slot"
        :class="kelasSlot(nomorSlot)"
      ></span>
    </div>
    <span v-if="penuh" class="kuota-meter__label">Penuh</span>
  </div>
</template>

<style scoped>
.kuota-meter {
  display: grid;
  gap: 8px;
}

.kuota-meter__slot-list {
  display: flex;
  gap: 5px;
  width: 100%;
}

.kuota-meter__slot {
  flex: 1;
  height: 9px;
  min-width: 8px;
  border-radius: 999px;
}

.kuota-meter__slot--terisi {
  background-color: var(--wine-600);
}

.kuota-meter__slot--kosong {
  background-color: var(--cream-200);
}

.kuota-meter__slot--penuh {
  background-color: var(--gold-500);
}

.kuota-meter__label {
  color: var(--gold-500);
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}
</style>
