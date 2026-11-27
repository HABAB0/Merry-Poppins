<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import { useDebounceFn } from '@vueuse/core'
import {
  AppBadge,
  AppButton,
  AppIcon,
  AppInput,
  inputVariants,
  type Application,
  type ApplicationStatus,
} from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { AdminCard } from '@/widgets/admin-shell'
import {
  applicationStatusValue,
  commentText,
  formatDate,
  statusLabel,
  statusVariant,
} from '../model/format'

interface Props {
  applications: Application[]
  statuses: ApplicationStatus[]
  initialSearch?: string
  initialStatus?: string
}

const props = defineProps<Props>()

const emit = defineEmits<{
  view: [application: Application]
  edit: [application: Application]
  delete: [application: Application]
}>()

const search = ref(props.initialSearch ?? '')
const status = ref(props.initialStatus ?? '')

const statusOptions = computed(() => [
  { value: '', label: 'Все' },
  ...props.statuses.map((item) => ({
    value: applicationStatusValue(item.name),
    label: statusLabel(item.name),
  })),
])

const runSearch = useDebounceFn((value: string, currentStatus: string): void => {
  router.get(
    AdminRoutes.applications,
    { search: value, status: currentStatus },
    {
      preserveState: true,
      preserveScroll: true,
      replace: true,
      only: ['applications', 'filters'],
    },
  )
}, 300)

watch([search, status], ([value, currentStatus]) => {
  runSearch(value, currentStatus)
})
</script>

<template>
  <admin-card
    title="Все заявки"
    description="Следите за статусом обращений"
    :padded="false"
  >
    <template #actions>
      <div class="flex w-full flex-col gap-2 sm:flex-row">
        <div class="w-full sm:w-[240px]">
          <app-input
            v-model="search"
            size="sm"
            leading-icon="search"
            placeholder="Поиск по заявкам..."
          />
        </div>
        <div class="w-full sm:w-[180px]">
          <select
            v-model="status"
            :class="inputVariants({ size: 'sm' })"
            aria-label="Фильтр по статусу"
          >
            <option
              v-for="option in statusOptions"
              :key="option.value"
              :value="option.value"
            >
              {{ option.label }}
            </option>
          </select>
        </div>
      </div>
    </template>

    <div class="overflow-x-auto">
      <div class="w-full min-w-[900px] text-left text-sm">
        <div class="grid grid-cols-6 items-center text-[11px] uppercase tracking-wider text-muted-foreground">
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
          <div class="min-w-0 px-5 py-3 text-right font-bold">
            Действия
          </div>
        </div>

        <div
          v-for="application in applications"
          :key="application.id"
          class="grid grid-cols-6 items-center border-t border-border"
        >
          <div class="min-w-0 px-5 py-3">
            <span class="font-semibold text-foreground">
              {{ application.name }}
            </span>
          </div>
          <div class="min-w-0 px-5 py-3 text-muted-foreground">
            {{ application.phone }}
          </div>
          <div class="min-w-0 truncate px-5 py-3 text-muted-foreground">
            {{ commentText(application.comment) }}
          </div>
          <div class="min-w-0 px-5 py-3 text-muted-foreground">
            {{ formatDate(application.created_at) }}
          </div>
          <div class="min-w-0 px-5 py-3">
            <app-badge :variant="statusVariant(application.status)">
              {{ statusLabel(application.status) }}
            </app-badge>
          </div>
          <div class="min-w-0 px-5 py-3">
            <div class="flex items-center justify-end gap-1">
              <app-button
                variant="ghost"
                size="icon-sm"
                aria-label="Открыть заявку"
                @click="emit('view', application)"
              >
                <app-icon
                  name="eye"
                  :size="16"
                />
              </app-button>
              <app-button
                variant="ghost"
                size="icon-sm"
                aria-label="Редактировать"
                @click="emit('edit', application)"
              >
                <app-icon
                  name="pencil"
                  :size="16"
                />
              </app-button>
              <app-button
                variant="ghost"
                size="icon-sm"
                aria-label="Удалить"
                @click="emit('delete', application)"
              >
                <app-icon
                  name="trash-2"
                  :size="16"
                />
              </app-button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="flex flex-col gap-2 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
      <p class="text-xs text-muted-foreground">
        Показано {{ applications.length }} заявок
      </p>
      <div class="flex items-center gap-2">
        <app-button
          variant="outline"
          size="sm"
          disabled
        >
          Назад
        </app-button>
        <app-button
          variant="outline"
          size="sm"
          disabled
        >
          Вперёд
        </app-button>
      </div>
    </div>
  </admin-card>
</template>
