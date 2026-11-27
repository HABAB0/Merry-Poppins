<script setup lang="ts">
import type { ReviewAuthor } from '../model/types'
import ReviewForm from './ReviewForm.vue'
import ReviewPanel from './ReviewPanel.vue'

interface Props {
  users: ReviewAuthor[]
}

defineProps<Props>()

const emit = defineEmits<{ close: [] }>()
</script>

<template>
  <review-panel
    title="Новый отзыв"
    description="Выберите автора, оценку и напишите отзыв"
    @close="emit('close')"
  >
    <review-form
      :users="users"
      @saved="emit('close')"
      @cancel="emit('close')"
    />
  </review-panel>
</template>
