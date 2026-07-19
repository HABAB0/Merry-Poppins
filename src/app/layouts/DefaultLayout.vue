<script setup lang="ts">
import { AppHeader, AppFooter } from '@/widgets'
</script>

<template>
  <div class="flex min-h-screen flex-col overflow-hidden">
    <app-header />

    <main class="flex-1">
      <slot />
    </main>

    <app-footer />
  </div>
</template>
