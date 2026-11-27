<script setup lang="ts">
import {
  AppButton,
  AppIcon,
  AppModal,
  useModal,
  type Commentary,
} from '@/shared'
import { AdminCard } from '@/widgets/admin-shell'
import { authorName, formatDate, reviewText } from '../model/format'

defineProps<{ commentary: Commentary }>()

const emit = defineEmits<{
  close: []
  delete: []
}>()

const { closeModal } = useModal()

const close = (): void => {
  closeModal()
  emit('close')
}

const requestDelete = (): void => {
  emit('delete')
}
</script>

<template>
  <app-modal name="show-review">
    <admin-card
      title="Отзыв родителя"
      :description="`Опубликован ${formatDate(commentary.created_at)}`"
      class="w-[min(92vw,720px)]"
    >
      <template #actions>
        <app-button
          variant="destructive"
          size="sm"
          @click="requestDelete"
        >
          <app-icon
            name="trash-2"
            :size="16"
          />
          Удалить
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

      <div class="grid gap-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
          <div>
            <p class="text-xs text-muted-foreground">
              Автор
            </p>
            <p class="font-semibold text-foreground">
              {{ authorName(commentary.user) }}
            </p>
          </div>
          <div>
            <p class="text-xs text-muted-foreground">
              Оценка
            </p>
            <div class="flex items-center gap-1">
              <app-icon
                v-for="star in 5"
                :key="star"
                name="star"
                :size="16"
                :class="star <= commentary.rating ? 'fill-accent text-accent' : 'text-muted-foreground/30'"
              />
            </div>
          </div>
        </div>

        <p class="whitespace-pre-line text-sm leading-relaxed text-foreground">
          {{ reviewText(commentary) }}
        </p>
      </div>
    </admin-card>
  </app-modal>
</template>
