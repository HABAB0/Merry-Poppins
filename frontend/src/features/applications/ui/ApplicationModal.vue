<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import {
  AppBadge,
  AppButton,
  AppIcon,
  AppModal,
  useModal,
  type Application,
  type ApplicationStatus,
} from '@/shared'
import { AdminCard } from '@/widgets/admin-shell'
import {
  commentText,
  formatDate,
  statusLabel,
  statusVariant,
} from '../model/format'
import type { ApplicationModalMode } from '../model/types'
import ApplicationForm from './ApplicationForm.vue'

interface Props {
  statuses: ApplicationStatus[]
  application?: Application | null
  mode?: ApplicationModalMode
}

const props = withDefaults(defineProps<Props>(), {
  application: null,
  mode: 'create',
})

const emit = defineEmits<{
  close: []
  delete: []
}>()

const { closeModal } = useModal()

const activeMode = ref<ApplicationModalMode>(props.mode)

watch(
  () => props.mode,
  (mode) => {
    activeMode.value = mode
  },
)

const title = computed(() => {
  if (activeMode.value === 'create') return 'Новая заявка'
  if (activeMode.value === 'edit') return 'Редактирование заявки'

  return 'Заявка'
})

const description = computed(() => {
  if (activeMode.value === 'view' && props.application) {
    return `Создана ${formatDate(props.application.created_at)}`
  }

  return 'Заполните данные и сохраните изменения'
})

const close = (): void => {
  closeModal()
  emit('close')
}

const cancelForm = (): void => {
  if (activeMode.value === 'edit' && props.application) {
    activeMode.value = 'view'
    return
  }

  close()
}
</script>

<template>
  <app-modal name="application">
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
        v-if="activeMode === 'view' && application"
        class="grid gap-5"
      >
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <p class="text-xs text-muted-foreground">
              Родитель
            </p>
            <p class="font-semibold text-foreground">
              {{ application.name }}
            </p>
          </div>
          <div>
            <p class="text-xs text-muted-foreground">
              Телефон
            </p>
            <p class="font-semibold text-foreground">
              {{ application.phone }}
            </p>
          </div>
          <div>
            <p class="text-xs text-muted-foreground">
              Статус
            </p>
            <app-badge :variant="statusVariant(application.status)">
              {{ statusLabel(application.status) }}
            </app-badge>
          </div>
          <div>
            <p class="text-xs text-muted-foreground">
              Дата
            </p>
            <p class="font-semibold text-foreground">
              {{ formatDate(application.created_at) }}
            </p>
          </div>
        </div>

        <div>
          <p class="text-xs text-muted-foreground">
            Комментарий
          </p>
          <p class="whitespace-pre-line text-sm leading-relaxed text-foreground">
            {{ commentText(application.comment) }}
          </p>
        </div>
      </div>

      <application-form
        v-else
        :key="application?.id ?? 'create'"
        :statuses="statuses"
        :application="application"
        @saved="close"
        @cancel="cancelForm"
      />
    </admin-card>
  </app-modal>
</template>
