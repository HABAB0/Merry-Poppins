<script setup lang="ts">
import { AppFooter } from '@/widgets/footer'
import { AppHeader} from '@/widgets/header'
</script>

<template>
  <div class="flex min-h-screen flex-col overflow-hidden">
    <div id="modals" />

    <app-header />

    <main class="flex-1">
      <slot />
    </main>

    <app-footer />
  </div>
</template>
