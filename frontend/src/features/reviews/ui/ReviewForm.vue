<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { AppButton, inputVariants, type Commentary } from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import type { ReviewAuthor, ReviewForm as ReviewFormData } from '../model/types'

interface Props {
  users: ReviewAuthor[]
  commentary?: Commentary | null
}

const props = defineProps<Props>()

const emit = defineEmits<{
  saved: []
  cancel: []
}>()

const form = useForm<ReviewFormData>({
  user_id: props.commentary?.user_id
    ?? props.users.find((user) => user.login === 'parent')?.id
    ?? props.users[0]?.id
    ?? '',
  text: props.commentary?.text ?? '',
  rating: props.commentary?.rating ?? 5,
})

const submit = (): void => {
  const options = {
    preserveScroll: true,
    onSuccess: () => emit('saved'),
  }

  if (props.commentary) {
    form.put(`${AdminRoutes.reviews}/${props.commentary.id}`, options)
    return
  }

  form.post(AdminRoutes.reviews, options)
}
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
        v-model="form.user_id"
        :class="inputVariants({ size: 'sm', error: !!form.errors.user_id })"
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
        v-if="form.errors.user_id"
        class="mt-1 text-xs text-destructive"
      >
        {{ form.errors.user_id }}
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
        v-model.number="form.rating"
        :class="inputVariants({ size: 'sm', error: !!form.errors.rating })"
      >
        <option
          v-for="rating in 5"
          :key="rating"
          :value="rating"
        >
          {{ rating }} из 5
        </option>
      </select>
      <p
        v-if="form.errors.rating"
        class="mt-1 text-xs text-destructive"
      >
        {{ form.errors.rating }}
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
        v-model="form.text"
        :class="[
          inputVariants({ size: 'sm', error: !!form.errors.text }),
          'h-auto min-h-32 py-2',
        ]"
        placeholder="Текст отзыва"
      />
      <p
        v-if="form.errors.text"
        class="mt-1 text-xs text-destructive"
      >
        {{ form.errors.text }}
      </p>
    </div>

    <div class="flex flex-wrap gap-2">
      <app-button
        type="submit"
        size="sm"
        :disabled="form.processing"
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
