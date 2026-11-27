<script setup lang="ts">
import { computed, onBeforeUnmount, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { useForm } from 'vee-validate'
import {
  AppButton,
  AppInput,
  inputVariants,
  type Category,
  type News,
} from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { newsSchema, type NewsFormValues } from '../lib/validation'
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

const processing = ref(false)

const { defineField, handleSubmit, errors, setErrors, setFieldValue } = useForm({
  validationSchema: newsSchema,
  initialValues: {
    name: props.news?.name ?? '',
    description: props.news?.description ?? '',
    images: props.news?.images ?? '',
    category_ids: props.news?.categories?.map((category) => category.id) ?? [],
    image_file: null,
  },
})

const [name, nameAttrs] = defineField('name')
const [description, descriptionAttrs] = defineField('description')
const [images, imagesAttrs] = defineField('images')
const [category_ids] = defineField('category_ids')
const [image_file] = defineField('image_file')

const selectedCategoryIds = computed({
  get: () => category_ids.value ?? [],
  set: (value: number[]) => {
    category_ids.value = value
  },
})

const objectUrl = ref<string | null>(null)
const previewUrl = ref<string | null>(null)

const imageSrc = computed(() =>
  image_file.value ? previewUrl.value : images.value || previewUrl.value,
)

const onImageChange = (event: Event): void => {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0] ?? null

  setFieldValue('image_file', file)

  if (objectUrl.value) {
    URL.revokeObjectURL(objectUrl.value)
  }

  objectUrl.value = file ? URL.createObjectURL(file) : null
  previewUrl.value = objectUrl.value
}

const clearImage = (): void => {
  setFieldValue('images', '')
  setFieldValue('image_file', null)
  previewUrl.value = null

  if (objectUrl.value) {
    URL.revokeObjectURL(objectUrl.value)
    objectUrl.value = null
  }
}

const buildPayload = (values: NewsFormValues): FormData => {
  const payload = new FormData()

  payload.append('name', values.name)
  payload.append('description', values.description)
  payload.append('images', values.images)

  values.category_ids.forEach((id) => {
    payload.append('category_ids[]', String(id))
  })

  if (values.image_file) {
    payload.append('image_file', values.image_file)
  }

  if (props.news) {
    payload.append('_method', 'PUT')
  }

  return payload
}

const submit = handleSubmit((values) => {
  processing.value = true

  const url = props.news ? `${AdminRoutes.news}/${props.news.id}` : AdminRoutes.news

  router.post(url, buildPayload(values), {
    preserveScroll: true,
    onSuccess: () => emit('saved'),
    onError: (serverErrors: Record<string, string>) => setErrors(serverErrors),
    onFinish: () => {
      processing.value = false
    },
  })
})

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
        v-model="name"
        v-bind="nameAttrs"
        size="sm"
        :error="errors.name"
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
        v-model="description"
        v-bind="descriptionAttrs"
        :class="[
          inputVariants({ size: 'sm', error: !!errors.description }),
          'h-auto min-h-28 py-2',
        ]"
        placeholder="Описание новости"
      />
      <p
        v-if="errors.description"
        class="mt-1 text-xs text-destructive"
      >
        {{ errors.description }}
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
        v-model="selectedCategoryIds"
        :categories="categories"
        :error="errors.category_ids"
      />
      <p
        v-if="errors.category_ids"
        class="mt-1 text-xs text-destructive"
      >
        {{ errors.category_ids }}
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
          :alt="name"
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
          inputVariants({ size: 'sm', error: !!errors.image_file }),
          'h-auto py-2 file:mr-3 file:rounded-lg file:border-0 file:bg-primary/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary',
        ]"
        @change="onImageChange"
      >
      <p
        v-if="errors.image_file"
        class="mt-1 text-xs text-destructive"
      >
        {{ errors.image_file }}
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
          v-model="images"
          v-bind="imagesAttrs"
          size="sm"
          class="max-w-md"
          :error="errors.images"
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
        v-if="errors.images"
        class="mt-1 text-xs text-destructive"
      >
        {{ errors.images }}
      </p>
    </div>

    <div class="flex flex-wrap gap-2 sm:col-span-2">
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
