<script setup lang="ts">
import { ref, watch } from 'vue'
import {
  AppButton,
  AppIcon,
  AppModal,
  useModal,
  type Category,
  type News,
} from '@/shared'
import { AdminCard } from '@/widgets/admin-shell'
import { categoryLabel, formatDate, newsDescription } from '../model/format'
import NewsForm from './NewsForm.vue'

type NewsModalMode = 'view' | 'edit'

interface Props {
  news: News
  categories: Category[]
  mode?: NewsModalMode
}

const props = withDefaults(defineProps<Props>(), {
  mode: 'view',
})

const emit = defineEmits<{ close: [] }>()

const { closeModal } = useModal()

const activeMode = ref<NewsModalMode>(props.mode)

watch(
  () => props.mode,
  (mode) => {
    activeMode.value = mode
  },
)

const close = (): void => {
  closeModal()
  emit('close')
}
</script>

<template>
  <app-modal name="show-news">
    <admin-card
      :title="activeMode === 'edit' ? `Редактирование: ${news.name}` : news.name"
      :description="activeMode === 'view' ? `Опубликовано ${formatDate(news.created_at)}` : 'Измените данные новости и сохраните изменения'"
      :padded="false"
      class="flex h-[94vh] w-[min(96vw,1440px)] flex-col overflow-hidden"
    >
      <template #actions>
        <app-button
          v-if="activeMode === 'view'"
          variant="outline"
          size="sm"
          @click="activeMode = 'edit'"
        >
          <app-icon
            name="pencil"
            :size="16"
          />
          Редактировать
        </app-button>
        <app-button
          v-else
          variant="ghost"
          size="sm"
          @click="activeMode = 'view'"
        >
          <app-icon
            name="eye"
            :size="16"
          />
          Просмотр
        </app-button>
        <app-button
          variant="ghost"
          size="sm"
          @click="close"
        >
          <app-icon
            name="x"
            :size="16"
          />
          Закрыть
        </app-button>
      </template>

      <div class="max-h-[calc(94vh-88px)] overflow-y-auto p-5 sm:p-6">
        <div
          v-if="activeMode === 'view'"
          class="grid gap-5"
        >
          <img
            v-if="news.images"
            :src="news.images"
            :alt="news.name"
            class="mx-auto max-h-[62vh] w-full rounded-2xl object-contain"
          >
          <div
            v-else
            class="flex min-h-64 w-full items-center justify-center rounded-2xl bg-muted text-sm text-muted-foreground"
          >
            Изображение не добавлено
          </div>

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <p class="text-xs text-muted-foreground">
                Категории
              </p>
              <p class="font-semibold text-foreground">
                {{ categoryLabel(news) }}
              </p>
            </div>
            <div>
              <p class="text-xs text-muted-foreground">
                Дата публикации
              </p>
              <p class="font-semibold text-foreground">
                {{ formatDate(news.created_at) }}
              </p>
            </div>
          </div>

          <div>
            <p class="text-xs text-muted-foreground">
              Описание
            </p>
            <p class="whitespace-pre-line text-sm text-foreground">
              {{ newsDescription(news) }}
            </p>
          </div>
        </div>

        <news-form
          v-else
          :news="news"
          :categories="categories"
          @saved="close"
          @cancel="activeMode = 'view'"
        />
      </div>
    </admin-card>
  </app-modal>
</template>
