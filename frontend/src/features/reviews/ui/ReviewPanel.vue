<script setup lang="ts">
import { AppButton, AppIcon } from '@/shared'
import { AdminCard } from '@/widgets/admin-shell'

interface Props {
  title: string
  description: string
}

defineProps<Props>()

const emit = defineEmits<{ close: [] }>()
</script>

<template>
  <admin-card
    :title="title"
    :description="description"
  >
    <template #actions>
      <app-button
        variant="ghost"
        size="sm"
        @click="emit('close')"
      >
        <app-icon
          name="x"
          :size="16"
        />
        Закрыть
      </app-button>
    </template>

    <slot />
  </admin-card>
</template>
