<script setup lang="ts">
import { computed, nextTick, ref } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import {
  AppButton,
  AppIcon,
  useModal,
  type Application,
  type ApplicationStatus,
} from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { AdminPageHeader } from '@/widgets/admin-shell'
import {
  ApplicationModal,
  ApplicationsStats,
  ApplicationsTable,
  DeleteApplicationModal,
  type ApplicationModalMode,
} from '@/features/applications'

interface ApplicationsPageProps extends App.PageProps {
  [key: string]: unknown
  applications: Application[]
  statuses: ApplicationStatus[]
  filters?: { search: string; status: string }
}

const page = usePage<ApplicationsPageProps>()

const applications = computed(() => page.props.applications)
const statuses = computed(() => page.props.statuses)

const modalMode = ref<ApplicationModalMode | null>(null)
const selected = ref<Application | null>(null)
const applicationToDelete = ref<Application | null>(null)
const pageError = ref('')

const { closeModal, openModal } = useModal()

const closeApplication = (): void => {
  modalMode.value = null
  selected.value = null
}

const openCreate = (): void => {
  pageError.value = ''
  selected.value = null
  modalMode.value = 'create'
  openModal('application')
}

const openEdit = (application: Application): void => {
  pageError.value = ''
  selected.value = application
  modalMode.value = 'edit'
  openModal('application')
}

const openShow = (application: Application): void => {
  pageError.value = ''
  selected.value = application
  modalMode.value = 'view'
  openModal('application')
}

const deleteSelected = (): void => {
  if (selected.value) requestDelete(selected.value)
}

const requestDelete = (application: Application): void => {
  closeModal()
  modalMode.value = null
  selected.value = null
  pageError.value = ''
  applicationToDelete.value = application
  nextTick(() => openModal('delete-application'))
}

const cancelDelete = (): void => {
  applicationToDelete.value = null
}

const confirmDelete = (): void => {
  const application = applicationToDelete.value
  if (!application) return

  pageError.value = ''

  router.delete(`${AdminRoutes.applications}/${application.id}`, {
    preserveScroll: true,
    onSuccess: () => {
      applicationToDelete.value = null
    },
    onError: () => {
      pageError.value = 'Не удалось удалить заявку.'
      applicationToDelete.value = null
    },
  })
}
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Заявки"
      description="Заявки на пробные занятия и экскурсии"
    >
      <template #actions>
        <app-button
          size="sm"
          @click="openCreate"
        >
          <app-icon
            name="plus"
            :size="16"
          />
          Новая заявка
        </app-button>
      </template>
    </admin-page-header>

    <p
      v-if="pageError"
      class="rounded-xl border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive"
    >
      {{ pageError }}
    </p>

    <applications-stats :applications="applications" />

    <application-modal
      v-if="modalMode && (modalMode === 'create' || selected)"
      :statuses="statuses"
      :application="modalMode === 'create' ? null : selected"
      :mode="modalMode"
      @close="closeApplication"
      @delete="deleteSelected"
    />

    <applications-table
      :applications="applications"
      :statuses="statuses"
      :initial-search="page.props.filters?.search ?? ''"
      :initial-status="page.props.filters?.status ?? ''"
      @view="openShow"
      @edit="openEdit"
      @delete="requestDelete"
    />

    <delete-application-modal
      v-if="applicationToDelete"
      :application="applicationToDelete"
      @confirm="confirmDelete"
      @cancel="cancelDelete"
    />
  </div>
</template>
