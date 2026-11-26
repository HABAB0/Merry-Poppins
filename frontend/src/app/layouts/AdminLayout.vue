<script setup lang="ts">
import { ref } from 'vue'
import { AdminHeader, AdminSidebar } from '@/widgets/admin-shell'

const sidebarOpen = ref(false)
</script>

<template>
  <div class="min-h-screen bg-muted/40 text-foreground">
    <div id="modals" />

    <admin-sidebar
      :open="sidebarOpen"
      @close="sidebarOpen = false"
    />

    <div
      v-if="sidebarOpen"
      class="fixed inset-0 z-40 bg-foreground/40 backdrop-blur-sm lg:hidden"
      @click="sidebarOpen = false"
    />

    <div class="flex min-h-screen flex-col lg:pl-[270px]">
      <admin-header @toggle="sidebarOpen = !sidebarOpen" />

      <main class="flex-1 p-4 sm:p-6 lg:p-8">
        <slot />
      </main>
    </div>
  </div>
</template>
