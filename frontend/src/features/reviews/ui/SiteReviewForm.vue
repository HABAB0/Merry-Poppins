<script setup lang="ts">
import { computed, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { useForm } from 'vee-validate'
import { AppButton, AppIcon, inputVariants, type User } from '@/shared'
import { Routes } from '@/shared/lib'
import { siteReviewSchema } from '../lib/validation'
import { authorName } from '../model/format'

const props = defineProps<{ user: User }>()

const emit = defineEmits<{ saved: [] }>()

const processing = ref(false)
const submitted = ref(false)
const hoverRating = ref(0)
const author = computed(() => authorName(props.user))

const { defineField, handleSubmit, errors, setErrors, resetForm } = useForm({
  validationSchema: siteReviewSchema,
  initialValues: {
    text: '',
    rating: 0,
  },
})

const [rating] = defineField('rating')
const [text, textAttrs] = defineField('text')
const displayedRating = computed(() => hoverRating.value || Number(rating.value ?? 0))

const starClass = (value: number): string =>
  value > displayedRating.value ? 'text-muted-foreground/30' : 'fill-accent text-accent'

const starStrokeClass = (value: number, hasError: boolean): string => {
  if (hasError) return 'stroke-destructive stroke-2'
  if (hoverRating.value > 0 && value <= hoverRating.value) return 'stroke-primary stroke-2'

  return ''
}

const submit = handleSubmit((values) => {
  processing.value = true
  submitted.value = false

  router.post(Routes.reviews, values, {
    preserveScroll: true,
    onSuccess: () => {
      resetForm()
      submitted.value = true
      emit('saved')
    },
    onError: (serverErrors: Record<string, string>) => setErrors(serverErrors),
    onFinish: () => {
      processing.value = false
    },
  })
})

const setRating = (value: number): void => {
  rating.value = value
  submitted.value = false
}
</script>

<template>
  <form
    class="flex flex-col gap-5"
    @submit.prevent="submit"
  >
    <div class="rounded-xl bg-muted px-4 py-3 text-sm text-muted-foreground">
      Отзыв будет опубликован как
      <span class="font-semibold text-foreground">{{ author }}</span>
    </div>

    <div class="flex flex-col gap-3">
      <label class="text-sm font-semibold text-foreground">Оценка</label>
      <div
        class="flex items-center gap-3"
        @mouseleave="hoverRating = 0"
      >
        <button
          v-for="value in 5"
          :key="value"
          type="button"
          class="cursor-pointer transition-transform duration-100 hover:scale-110"
          :aria-label="`${value} из 5`"
          :aria-invalid="!!errors.rating"
          @mouseenter="hoverRating = value"
          @focus="hoverRating = value"
          @blur="hoverRating = 0"
          @click="setRating(value)"
        >
          <app-icon
            name="star"
            :class="[
              'h-8 w-8 overflow-visible transition-colors duration-150',
              starClass(value),
              starStrokeClass(value, !!errors.rating),
            ]"
          />
        </button>
      </div>
      <p
        v-if="errors.rating"
        class="text-xs text-destructive"
      >
        {{ errors.rating }}
      </p>
      <p
        v-else
        class="text-xs text-muted-foreground"
      >
        Нажмите на звезду, чтобы поставить оценку
      </p>
    </div>

    <div class="flex flex-col gap-2">
      <label
        class="text-sm font-semibold text-foreground"
        for="site-review-text"
      >
        Ваше сообщение
      </label>
      <textarea
        id="site-review-text"
        v-model="text"
        v-bind="textAttrs"
        :class="[
          inputVariants({ size: 'sm', error: !!errors.text }),
          'min-h-32 py-3.5 text-sm resize-none',
        ]"
        placeholder="Расскажите о своём опыте — что понравилось, что можно улучшить..."
        @input="submitted = false"
      />
      <div class="flex items-start justify-between gap-3">
        <p
          v-if="errors.text"
          class="text-xs text-destructive"
        >
          {{ errors.text }}
        </p>
        <span
          v-else
          class="text-xs text-muted-foreground"
        />
        <span class="text-xs text-muted-foreground">
          {{ (text ?? '').length }}/2000
        </span>
      </div>
    </div>

    <p
      v-if="submitted"
      class="rounded-xl bg-success/10 px-4 py-3 text-sm text-success"
    >
      Спасибо! Ваш отзыв опубликован.
    </p>

    <app-button
      type="submit"
      variant="primary"
      size="md-block"
      :disabled="processing"
    >
      Отправить отзыв
    </app-button>
  </form>
</template>
