<script setup lang="ts">
import { computed, ref } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import {
  AppButton,
  AppIcon,
  AppModal,
  AppPagination,
  useModal,
  type Category,
  type News,
  type PaginatedResponse,
} from '@/shared'
import { Routes } from '@/shared/lib'
import { categoryLabel, formatDate, newsDescription } from '@/features/news'
import { BackgroundShapes } from '@/widgets/background-shapes'
import placeholderImage from '@/assets/icons/placeholder.svg?url'

interface NewsPageProps extends App.PageProps {
  [key: string]: unknown
  news: PaginatedResponse<News>
  categories: Category[]
  filters?: { category_id: string }
}

const page = usePage<NewsPageProps>()

const news = computed(() => page.props.news?.data ?? [])
const paginationLinks = computed(() => page.props.news?.links ?? [])
const categories = computed(() => page.props.categories ?? [])
const activeCategory = computed(() => page.props.filters?.category_id ?? '')

const isFirstPage = computed(() => (page.props.news?.current_page ?? 1) === 1)
const featuredNews = computed(() => (isFirstPage.value ? (news.value[0] ?? null) : null))
const otherNews = computed(() => (isFirstPage.value ? news.value.slice(1) : news.value))

const { openModal, closeModal } = useModal()
const selectedNews = ref<News | null>(null)
const isAuthenticated = computed(() => Boolean(page.props.auth?.user))

const imageSrc = (item: News): string => item.images?.trim() || placeholderImage

const readingTime = (item: News): string => {
  const minutes = Math.max(1, Math.ceil((item.description?.length ?? 0) / 700))

  const mod10 = minutes % 10
  const mod100 = minutes % 100
  let unit = 'минут'
  if (mod100 < 11 || mod100 > 14) {
    if (mod10 === 1) unit = 'минута'
    else if (mod10 >= 2 && mod10 <= 4) unit = 'минуты'
  }

  return `${minutes} ${unit} чтения`
}

const selectCategory = (id: string): void => {
  if (id === activeCategory.value) return

  router.get(Routes.news, id ? { category_id: id } : {}, {
    preserveState: true,
    preserveScroll: true,
    replace: true,
    only: ['news', 'filters', 'categories'],
  })
}

const openNews = (item: News): void => {
  if (!isAuthenticated.value) {
    router.visit(Routes.login)
    return
  }

  selectedNews.value = item
  openModal('public-news')
}

const closeNews = (): void => {
  closeModal()
  selectedNews.value = null
}
</script>

