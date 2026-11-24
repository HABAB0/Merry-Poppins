<script setup lang="ts">
import { AppButton, AppIcon } from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { AdminPageHeader } from '@/widgets/admin-shell'
import {
  AdminApplications,
  AdminLatestNews,
  AdminNewUsers,
  AdminStats,
} from '@/widgets/admin-dashboard'
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Доброе утро, Ольга!"
      description="Пятница, 20 ноября 2026 — вот что происходит в «Мэри Поппинс» сегодня"
    >
      <template #actions>
        <app-button
          :to="AdminRoutes.news"
          size="sm"
        >
          <app-icon
            name="plus"
            :size="16"
          />
          Добавить новость
        </app-button>
      </template>
    </admin-page-header>

    <admin-stats />

    <div class="grid gap-6 xl:grid-cols-2">
      <admin-latest-news />
      <admin-new-users />
    </div>

    <admin-applications />
  </div>
</template>
