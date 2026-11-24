<script setup lang="ts">
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import { AppButton, AppIcon, Routes, AdminRoutes } from '@/shared'
import { adminNav, normalizeUrl } from '../model/nav'

defineProps<{
  open: boolean
}>()

const emit = defineEmits<{
  close: []
}>()

const page = usePage()
const currentUrl = computed(() => normalizeUrl(page.url))
</script>

<template>
  <aside
    class="fixed inset-y-0 left-0 z-50 flex w-[270px] flex-col border-r border-border bg-background transition-transform duration-300"
    :class="open ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
  >
    <div class="flex h-20 items-center justify-between border-b border-border px-6">
      <Link
        :href="AdminRoutes.dashboard"
        class="flex items-center gap-3 text-left"
        @click="emit('close')"
      >
        <span
          class="flex h-10 w-10 items-center justify-center rounded-2xl bg-primary font-second text-lg font-black text-white"
        >

          <app-icon name="logo" class="color" :size="30" />
        </span>
        <span>
          <span class="block font-second text-sm font-black text-foreground">Мэри Поппинс</span>
          <span class="block text-[11px] font-medium text-muted-foreground">Панель управления</span>
        </span>
      </Link>

      <app-button
        variant="ghost"
        size="icon-sm"
        class="lg:hidden"
        aria-label="Закрыть меню"
        @click="emit('close')"
      >
        <app-icon name="x" :size="19" />
      </app-button>
    </div>

    <nav class="flex-1 overflow-y-auto px-4 py-5">
      <p class="px-3 pb-3 text-[10px] font-bold tracking-[0.16em] text-muted-foreground uppercase">
        Управление
      </p>

      <div class="flex flex-col gap-1">
        <Link
          v-for="item in adminNav"
          :key="item.to"
          :href="item.to"
          class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition-all"
          :class="
            currentUrl === item.to
              ? 'bg-primary/10 text-primary'
              : 'text-muted-foreground hover:bg-muted hover:text-foreground'
          "
          @click="emit('close')"
        >
          <app-icon
            :name="item.icon"
            :size="18"
            :class="currentUrl === item.to ? 'text-primary' : 'text-muted-foreground'"
          />
          <span class="flex-1">{{ item.label }}</span>
          <span
            v-if="item.badge"
            class="rounded-full bg-primary px-2 py-0.5 text-[10px] font-bold text-white"
          >
            {{ item.badge }}
          </span>
        </Link>
      </div>
    </nav>

    <div class="border-t border-border p-4">
      <Link
        :href="Routes.home"
        class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-muted-foreground transition-colors hover:bg-destructive/10 hover:text-destructive"
      >
        <app-icon name="log-out" :size="18" />
        Выйти на сайт
      </Link>
    </div>
  </aside>
</template>
