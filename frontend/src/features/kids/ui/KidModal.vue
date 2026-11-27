<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import {
  AppBadge,
  AppButton,
  AppIcon,
  AppModal,
  useModal,
  type Group,
  type Kid,
  type PricingPlan,
  type User,
} from '@/shared'
import { AdminCard } from '@/widgets/admin-shell'
import {
  ageLabel,
  formatDate,
  fullName,
  groupName,
  parentNames,
  planName,
} from '../model/format'
import type { KidModalMode } from '../model/types'
import KidForm from './KidForm.vue'

interface Props {
  groups: Group[]
  pricingPlans: PricingPlan[]
  parents: User[]
  kid?: Kid | null
  mode?: KidModalMode
}

const props = withDefaults(defineProps<Props>(), {
  kid: null,
  mode: 'create',
})

const emit = defineEmits<{
  close: []
  delete: []
}>()

const { closeModal } = useModal()

const activeMode = ref<KidModalMode>(props.mode)

watch(
  [() => props.mode, () => props.kid?.id],
  ([mode]) => {
    activeMode.value = mode
  },
)

const title = computed(() => {
  if (activeMode.value === 'create') return 'Новый ребёнок'
  if (activeMode.value === 'edit') return 'Редактирование ребёнка'

  return 'Ребёнок'
})

const description = computed(() => {
  if (activeMode.value === 'view' && props.kid) {
    return `Дата рождения: ${formatDate(props.kid.birth_date)}`
  }

  return 'Заполните данные и сохраните изменения'
})

const close = (): void => {
  closeModal()
  emit('close')
}

const cancelForm = (): void => {
  if (activeMode.value === 'edit' && props.kid) {
    activeMode.value = 'view'
    return
  }

  close()
}
</script>

<template>
  <app-modal name="kid">
    <admin-card
      :title="title"
      :description="description"
      class="max-h-[88vh] w-[min(92vw,720px)] overflow-y-auto"
    >
      <template #actions>
        <template v-if="activeMode === 'view'">
          <app-button
            variant="outline"
            size="sm"
            @click="activeMode = 'edit'"
          >
            <app-icon
              name="pencil"
              :size="16"
            />
            Редактировать
          </app-button>
          <app-button
            variant="destructive"
            size="sm"
            @click="emit('delete')"
          >
            <app-icon
              name="trash-2"
              :size="16"
            />
            Удалить
          </app-button>
        </template>
        <app-button
          v-else-if="activeMode === 'edit'"
          variant="ghost"
          size="sm"
          @click="activeMode = 'view'"
        >
          <app-icon
            name="eye"
            :size="16"
          />
          Просмотр
        </app-button>
        <app-button
          variant="ghost"
          size="sm"
          @click="close"
        >
          <app-icon
            name="x"
            :size="16"
          />
          Закрыть
        </app-button>
      </template>

      <div
        v-if="activeMode === 'view' && kid"
        class="grid gap-5"
      >
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <p class="text-xs text-muted-foreground">
              Ребёнок
            </p>
            <p class="font-semibold text-foreground">
              {{ fullName(kid) }}
            </p>
          </div>
          <div>
            <p class="text-xs text-muted-foreground">
              Возраст
            </p>
            <p class="font-semibold text-foreground">
              {{ ageLabel(kid.birth_date) }}
            </p>
          </div>
          <div>
            <p class="text-xs text-muted-foreground">
              Дата рождения
            </p>
            <p class="font-semibold text-foreground">
              {{ formatDate(kid.birth_date) }}
            </p>
          </div>
          <div>
            <p class="text-xs text-muted-foreground">
              Группа
            </p>
            <app-badge :variant="kid.group ? 'secondary' : 'neutral'">
              {{ groupName(kid) }}
            </app-badge>
          </div>
          <div>
            <p class="text-xs text-muted-foreground">
              Тариф
            </p>
            <p class="font-semibold text-foreground">
              {{ planName(kid) }}
            </p>
          </div>
          <div>
            <p class="text-xs text-muted-foreground">
              Родители
            </p>
            <p class="font-semibold text-foreground">
              {{ parentNames(kid) }}
            </p>
          </div>
        </div>
      </div>

      <kid-form
        v-else
        :key="kid?.id ?? 'create'"
        :groups="groups"
        :pricing-plans="pricingPlans"
        :parents="parents"
        :kid="kid"
        @saved="close"
        @cancel="cancelForm"
      />
    </admin-card>
  </app-modal>
</template>
