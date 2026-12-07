<script setup lang="ts">
import { ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import { useDebounceFn } from '@vueuse/core'
import {
  AppBadge,
  AppButton,
  AppIcon,
  AppInput,
  inputVariants,
  useModal,
  type Worker,
  type WorkerStatus,
} from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { AdminCard } from '@/widgets/admin-shell'
import { formatDate, fullName, statusLabel, statusVariant } from '../model/format'
import DeleteWorkerModal from './DeleteWorkerModal.vue'

interface Props {
  workers: Worker[]
  statuses: WorkerStatus[]
  initialSearch?: string
  initialStatusId?: string
}

const props = defineProps<Props>()

const emit = defineEmits<{
  view: [worker: Worker]
  edit: [worker: Worker]
}>()

const search = ref(props.initialSearch ?? '')
const statusId = ref(props.initialStatusId ?? '')
const pageError = ref('')
const workerToDelete = ref<Worker | null>(null)

const { openModal } = useModal()

const runSearch = useDebounceFn((value: string, status: string): void => {
  pageError.value = ''
  router.get(
    AdminRoutes.staff,
    { search: value, status_id: status },
    {
      preserveState: true,
      preserveScroll: true,
      replace: true,
      only: ['workers', 'filters'],
    },
  )
}, 300)

watch([search, statusId], ([value, status]) => {
  runSearch(value, status)
})

const statusName = (status: WorkerStatus): string => statusLabel(status)

const requestDelete = (worker: Worker): void => {
  workerToDelete.value = worker
  openModal('delete-worker')
}

const confirmDelete = (): void => {
  const worker = workerToDelete.value
  if (!worker) return

  pageError.value = ''
  router.delete(`${AdminRoutes.staff}/${worker.id}`, {
    preserveScroll: true,
    onError: () => {
      pageError.value = 'Не удалось удалить сотрудника.'
    },
  })

  workerToDelete.value = null
}
</script>

<template>
  <admin-card
    title="Сотрудники"
    description="Список сотрудников и их статусов"
    :padded="false"
  >
    <template #actions>
      <div class="flex w-full flex-col gap-2 sm:flex-row">
        <div class="w-full sm:w-[240px]">
          <app-input
            v-model="search"
            size="sm"
            leading-icon="search"
            placeholder="Поиск сотрудника..."
          />
        </div>

        <div class="w-full sm:w-[180px]">
          <select
            v-model="statusId"
            :class="inputVariants({ size: 'sm' })"
            aria-label="Фильтр по статусу"
          >
            <option value="">Все статусы</option>
            <option v-for="status in statuses" :key="status.id" :value="String(status.id)">
              {{ statusName(status) }}
            </option>
          </select>
        </div>
      </div>
    </template>

    <p
      v-if="pageError"
      class="mx-5 mt-4 rounded-xl border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive"
    >
      {{ pageError }}
    </p>

    <div class="overflow-x-auto">
      <div class="w-full min-w-[920px] text-left text-sm">
        <div class="grid grid-cols-6 items-center text-[11px] uppercase tracking-wider text-muted-foreground">
          <div class="min-w-0 px-5 py-3 font-bold">Сотрудник</div>
          <div class="min-w-0 px-5 py-3 font-bold">Должность</div>
          <div class="min-w-0 px-5 py-3 font-bold">Стаж</div>
          <div class="min-w-0 px-5 py-3 font-bold">Статус</div>
          <div class="min-w-0 px-5 py-3 font-bold">Добавлен</div>
          <div class="min-w-0 px-5 py-3 text-right font-bold">Действия</div>
        </div>

        <div
          v-for="worker in workers"
          :key="worker.id"
          class="grid grid-cols-6 items-center border-t border-border"
        >
          <div class="min-w-0 px-5 py-3">
            <p class="truncate font-semibold text-foreground">{{ fullName(worker) }}</p>
            <p class="truncate text-xs text-muted-foreground">{{ worker.certificates || 'Без сертификатов' }}</p>
          </div>
          <div class="min-w-0 px-5 py-3 text-muted-foreground">{{ worker.post }}</div>
          <div class="min-w-0 px-5 py-3 text-muted-foreground">{{ worker.experience }} лет</div>
          <div class="min-w-0 px-5 py-3">
            <app-badge :variant="statusVariant(worker.status)">
              {{ statusLabel(worker.status) }}
            </app-badge>
          </div>
          <div class="min-w-0 px-5 py-3 text-muted-foreground">{{ formatDate(worker.created_at) }}</div>
          <div class="min-w-0 px-5 py-3">
            <div class="flex items-center justify-end gap-1">
              <app-button variant="ghost" size="icon-sm" aria-label="Просмотр" @click="emit('view', worker)">
                <app-icon name="eye" :size="16" />
              </app-button>
              <app-button variant="ghost" size="icon-sm" aria-label="Редактировать" @click="emit('edit', worker)">
                <app-icon name="pencil" :size="16" />
              </app-button>
              <app-button variant="ghost" size="icon-sm" aria-label="Удалить" @click="requestDelete(worker)">
                <app-icon name="trash-2" :size="16" />
              </app-button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="flex flex-col gap-2 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
      <p class="text-xs text-muted-foreground">Показано {{ workers.length }} сотрудников</p>
    </div>

    <delete-worker-modal
      v-if="workerToDelete"
      :worker="workerToDelete"
      @confirm="confirmDelete"
      @cancel="workerToDelete = null"
    />
  </admin-card>
</template>
