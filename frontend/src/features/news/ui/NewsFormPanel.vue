<script setup lang="ts">
import type { Category } from '@/shared'
import NewsForm from './NewsForm.vue'
import NewsPanel from './NewsPanel.vue'

interface Props {
  categories: Category[]
}

defineProps<Props>()

const emit = defineEmits<{ close: [] }>()
</script>

<template>
  <news-panel
    title="Новая новость"
    description="Заполните данные и сохраните изменения"
    @close="emit('close')"
  >
    <news-form
      :categories="categories"
      @saved="emit('close')"
      @cancel="emit('close')"
    />
  </news-panel>
</template>
