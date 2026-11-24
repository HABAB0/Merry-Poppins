<script setup lang="ts">
import { AppButton, AppIcon, AdminRoutes } from '@/shared'
import { AdminCard } from '@/widgets/admin-shell'
import { dashboardUsers } from '../model/data'
</script>

<template>
  <admin-card
    title="Новые пользователи"
    description="Последние регистрации на сайте"
    :padded="false"
  >
    <template #actions>
      <app-button :to="AdminRoutes.users" variant="ghost" size="sm">
        Все пользователи
        <app-icon name="arrow-right" :size="15" />
      </app-button>
    </template>

    <ul class="flex flex-col">
      <li
        v-for="user in dashboardUsers"
        :key="user.id"
        class="flex items-center gap-3 border-b border-border px-5 py-3 last:border-b-0"
      >
        <div class="flex min-w-0 flex-1 flex-col gap-0.5">
          <p class="truncate text-sm font-semibold text-foreground">
            {{ user.name }}
          </p>
          <p class="text-xs text-muted-foreground">
            {{ user.role }}
          </p>
        </div>

        <span class="shrink-0 text-xs text-muted-foreground">
          {{ user.time }}
        </span>
      </li>
    </ul>
  </admin-card>
</template>