<template>
  <div class="min-h-screen bg-background text-foreground">
    <section class="relative pt-32 pb-16 overflow-hidden bg-gradient-to-br from-primary/10 via-accent/10 to-secondary/10">
      <background-shapes />
      <div
        v-reveal
        class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center gap-4 text-center"
      >
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-second font-black text-foreground">
          Новости <span class="text-primary">«Мери Поппинс»</span>
        </h1>
        <p class="text-lg text-muted-foreground max-w-xl">
          Следите за событиями, праздниками и проектами нашего детского сада
        </p>
      </div>
    </section>

    <section
      v-if="featuredNews"
      class="py-12 bg-background"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <article
          v-reveal
          class="group relative rounded-3xl overflow-hidden shadow-xl border border-border hover:shadow-2xl transition-shadow duration-300"
        >
          <div class="grid lg:grid-cols-2">
            <div class="relative overflow-hidden min-h-[280px] bg-muted">
              <img
                :src="imageSrc(featuredNews)"
                :alt="featuredNews.name"
                class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
              >
              <div class="absolute inset-0 bg-gradient-to-r from-transparent to-black/10" />
              <div class="absolute top-5 left-5">
                <span class="bg-secondary text-background text-xs font-bold px-3 py-1.5 rounded-full">
                  {{ categoryLabel(featuredNews) }}
                </span>
              </div>
            </div>
            <div class="p-8 lg:p-12 flex flex-col justify-center bg-background">
              <div class="flex items-center gap-3 mb-4">
                <span class="text-xs text-muted-foreground">{{ formatDate(featuredNews.created_at) }}</span>
                <span class="text-muted-foreground">·</span>
                <span class="text-xs text-muted-foreground">{{ readingTime(featuredNews) }}</span>
              </div>
              <h2 class="text-2xl lg:text-3xl font-second font-black text-foreground mb-4 leading-tight group-hover:text-primary transition-colors">
                {{ featuredNews.name }}
              </h2>
              <p class="text-sm text-muted-foreground leading-relaxed mb-6 line-clamp-3">
                {{ newsDescription(featuredNews) }}
              </p>
              <app-button
                variant="ghost"
                size="sm"
                class="self-start text-primary hover:text-primary-hover p-0 h-auto"
                @click="openNews(featuredNews)"
              >
                Читать полностью
                <app-icon
                  name="arrow-right"
                  class="w-4 h-4"
                />
              </app-button>
            </div>
          </div>
        </article>
      </div>
    </section>

    <section class="py-12 lg:py-20 bg-muted">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
          v-reveal
          class="flex flex-wrap gap-2 mb-10"
        >
          <app-button
            variant="primary"
            size="sm"
            class="rounded-full"
            @click="selectCategory('')"
          >
            Все
          </app-button>
          <app-button
            v-for="category in categories"
            :key="category.id"
            :variant="activeCategory === String(category.id) ? 'primary' : 'outline'"
            size="sm"
            class="rounded-full"
            @click="selectCategory(String(category.id))"
          >
            {{ category.name }}
          </app-button>
        </div>

        <div
          v-if="!news.length"
          class="rounded-3xl border border-border bg-background px-6 py-16 text-center"
        >
          <p class="font-second text-xl font-black text-foreground">
            Новости пока не добавлены
          </p>
          <p class="mt-2 text-sm text-muted-foreground">
            Загляните сюда позже — обязательно появится что-то интересное.
          </p>
        </div>

        <div
          v-else
          class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6"
        >
          <article
            v-for="(item, index) in otherNews"
            :key="item.id"
            v-reveal="{ delay: index * 80 }"
            class="group flex flex-col h-full rounded-2xl overflow-hidden border border-border bg-background hover:shadow-lg hover:shadow-primary/20 hover:-translate-y-1 transition-all duration-300"
          >
            <div class="relative overflow-hidden aspect-[3/2] bg-muted">
              <img
                :src="imageSrc(item)"
                :alt="item.name"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
              >
              <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent" />
              <div class="absolute top-3 left-3">
                <span class="bg-primary text-background text-xs font-bold px-3 py-1.5 rounded-full">
                  {{ categoryLabel(item) }}
                </span>
              </div>
            </div>
            <div class="p-5 flex flex-col flex-1 gap-2">
              <div class="flex items-center gap-2">
                <span class="text-xs text-muted-foreground">{{ formatDate(item.created_at) }}</span>
                <span class="text-muted-foreground text-xs">·</span>
                <span class="text-xs text-muted-foreground">{{ readingTime(item) }}</span>
              </div>
              <h3 class="font-second font-black text-foreground leading-snug group-hover:text-primary transition-colors">
                {{ item.name }}
              </h3>
              <p class="text-sm text-muted-foreground leading-relaxed line-clamp-2 flex-1">
                {{ newsDescription(item) }}
              </p>
              <app-button
                variant="ghost"
                size="sm"
                class="self-start text-secondary hover:text-primary p-0 h-auto mt-2"
                @click="openNews(item)"
              >
                Читать далее
                <app-icon
                  name="chevron-right"
                  class="w-3 h-3"
                />
              </app-button>
            </div>
          </article>
        </div>

        <app-pagination
          v-if="news.length"
          :links="paginationLinks"
          class="mt-10"
        />
      </div>
    </section>

    <app-modal
      v-if="selectedNews"
      name="public-news"
    >
      <div class="max-h-[88vh] w-[min(92vw,720px)] overflow-y-auto rounded-3xl border border-border bg-background p-6 shadow-2xl">
        <div class="mb-4 flex items-start justify-between gap-4">
          <span class="rounded-full bg-primary/10 px-3 py-1.5 text-xs font-bold text-primary">
            {{ categoryLabel(selectedNews) }}
          </span>
          <app-button
            variant="ghost"
            size="icon-sm"
            aria-label="Закрыть новость"
            @click="closeNews"
          >
            <app-icon
              name="x"
              :size="18"
            />
          </app-button>
        </div>

        <img
          :src="imageSrc(selectedNews)"
          :alt="selectedNews.name"
          class="mb-5 max-h-80 w-full rounded-2xl object-cover"
        >

        <div class="flex items-center gap-3 text-xs text-muted-foreground">
          <span>{{ formatDate(selectedNews.created_at) }}</span>
          <span>·</span>
          <span>{{ readingTime(selectedNews) }}</span>
        </div>

        <h2 class="mt-2 font-second text-2xl font-black text-foreground sm:text-3xl">
          {{ selectedNews.name }}
        </h2>
        <p class="mt-4 whitespace-pre-line text-sm leading-relaxed text-muted-foreground">
          {{ newsDescription(selectedNews) }}
        </p>
      </div>
    </app-modal>
  </div>
</template>
