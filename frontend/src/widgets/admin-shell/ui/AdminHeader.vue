<script setup lang="ts">
import { ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import { AppButton, AppIcon, AppInput } from '@/shared'
import { AdminRoutes } from '@/shared/lib'

defineEmits<{
  toggle: []
}>()

const search = ref('')
</script>

<template>
  <header
    class="sticky top-0 z-30 flex h-20 items-center gap-3 border-b border-border bg-background/90 px-4 backdrop-blur-md sm:px-6"
  >
    <app-button
      variant="ghost"
      size="icon-sm"
      class="shrink-0 lg:hidden"
      aria-label="Открыть меню"
      @click="$emit('toggle')"
    >
      <app-icon
        name="panel-left"
        :size="20"
      />
    </app-button>

    <div class="w-full max-w-[340px]">
      <app-input
        v-model="search"
        size="sm"
        leading-icon="search"
        placeholder="Поиск по панели..."
      />
    </div>

    <div class="flex flex-1 items-center justify-end gap-2 sm:gap-4">
      <app-button
        variant="ghost"
        size="icon-sm"
        class="relative"
        aria-label="Уведомления"
      >
        <app-icon
          name="bell"
          :size="20"
        />
        <span class="absolute right-2.5 top-2.5 h-2 w-2 rounded-full bg-primary ring-2 ring-background" />
      </app-button>

      <Link
        :href="AdminRoutes.settings"
        class="flex items-center gap-2 rounded-2xl px-2 py-1.5 transition-colors hover:bg-muted"
      >
        <span class="hidden flex-col items-start sm:flex">
          <span class="text-sm font-bold text-foreground">Ольга Волкова</span>
          <span class="text-[11px] font-medium text-muted-foreground">Superadmin</span>
        </span>
        <app-icon
          name="chevron-right"
          :size="16"
          class="hidden text-muted-foreground sm:block"
        />
      </Link>
    </div>
  </header>
</template>
