<script setup>
import { useToastStore } from '../stores/toast';

const toastStore = useToastStore();
</script>

<template>
  <div class="toast-host" aria-live="polite">
    <TransitionGroup name="toast">
      <article
        v-for="toast in toastStore.daftarToast"
        :key="toast.id"
        class="toast"
        :class="`toast--${toast.jenis}`"
        :role="toast.jenis === 'error' ? 'alert' : 'status'"
      >
        <p>{{ toast.pesan }}</p>
        <button
          type="button"
          class="toast__tutup"
          aria-label="Tutup notifikasi"
          @click="toastStore.tutup(toast.id)"
        >
          ×
        </button>
      </article>
    </TransitionGroup>
  </div>
</template>

<style scoped>
.toast-host {
  position: fixed;
  top: 20px;
  right: 20px;
  z-index: 50;
  display: grid;
  gap: 10px;
  width: min(360px, calc(100vw - 40px));
}

.toast {
  display: flex;
  gap: 12px;
  align-items: flex-start;
  padding: 14px 16px;
  background-color: var(--white);
  border: 1px solid var(--cream-200);
  border-left: 4px solid var(--gold-500);
  border-radius: 10px;
}

.toast--error {
  border-left-color: var(--wine-700);
}

.toast--success {
  border-left-color: var(--wine-600);
}

.toast p {
  flex: 1;
  margin: 0;
  color: var(--wine-900);
  font-size: 14px;
}

.toast__tutup {
  padding: 0 2px;
  color: var(--muted);
  background-color: transparent;
  border: 0;
  font-size: 18px;
  line-height: 1;
}

.toast__tutup:hover {
  color: var(--wine-700);
}

.toast-enter-active,
.toast-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}

.toast-enter-from,
.toast-leave-to {
  opacity: 0;
  transform: translateX(12px);
}
</style>
