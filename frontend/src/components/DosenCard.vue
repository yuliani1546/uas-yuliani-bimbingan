<script setup>
import { computed } from 'vue';
import KuotaMeter from './KuotaMeter.vue';

const props = defineProps({
  dosen: {
    type: Object,
    required: true,
  },
});

const sisaKuota = computed(() => {
  if (typeof props.dosen.sisa_kuota === 'number') {
    return props.dosen.sisa_kuota;
  }

  return Math.max(props.dosen.kuota_maks - props.dosen.kuota_terisi, 0);
});
</script>

<template>
  <article class="dosen-card">
    <header class="dosen-card__header">
      <h3>{{ dosen.nama }}</h3>
      <p>{{ dosen.bidang }}</p>
    </header>

    <KuotaMeter :kuota-maks="dosen.kuota_maks" :kuota-terisi="dosen.kuota_terisi" />

    <p class="dosen-card__sisa">
      {{ dosen.penuh ? 'Kuota bimbingan penuh' : `Sisa ${sisaKuota} slot bimbingan` }}
    </p>

    <div v-if="$slots.aksi" class="dosen-card__aksi">
      <slot name="aksi" />
    </div>
  </article>
</template>

<style scoped>
.dosen-card {
  display: grid;
  gap: 14px;
  padding: 20px;
  background-color: var(--white);
  border: 1px solid var(--cream-200);
  border-radius: 12px;
}

.dosen-card__header h3 {
  margin: 0 0 2px;
  color: var(--wine-900);
  font-size: 1.05rem;
}

.dosen-card__header p {
  margin: 0;
  color: var(--muted);
  font-size: 13px;
}

.dosen-card__sisa {
  margin: 0;
  color: var(--muted);
  font-size: 13px;
}

.dosen-card__aksi {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}
</style>
