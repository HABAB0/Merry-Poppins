<script setup lang="ts">
import { computed, nextTick, ref } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import { AppButton, AppIcon, useModal, type Group } from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { AdminPageHeader } from '@/widgets/admin-shell'
import {
  DeleteGroupModal,
  GroupModal,
  GroupsStats,
  GroupsTable,
  type GroupModalMode,
} from '@/features/groups'

interface GroupsPageProps extends App.PageProps {
  [key: string]: unknown
  groups: Group[]
  filters?: { search: string }
}

const page = usePage<GroupsPageProps>()

const groups = computed(() => page.props.groups)

const modalMode = ref<GroupModalMode | null>(null)
const selected = ref<Group | null>(null)
const groupToDelete = ref<Group | null>(null)
const pageError = ref('')

const { closeModal, openModal } = useModal()

const closeGroup = (): void => {
  modalMode.value = null
  selected.value = null
}

const openCreate = (): void => {
  pageError.value = ''
  selected.value = null
  modalMode.value = 'create'
  openModal('group')
}

const openEdit = (group: Group): void => {
  pageError.value = ''
  selected.value = group
  modalMode.value = 'edit'
  openModal('group')
}

const openShow = (group: Group): void => {
  pageError.value = ''
  selected.value = group
  modalMode.value = 'view'
  openModal('group')
}

const requestDelete = (group: Group): void => {
  closeModal()
  modalMode.value = null
  selected.value = null
  pageError.value = ''
  groupToDelete.value = group
  nextTick(() => openModal('delete-group'))
}

const deleteSelected = (): void => {
  if (selected.value) requestDelete(selected.value)
}

const cancelDelete = (): void => {
  groupToDelete.value = null
}

const confirmDelete = (): void => {
  const group = groupToDelete.value
  if (!group) return

  pageError.value = ''

  router.delete(`${AdminRoutes.groups}/${group.id}`, {
    preserveScroll: true,
    onSuccess: () => {
      groupToDelete.value = null
    },
    onError: () => {
      pageError.value = 'Не удалось удалить группу.'
      groupToDelete.value = null
    },
  })
}
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Группы"
      description="Группы детского сада и распределение воспитанников"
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
          Добавить группу
        </app-button>
      </template>
    </admin-page-header>

    <p
      v-if="pageError"
      class="rounded-xl border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive"
    >
      {{ pageError }}
    </p>

    <groups-stats :groups="groups" />

    <group-modal
      v-if="modalMode && (modalMode === 'create' || selected)"
      :group="modalMode === 'create' ? null : selected"
      :mode="modalMode"
      @close="closeGroup"
      @delete="deleteSelected"
    />

    <groups-table
      :groups="groups"
      :initial-search="page.props.filters?.search ?? ''"
      @view="openShow"
      @edit="openEdit"
      @delete="requestDelete"
    />

    <delete-group-modal
      v-if="groupToDelete"
      :group="groupToDelete"
      @confirm="confirmDelete"
      @cancel="cancelDelete"
    />
  </div>
</template>
