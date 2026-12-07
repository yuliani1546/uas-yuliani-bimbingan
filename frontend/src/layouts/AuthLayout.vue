<template>
  <div class="auth-layout">
    <main class="auth-layout__card">
      <slot />
    </main>
  </div>
</template>

<style scoped>
.auth-layout {
  display: grid;
  place-items: center;
  min-height: 100vh;
  padding: 24px;
  background:
    radial-gradient(circle at 15% 20%, var(--wine-700), transparent 42%),
    linear-gradient(135deg, var(--wine-600), var(--wine-900));
}

.auth-layout__card {
  width: min(100%, 440px);
  padding: 36px 32px;
  background-color: var(--white);
  border: 1px solid var(--gold-500);
  border-top: 5px solid var(--gold-500);
  border-radius: 12px;
}
</style>
