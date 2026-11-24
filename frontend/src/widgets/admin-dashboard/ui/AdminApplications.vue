<script setup lang="ts">
import { AppBadge, AppButton, AppIcon } from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { AdminCard } from '@/widgets/admin-shell'
import { applicationStatus, dashboardApplications } from '../model/data'
</script>

<template>
  <admin-card
    title="Последние заявки"
    description="Заявки на пробные занятия и экскурсии"
    :padded="false"
  >
    <template #actions>
      <app-button
        :to="AdminRoutes.applications"
        variant="ghost"
        size="sm"
      >
        Все заявки
        <app-icon
          name="arrow-right"
          :size="15"
        />
      </app-button>
    </template>

    <div class="overflow-x-auto">
      <div class="w-full min-w-[720px] text-left text-sm">
        <div>
          <div class="grid grid-cols-5 items-center text-[11px] uppercase tracking-wider text-muted-foreground">
            <div class="min-w-0 px-5 py-3 font-bold">
              Родитель
            </div>
            <div class="min-w-0 px-5 py-3 font-bold">
              Телефон
            </div>
            <div class="min-w-0 px-5 py-3 font-bold">
              Комментарий
            </div>
            <div class="min-w-0 px-5 py-3 font-bold">
              Дата
            </div>
            <div class="min-w-0 px-5 py-3 font-bold">
              Статус
            </div>
          </div>
        </div>

        <div>
          <div
            v-for="application in dashboardApplications"
            :key="application.id"
            class="grid grid-cols-5 items-center border-t border-border"
          >
            <div class="min-w-0 px-5 py-3">
              <span class="font-semibold text-foreground">{{ application.parent }}</span>
            </div>
            <div class="min-w-0 px-5 py-3 text-muted-foreground">
              {{ application.phone }}
            </div>
            <div class="min-w-0 px-5 py-3 text-muted-foreground">
              {{ application.comment }}
            </div>
            <div class="min-w-0 px-5 py-3 text-muted-foreground">
              {{ application.date }}
            </div>
            <div class="min-w-0 px-5 py-3">
              <app-badge :variant="applicationStatus[application.status].variant">
                {{ applicationStatus[application.status].label }}
              </app-badge>
            </div>
          </div>
        </div>
      </div>
    </div>
  </admin-card>
</template>
