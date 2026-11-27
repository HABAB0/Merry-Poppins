<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { useForm } from 'vee-validate'
import { AppButton, inputVariants, type Commentary } from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { reviewSchema } from '../lib/validation'
import type { ReviewAuthor } from '../model/types'

interface Props {
  users: ReviewAuthor[]
  commentary?: Commentary | null
}

const props = defineProps<Props>()

const emit = defineEmits<{
  saved: []
  cancel: []
}>()

const processing = ref(false)

const { defineField, handleSubmit, errors, setErrors } = useForm({
  validationSchema: reviewSchema,
  initialValues: {
    user_id:
      props.commentary?.user_id
      ?? props.users.find((user) => user.login === 'parent')?.id
      ?? props.users[0]?.id
      ?? '',
    text: props.commentary?.text ?? '',
    rating: props.commentary?.rating ?? 5,
  },
})

const [user_id, userIdAttrs] = defineField('user_id')
const [rating, ratingAttrs] = defineField('rating')
const [text, textAttrs] = defineField('text')

const submit = handleSubmit((values) => {
  processing.value = true

  const options = {
    preserveScroll: true,
    onSuccess: () => emit('saved'),
    onError: (serverErrors: Record<string, string>) => setErrors(serverErrors),
    onFinish: () => {
      processing.value = false
    },
  }

  if (props.commentary) {
    router.put(`${AdminRoutes.reviews}/${props.commentary.id}`, values, options)
    return
  }

  router.post(AdminRoutes.reviews, values, options)
})
</script>

<template>
  <form
    class="grid gap-4"
    @submit.prevent="submit"
  >
    <div>
      <label
        class="mb-1 block text-xs font-semibold text-foreground"
        for="review-user"
      >
        Автор
      </label>
      <select
        id="review-user"
        v-model="user_id"
        v-bind="userIdAttrs"
        :class="inputVariants({ size: 'sm', error: !!errors.user_id })"
      >
        <option
          v-for="user in users"
          :key="user.id"
          :value="user.id"
        >
          {{ user.name }} {{ user.surname }}
        </option>
      </select>
      <p
        v-if="errors.user_id"
        class="mt-1 text-xs text-destructive"
      >
        {{ errors.user_id }}
      </p>
      <p
        v-if="!users.length"
        class="mt-1 text-xs text-muted-foreground"
      >
        Сначала добавьте пользователей
      </p>
    </div>

    <div>
      <label
        class="mb-1 block text-xs font-semibold text-foreground"
        for="review-rating"
      >
        Оценка
      </label>
      <select
        id="review-rating"
        v-model="rating"
        v-bind="ratingAttrs"
        :class="inputVariants({ size: 'sm', error: !!errors.rating })"
      >
        <option
          v-for="value in 5"
          :key="value"
          :value="value"
        >
          {{ value }} из 5
        </option>
      </select>
      <p
        v-if="errors.rating"
        class="mt-1 text-xs text-destructive"
      >
        {{ errors.rating }}
      </p>
    </div>

    <div>
      <label
        class="mb-1 block text-xs font-semibold text-foreground"
        for="review-text"
      >
        Текст отзыва
      </label>
      <textarea
        id="review-text"
        v-model="text"
        v-bind="textAttrs"
        :class="[
          inputVariants({ size: 'sm', error: !!errors.text }),
          'h-auto min-h-32 py-2',
        ]"
        placeholder="Текст отзыва"
      />
      <p
        v-if="errors.text"
        class="mt-1 text-xs text-destructive"
      >
        {{ errors.text }}
      </p>
    </div>

    <div class="flex flex-wrap gap-2">
      <app-button
        type="submit"
        size="sm"
        :disabled="processing"
      >
        Сохранить
      </app-button>
      <app-button
        type="button"
        variant="outline"
        size="sm"
        @click="emit('cancel')"
      >
        Отмена
      </app-button>
    </div>
  </form>
</template>
