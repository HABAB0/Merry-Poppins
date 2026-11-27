<script setup lang="ts">
import { computed, nextTick, ref } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import {
  AppButton,
  AppIcon,
  useModal,
  type Group,
  type Kid,
  type PricingPlan,
  type User,
} from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { AdminPageHeader } from '@/widgets/admin-shell'
import {
  DeleteKidModal,
  KidModal,
  KidsStats,
  KidsTable,
  type KidModalMode,
} from '@/features/kids'

interface KidsPageProps extends App.PageProps {
  [key: string]: unknown
  kids: Kid[]
  groups: Group[]
  pricingPlans: PricingPlan[]
  parents: User[]
  filters?: { search: string; group_id: string }
}

const page = usePage<KidsPageProps>()

const kids = computed(() => page.props.kids)
const groups = computed(() => page.props.groups)
const pricingPlans = computed(() => page.props.pricingPlans)
const parents = computed(() => page.props.parents)

const modalMode = ref<KidModalMode | null>(null)
const selected = ref<Kid | null>(null)
const kidToDelete = ref<Kid | null>(null)
const pageError = ref('')

const { closeModal, openModal } = useModal()

const closeKid = (): void => {
  modalMode.value = null
  selected.value = null
}

const openCreate = (): void => {
  pageError.value = ''
  selected.value = null
  modalMode.value = 'create'
  openModal('kid')
}

const openEdit = (kid: Kid): void => {
  pageError.value = ''
  selected.value = kid
  modalMode.value = 'edit'
  openModal('kid')
}

const openShow = (kid: Kid): void => {
  pageError.value = ''
  selected.value = kid
  modalMode.value = 'view'
  openModal('kid')
}

const requestDelete = (kid: Kid): void => {
  closeModal()
  modalMode.value = null
  selected.value = null
  pageError.value = ''
  kidToDelete.value = kid
  nextTick(() => openModal('delete-kid'))
}

const deleteSelected = (): void => {
  if (selected.value) requestDelete(selected.value)
}

const cancelDelete = (): void => {
  kidToDelete.value = null
}

const confirmDelete = (): void => {
  const kid = kidToDelete.value
  if (!kid) return

  pageError.value = ''

  router.delete(`${AdminRoutes.kids}/${kid.id}`, {
    preserveScroll: true,
    onSuccess: () => {
      kidToDelete.value = null
    },
    onError: () => {
      pageError.value = 'Не удалось удалить ребёнка.'
      kidToDelete.value = null
    },
  })
}
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Дети"
      description="Карточки воспитанников и распределение по группам"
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
          Добавить ребёнка
        </app-button>
      </template>
    </admin-page-header>

    <p
      v-if="pageError"
      class="rounded-xl border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive"
    >
      {{ pageError }}
    </p>

    <kids-stats :kids="kids" />

    <kid-modal
      v-if="modalMode && (modalMode === 'create' || selected)"
      :groups="groups"
      :pricing-plans="pricingPlans"
      :parents="parents"
      :kid="modalMode === 'create' ? null : selected"
      :mode="modalMode"
      @close="closeKid"
      @delete="deleteSelected"
    />

    <kids-table
      :kids="kids"
      :groups="groups"
      :initial-search="page.props.filters?.search ?? ''"
      :initial-group-id="page.props.filters?.group_id ?? ''"
      @view="openShow"
      @edit="openEdit"
      @delete="requestDelete"
    />

    <delete-kid-modal
      v-if="kidToDelete"
      :kid="kidToDelete"
      @confirm="confirmDelete"
      @cancel="cancelDelete"
    />
  </div>
</template>
