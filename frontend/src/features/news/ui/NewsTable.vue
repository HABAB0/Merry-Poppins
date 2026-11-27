<script setup lang="ts">
import { ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import { useDebounceFn } from '@vueuse/core'
import {
  AppBadge,
  AppButton,
  AppIcon,
  AppInput,
  inputVariants,
  useModal,
  type Category,
  type News,
} from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { AdminCard } from '@/widgets/admin-shell'
import { categoryLabel, formatDate, newsDescription } from '../model/format'
import DeleteNewsModal from './DeleteNewsModal.vue'
import NewsModal from './NewsModal.vue'

interface Props {
  news: News[]
  categories: Category[]
  initialSearch?: string
  initialCategoryId?: string
}

const props = defineProps<Props>()

const search = ref(props.initialSearch ?? '')
const categoryId = ref(props.initialCategoryId ?? '')
const pageError = ref('')
const newsToShow = ref<News | null>(null)
const modalMode = ref<'view' | 'edit'>('view')
const newsToDelete = ref<News | null>(null)

const { openModal } = useModal()

const runSearch = useDebounceFn((value: string, category: string): void => {
  pageError.value = ''

  router.get(
    AdminRoutes.news,
    { search: value, category_id: category },
    {
      preserveState: true,
      preserveScroll: true,
      replace: true,
      only: ['news', 'filters'],
    },
  )
}, 300)

watch([search, categoryId], ([value, category]) => {
  runSearch(value, category)
})

const requestShow = (news: News): void => {
  newsToShow.value = news
  modalMode.value = 'view'
  openModal('show-news')
}

const requestEdit = (news: News): void => {
  newsToShow.value = news
  modalMode.value = 'edit'
  openModal('show-news')
}

const requestDelete = (news: News): void => {
  newsToDelete.value = news
  openModal('delete-news')
}

const confirmDelete = (): void => {
  const news = newsToDelete.value
  if (!news) return

  pageError.value = ''

  router.delete(`${AdminRoutes.news}/${news.id}`, {
    preserveScroll: true,
    onError: () => {
      pageError.value = 'Не удалось удалить новость.'
    },
  })

  newsToDelete.value = null
}
</script>

<template>
  <admin-card
    title="Все публикации"
    description="Управление новостями сайта"
    :padded="false"
  >
    <template #actions>
      <div class="flex w-full flex-col gap-2 sm:flex-row">
        <div class="w-full sm:w-[260px]">
          <app-input
            v-model="search"
            size="sm"
            leading-icon="search"
            placeholder="Поиск новости..."
          />
        </div>

        <div class="w-full sm:w-[200px]">
          <select
            v-model="categoryId"
            :class="inputVariants({ size: 'sm' })"
            aria-label="Фильтр по категории"
          >
            <option value="">
              Все категории
            </option>
            <option
              v-for="category in categories"
              :key="category.id"
              :value="String(category.id)"
            >
              {{ category.name }}
            </option>
          </select>
        </div>
      </div>
    </template>

    <p
      v-if="pageError"
      class="mb-4 rounded-xl border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive"
    >
      {{ pageError }}
    </p>

    <div class="overflow-x-auto">
      <div class="w-full min-w-[760px] text-left text-sm">
        <div>
          <div class="grid grid-cols-4 items-center text-[11px] uppercase tracking-wider text-muted-foreground">
            <div class="min-w-0 px-5 py-3 font-bold">
              Новость
            </div>
            <div class="min-w-0 px-5 py-3 font-bold">
              Дата
            </div>
            <div class="min-w-0 px-5 py-3 font-bold">
              Категории
            </div>
            <div class="min-w-0 px-5 py-3 text-right font-bold">
              Действия
            </div>
          </div>
        </div>

        <div>
          <div
            v-for="item in news"
            :key="item.id"
            class="grid grid-cols-4 items-center border-t border-border"
          >
            <div class="min-w-0 px-5 py-3">
              <div class="flex min-w-0 items-center gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                  <app-icon
                    name="newspaper"
                    :size="17"
                  />
                </span>
                <div class="flex min-w-0 flex-col gap-0.5">
                  <p class="truncate font-semibold text-foreground">
                    {{ item.name }}
                  </p>
                  <p class="truncate text-xs text-muted-foreground">
                    {{ newsDescription(item) }}
                  </p>
                </div>
              </div>
            </div>

            <div class="min-w-0 px-5 py-3 text-muted-foreground">
              {{ formatDate(item.created_at) }}
            </div>

            <div class="min-w-0 px-5 py-3">
              <div class="truncate">
                <app-badge variant="neutral">
                  {{ categoryLabel(item) }}
                </app-badge>
              </div>
            </div>

            <div class="min-w-0 px-5 py-3">
              <div class="flex items-center justify-end gap-1">
                <app-button
                  variant="ghost"
                  size="icon-sm"
                  aria-label="Просмотр"
                  @click="requestShow(item)"
                >
                  <app-icon
                    name="eye"
                    :size="16"
                  />
                </app-button>
                <app-button
                  variant="ghost"
                  size="icon-sm"
                  aria-label="Редактировать"
                  @click="requestEdit(item)"
                >
                  <app-icon
                    name="pencil"
                    :size="16"
                  />
                </app-button>
                <app-button
                  variant="ghost"
                  size="icon-sm"
                  aria-label="Удалить"
                  @click="requestDelete(item)"
                >
                  <app-icon
                    name="trash-2"
                    :size="16"
                  />
                </app-button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="flex flex-col gap-2 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
      <p class="text-xs text-muted-foreground">
        Показано {{ news.length }} публикаций
      </p>
      <div class="flex items-center gap-2">
        <app-button
          variant="outline"
          size="sm"
          disabled
        >
          Назад
        </app-button>
        <app-button
          variant="outline"
          size="sm"
          disabled
        >
          Вперёд
        </app-button>
      </div>
    </div>
  </admin-card>

  <news-modal
    v-if="newsToShow"
    :news="newsToShow"
    :categories="categories"
    :mode="modalMode"
    @close="newsToShow = null"
  />

  <delete-news-modal
    v-if="newsToDelete"
    :news="newsToDelete"
    @confirm="confirmDelete"
    @cancel="newsToDelete = null"
  />
</template>
