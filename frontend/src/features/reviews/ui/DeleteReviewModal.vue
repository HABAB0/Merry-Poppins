<script setup lang="ts">
import { AppButton, AppModal, useModal, type Commentary } from '@/shared'
import { AdminCard } from '@/widgets/admin-shell'
import { authorName } from '../model/format'

defineProps<{ commentary: Commentary }>()

const emit = defineEmits<{
  confirm: []
  cancel: []
}>()

const { closeModal } = useModal()

const confirmDelete = (): void => {
  closeModal()
  emit('confirm')
}

const cancelDelete = (): void => {
  closeModal()
  emit('cancel')
}
</script>

<template>
  <app-modal name="delete-review">
    <admin-card
      title="Удаление отзыва"
      class="w-[min(92vw,420px)]"
    >
      <p class="text-sm text-foreground">
        Удалить отзыв от {{ authorName(commentary.user) }}?
      </p>

      <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:justify-end">
        <app-button
          variant="outline"
          size="sm"
          @click="cancelDelete"
        >
          Отмена
        </app-button>
        <app-button
          variant="destructive"
          size="sm"
          @click="confirmDelete"
        >
          Удалить
        </app-button>
      </div>
    </admin-card>
  </app-modal>
</template>
