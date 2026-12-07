<script setup lang="ts">
import { computed, ref } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { AppButton, AppIcon } from '@/shared'
import { AdminPageHeader } from '@/widgets/admin-shell'
import {
  WorkerDetailsPanel,
  WorkerFormPanel,
  WorkersStats,
  WorkersTable,
  type WorkerPanelMode,
} from '@/features/staff'

interface StaffPageProps extends App.PageProps {
  [key: string]: unknown
  workers: App.Models.Worker[]
  workerStatuses: App.Models.WorkerStatus[]
  filters?: { search: string; status_id: string }
}

const page = usePage<StaffPageProps>()

const workers = computed(() => page.props.workers ?? [])
const workerStatuses = computed(() => page.props.workerStatuses ?? [])

const mode = ref<WorkerPanelMode>(null)
const selectedWorker = ref<App.Models.Worker | null>(null)

const closePanel = (): void => {
  mode.value = null
  selectedWorker.value = null
}

const openCreate = (): void => {
  selectedWorker.value = null
  mode.value = 'create'
}

const openEdit = (worker: App.Models.Worker): void => {
  selectedWorker.value = worker
  mode.value = 'edit'
}

const openShow = (worker: App.Models.Worker): void => {
  selectedWorker.value = worker
  mode.value = 'show'
}
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Сотрудники"
      description="Список сотрудников центра, должностей и статусов"
    >
      <template #actions>
        <app-button size="sm" @click="openCreate">
          <app-icon name="user-plus" :size="16" />
          Добавить сотрудника
        </app-button>
      </template>
    </admin-page-header>

    <workers-stats :workers="workers" />

    <worker-form-panel
      v-if="mode === 'create' || mode === 'edit'"
      :key="selectedWorker?.id ?? 'create'"
      :statuses="workerStatuses"
      :worker="mode === 'edit' ? selectedWorker : null"
      @close="closePanel"
    />

    <worker-details-panel
      v-else-if="mode === 'show' && selectedWorker"
      :worker="selectedWorker"
      @close="closePanel"
    />

    <workers-table
      :workers="workers"
      :statuses="workerStatuses"
      :initial-search="page.props.filters?.search ?? ''"
      :initial-status-id="page.props.filters?.status_id ?? ''"
      @view="openShow"
      @edit="openEdit"
    />
  </div>
</template>
