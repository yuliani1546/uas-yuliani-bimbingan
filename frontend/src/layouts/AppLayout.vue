<script setup>
import AppHeader from '../components/AppHeader.vue';
import AppSidebar from '../components/AppSidebar.vue';
</script>

<template>
  <div class="app-layout">
    <AppSidebar />

    <div class="app-main">
      <AppHeader />

      <main class="app-content">
        <slot />
      </main>
    </div>
  </div>
</template>

<style scoped>
.app-layout {
  display: grid;
  grid-template-columns: 260px minmax(0, 1fr);
  min-height: 100vh;
  background-color: var(--cream-50);
}

.app-main {
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.app-content {
  width: 100%;
  max-width: 1200px;
  padding: 28px;
}

@media (max-width: 860px) {
  .app-layout {
    grid-template-columns: 1fr;
  }

  .app-content {
    padding: 20px;
  }
}
</style>
