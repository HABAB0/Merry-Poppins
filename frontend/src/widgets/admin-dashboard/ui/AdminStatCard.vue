<script setup lang="ts">
import { AppBadge, AppIcon } from '@/shared'
import type { AdminStat, AdminStatTone } from '../model/data'

defineProps<{
  stat: AdminStat
}>()

const tones: Record<AdminStatTone, string> = {
  primary: 'bg-primary/10 text-primary',
  secondary: 'bg-secondary/10 text-secondary',
  success: 'bg-success/10 text-success',
  warning: 'bg-accent/20 text-foreground',
  danger: 'bg-destructive/10 text-destructive',
}
</script>

<template>
  <article class="flex flex-col gap-4 rounded-2xl border border-border bg-background p-5 shadow-sm">
    <div class="flex items-start justify-between gap-3">
      <span
        class="flex h-11 w-11 items-center justify-center rounded-2xl"
        :class="tones[stat.tone]"
      >
        <app-icon
          :name="stat.icon"
          :size="20"
        />
      </span>

      <app-badge :variant="stat.trendVariant">
        {{ stat.trend }}
      </app-badge>
    </div>

    <div class="flex flex-col gap-0.5">
      <p class="font-second text-3xl font-black text-foreground">
        {{ stat.value }}
      </p>
      <p class="text-sm font-medium text-muted-foreground">
        {{ stat.label }}
      </p>
    </div>
  </article>
</template>
