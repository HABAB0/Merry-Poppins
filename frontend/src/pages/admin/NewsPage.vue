<script setup lang="ts">
import { computed, ref } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { AppButton, AppIcon } from '@/shared'
import { AdminPageHeader } from '@/widgets/admin-shell'
import {
  NewsFormPanel,
  NewsStats,
  NewsTable,
  type NewsPanelMode,
} from '@/features/news'

interface NewsPageProps extends App.PageProps {
  [key: string]: unknown
  news: App.Models.News[]
  categories: App.Models.Category[]
  filters?: { search: string; category_id: string }
}

const page = usePage<NewsPageProps>()

const news = computed(() => page.props.news)
const categories = computed(() => page.props.categories)

const mode = ref<NewsPanelMode>(null)

const closePanel = (): void => {
  mode.value = null
}

const openCreate = (): void => {
  mode.value = 'create'
}

</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Новости"
      description="Публикации, анонсы и объявления детского сада — только администратор"
    >
      <template #actions>
        <app-button
          size="sm"
          @click="openCreate"
        >
          <app-icon
            name="plus"
            :size="16"
          />
          Добавить новость
        </app-button>
      </template>
    </admin-page-header>

    <news-stats :news="news" />

    <news-form-panel
      v-if="mode === 'create'"
      :categories="categories"
      @close="closePanel"
    />

    <news-table
      :news="news"
      :categories="categories"
      :initial-search="page.props.filters?.search ?? ''"
      :initial-category-id="page.props.filters?.category_id ?? ''"
    />
  </div>
</template>
