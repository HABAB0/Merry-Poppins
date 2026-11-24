<script setup lang="ts">
import { AppBadge, AppButton, AppIcon, AdminRoutes } from '@/shared'
import { AdminCard } from '@/widgets/admin-shell'
import { dashboardNews, newsStatus } from '../model/data'
</script>

<template>
  <admin-card
    title="Последние новости"
    description="Что нового на сайте детского сада"
    :padded="false"
  >
    <template #actions>
      <app-button :to="AdminRoutes.news" variant="ghost" size="sm">
        Все новости
        <app-icon name="arrow-right" :size="15" />
      </app-button>
    </template>

    <ul class="flex flex-col">
      <li
        v-for="item in dashboardNews"
        :key="item.id"
        class="flex items-center gap-3 border-b border-border px-5 py-3 last:border-b-0"
      >
        <span
          class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary"
        >
          <app-icon name="newspaper" :size="18" />
        </span>

        <div class="flex min-w-0 flex-1 flex-col gap-0.5">
          <p class="truncate text-sm font-semibold text-foreground">
            {{ item.title }}
          </p>
          <p class="text-xs text-muted-foreground">{{ item.category }} · {{ item.date }}</p>
        </div>

        <app-badge :variant="newsStatus[item.status].variant">
          {{ newsStatus[item.status].label }}
        </app-badge>
      </li>
    </ul>
  </admin-card>
</template>
