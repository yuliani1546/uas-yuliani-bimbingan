<script setup>
import { computed } from 'vue';

const props = defineProps({
  status: {
    type: String,
    required: true,
  },
});

const labelStatus = {
  menunggu: 'Menunggu',
  disetujui: 'Disetujui',
  ditolak: 'Ditolak',
  dibatalkan: 'Dibatalkan',
};

const label = computed(() => labelStatus[props.status] ?? props.status);
const kelasStatus = computed(() => `status-badge--${props.status}`);
</script>

<template>
  <span class="status-badge" :class="kelasStatus">{{ label }}</span>
</template>

<style scoped>
.status-badge {
  display: inline-flex;
  align-items: center;
  padding: 4px 10px;
  border: 1px solid transparent;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 700;
}

.status-badge--menunggu {
  color: var(--wine-900);
  background-color: var(--gold-50);
  border-color: var(--gold-500);
}

.status-badge--disetujui {
  color: var(--gold-200);
  background-color: var(--wine-600);
  border-color: var(--wine-600);
}

.status-badge--ditolak,
.status-badge--dibatalkan {
  color: var(--grey-warm);
  background-color: var(--cream-200);
  border-color: var(--cream-200);
}
</style>
