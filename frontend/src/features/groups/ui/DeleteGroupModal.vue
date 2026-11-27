<script setup lang="ts">
import {
  AppButton,
  AppModal,
  useModal,
  type Group,
} from '@/shared'
import { AdminCard } from '@/widgets/admin-shell'
import { groupKidsCount } from '../model/format'

defineProps<{ group: Group }>()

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
  <app-modal name="delete-group">
    <admin-card
      title="Удаление группы"
      class="w-[min(92vw,420px)]"
    >
      <p class="text-sm text-foreground">
        Удалить группу «{{ group.name }}»?
      </p>
      <p
        v-if="groupKidsCount(group) > 0"
        class="mt-2 text-xs text-muted-foreground"
      >
        {{ groupKidsCount(group) }} детей останутся без группы.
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
