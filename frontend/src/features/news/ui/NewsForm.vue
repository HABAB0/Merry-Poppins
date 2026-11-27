<script setup lang="ts">
import { computed, onBeforeUnmount, ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import {
  AppButton,
  AppInput,
  inputVariants,
  type Category,
  type News,
} from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import type { NewsForm as NewsFormData } from '../model/types'
import CategoryMultiSelect from './CategoryMultiSelect.vue'

interface Props {
  categories: Category[]
  news?: News | null
}

const props = defineProps<Props>()

const emit = defineEmits<{
  saved: []
  cancel: []
}>()

const form = useForm<NewsFormData>({
  name: props.news?.name ?? '',
  description: props.news?.description ?? '',
  images: props.news?.images ?? '',
  category_ids: props.news?.categories?.map((category) => category.id) ?? [],
  image_file: null,
})

const objectUrl = ref<string | null>(null)
const previewUrl = ref<string | null>(null)

const imageSrc = computed(() =>
  form.image_file ? previewUrl.value : form.images || previewUrl.value,
)

const onImageChange = (event: Event): void => {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0] ?? null

  form.image_file = file

  if (objectUrl.value) {
    URL.revokeObjectURL(objectUrl.value)
  }

  objectUrl.value = file ? URL.createObjectURL(file) : null
  previewUrl.value = objectUrl.value
}

const clearImage = (): void => {
  form.images = ''
  form.image_file = null
  previewUrl.value = null

  if (objectUrl.value) {
    URL.revokeObjectURL(objectUrl.value)
    objectUrl.value = null
  }
}

const submit = (): void => {
  const options = {
    preserveScroll: true,
    onSuccess: () => emit('saved'),
  }

  if (props.news) {
    const url = `${AdminRoutes.news}/${props.news.id}`

    if (form.image_file) {
      form
        .transform((data) => ({ ...data, _method: 'PUT' }))
        .post(url, options)
      return
    }

    form.transform((data) => data).put(url, options)
    return
  }

  form.post(AdminRoutes.news, options)
}

onBeforeUnmount(() => {
  if (objectUrl.value) {
    URL.revokeObjectURL(objectUrl.value)
  }
})
</script>

<template>
  <form
    class="grid gap-4 sm:grid-cols-2"
    @submit.prevent="submit"
  >
    <div class="sm:col-span-2">
      <label
        class="mb-1 block text-xs font-semibold text-foreground"
        for="news-name"
      >
        Заголовок
      </label>
      <app-input
        id="news-name"
        v-model="form.name"
        size="sm"
        :error="form.errors.name"
        placeholder="Заголовок новости"
      />
    </div>

    <div class="sm:col-span-2">
      <label
        class="mb-1 block text-xs font-semibold text-foreground"
        for="news-description"
      >
        Описание
      </label>
      <textarea
        id="news-description"
        v-model="form.description"
        :class="[
          inputVariants({ size: 'sm', error: !!form.errors.description }),
          'h-auto min-h-28 py-2',
        ]"
        placeholder="Описание новости"
      />
      <p
        v-if="form.errors.description"
        class="mt-1 text-xs text-destructive"
      >
        {{ form.errors.description }}
      </p>
    </div>

    <div class="sm:col-span-2">
      <label
        class="mb-1 block text-xs font-semibold text-foreground"
        for="news-categories"
      >
        Категории
      </label>
      <category-multi-select
        id="news-categories"
        v-model="form.category_ids"
        :categories="categories"
        :error="form.errors.category_ids"
      />
      <p
        v-if="form.errors.category_ids"
        class="mt-1 text-xs text-destructive"
      >
        {{ form.errors.category_ids }}
      </p>
    </div>

    <div class="sm:col-span-2">
      <span class="mb-1 block text-xs font-semibold text-foreground">
        Изображение
      </span>

      <div
        v-if="imageSrc"
        class="mb-3 overflow-hidden rounded-2xl border border-border"
      >
        <img
          :src="imageSrc"
          :alt="form.name"
          class="max-h-72 w-full object-contain"
        >
      </div>

      <label
        class="mb-1 block text-xs text-muted-foreground"
        for="news-image-file"
      >
        Загрузить с устройства
      </label>
      <input
        id="news-image-file"
        type="file"
        accept="image/*"
        :class="[
          inputVariants({ size: 'sm', error: !!form.errors.image_file }),
          'h-auto py-2 file:mr-3 file:rounded-lg file:border-0 file:bg-primary/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary',
        ]"
        @change="onImageChange"
      >
      <p
        v-if="form.errors.image_file"
        class="mt-1 text-xs text-destructive"
      >
        {{ form.errors.image_file }}
      </p>

      <div class="mt-3 flex flex-wrap items-center gap-3">
        <label
          class="flex items-center gap-2 text-xs text-muted-foreground"
          for="news-images"
        >
          Ссылка на изображение
        </label>
        <app-input
          id="news-images"
          v-model="form.images"
          size="sm"
          class="max-w-md"
          :error="form.errors.images"
          placeholder="/images/news/..."
        />
        <app-button
          v-if="imageSrc"
          type="button"
          variant="ghost"
          size="sm"
          @click="clearImage"
        >
          Удалить изображение
        </app-button>
      </div>
      <p
        v-if="form.errors.images"
        class="mt-1 text-xs text-destructive"
      >
        {{ form.errors.images }}
      </p>
    </div>

    <div class="flex flex-wrap gap-2 sm:col-span-2">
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
