<script setup>
defineProps({
  label: {
    type: String,
    required: true,
  },
  nilai: {
    type: [String, Number],
    required: true,
  },
  keterangan: {
    type: String,
    default: '',
  },
});
</script>

<template>
  <article class="stat-card">
    <p class="stat-card__label">{{ label }}</p>
    <p class="stat-card__nilai">{{ nilai }}</p>
    <p v-if="keterangan" class="stat-card__keterangan">{{ keterangan }}</p>
  </article>
</template>

<style scoped>
.stat-card {
  padding: 18px 20px;
  background-color: var(--white);
  border: 1px solid var(--cream-200);
  border-left: 4px solid var(--wine-600);
  border-radius: 12px;
}

.stat-card__label {
  margin: 0 0 8px;
  color: var(--muted);
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

.stat-card__nilai {
  margin: 0;
  color: var(--wine-600);
  font-size: 2rem;
  font-weight: 700;
  line-height: 1;
}

.stat-card__keterangan {
  margin: 8px 0 0;
  color: var(--muted);
  font-size: 13px;
}
</style>
