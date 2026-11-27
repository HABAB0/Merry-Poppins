<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import {
  AppBadge,
  AppButton,
  AppIcon,
  AppModal,
  useModal,
  type Group,
} from '@/shared'
import { AdminCard } from '@/widgets/admin-shell'
import { formatDate, groupKidsCount, kidsNames } from '../model/format'
import type { GroupModalMode } from '../model/types'
import GroupForm from './GroupForm.vue'

interface Props {
  group?: Group | null
  mode?: GroupModalMode
}

const props = withDefaults(defineProps<Props>(), {
  group: null,
  mode: 'create',
})

const emit = defineEmits<{
  close: []
  delete: []
}>()

const { closeModal } = useModal()

const activeMode = ref<GroupModalMode>(props.mode)

watch(
  [() => props.mode, () => props.group?.id],
  ([mode]) => {
    activeMode.value = mode
  },
)

const title = computed(() => {
  if (activeMode.value === 'create') return 'Новая группа'
  if (activeMode.value === 'edit') return 'Редактирование группы'

  return 'Группа'
})

const description = computed(() => {
  if (activeMode.value === 'view' && props.group) {
    return `Детей в группе: ${groupKidsCount(props.group)}`
  }

  return 'Заполните данные и сохраните изменения'
})

const close = (): void => {
  closeModal()
  emit('close')
}

const cancelForm = (): void => {
  if (activeMode.value === 'edit' && props.group) {
    activeMode.value = 'view'
    return
  }

  close()
}
</script>

<template>
  <app-modal name="group">
    <admin-card
      :title="title"
      :description="description"
      class="max-h-[88vh] w-[min(92vw,640px)] overflow-y-auto"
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
        v-if="activeMode === 'view' && group"
        class="grid gap-5"
      >
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <p class="text-xs text-muted-foreground">
              Название
            </p>
            <p class="font-semibold text-foreground">
              {{ group.name }}
            </p>
          </div>
          <div>
            <p class="text-xs text-muted-foreground">
              Детей
            </p>
            <app-badge variant="secondary">
              {{ groupKidsCount(group) }}
            </app-badge>
          </div>
          <div>
            <p class="text-xs text-muted-foreground">
              Создана
            </p>
            <p class="font-semibold text-foreground">
              {{ formatDate(group.created_at) }}
            </p>
          </div>
          <div class="sm:col-span-2">
            <p class="text-xs text-muted-foreground">
              Дети
            </p>
            <p class="font-semibold text-foreground">
              {{ kidsNames(group) }}
            </p>
          </div>
        </div>
      </div>

      <group-form
        v-else
        :key="group?.id ?? 'create'"
        :group="group"
        @saved="close"
        @cancel="cancelForm"
      />
    </admin-card>
  </app-modal>
</template>
