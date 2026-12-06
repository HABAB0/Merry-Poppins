<script setup lang="ts">
import { computed } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import {
  AppButton,
  AppIcon,
  AppPagination,
  type Commentary,
  type PaginatedResponse,
  Routes,
} from '@/shared'
import {
  authorName,
  formatDate,
  reviewText,
  SiteReviewForm,
} from '@/features/reviews'
import { BackgroundShapes } from '@/widgets/background-shapes'

interface ReviewsPageProps extends App.PageProps {
  [key: string]: unknown
  reviews: PaginatedResponse<Commentary>
  filters?: { rating: number | null }
  reviewStats?: { total: number; average: number }
  ratingDistribution?: { stars: number; count: number; width: number }[]
}

const page = usePage<ReviewsPageProps>()

const reviews = computed(() => page.props.reviews?.data ?? [])
const paginationLinks = computed(() => page.props.reviews?.links ?? [])
const currentUser = computed(() => page.props.auth.user)
const activeRating = computed(() => page.props.filters?.rating ?? null)
const totalReviews = computed(() => page.props.reviewStats?.total ?? page.props.reviews?.total ?? 0)
const averageRating = computed(() => Number(page.props.reviewStats?.average ?? 0).toFixed(1))
const ratingDistribution = computed(() => page.props.ratingDistribution ?? [5, 4, 3, 2, 1].map((stars) => ({ stars, count: 0, width: 0 })))

const filters = [
  { label: 'Все отзывы', value: null },
  { label: '5 звёзд', value: 5 },
  { label: '4 звезды', value: 4 },
  { label: '3 звезды', value: 3 },
] as const

const selectRating = (rating: number | null): void => {
  if (rating === activeRating.value) return

  router.get(Routes.reviews, rating ? { rating } : {}, {
    preserveState: true,
    preserveScroll: true,
    replace: true,
    only: ['reviews', 'filters', 'reviewStats', 'ratingDistribution'],
  })
}

const scrollToReviewForm = () => {
  document.getElementById('write-review')?.scrollIntoView({ behavior: 'smooth' })
}
</script>

<template>
  <div class="min-h-screen bg-background text-foreground">
    <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-br from-primary/10 via-accent/10 to-secondary/10">
      <background-shapes />

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
          <div
            v-reveal="{ direction: 'left' }"
            class="flex flex-col gap-6"
          >
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-second font-black text-foreground leading-tight">
              Отзывы о <span class="text-primary">«Мери Поппинс»</span>
            </h1>
            <p class="text-lg text-muted-foreground leading-relaxed">
              Нам доверяют сотни семей. Читайте честные отзывы родителей или поделитесь своим опытом.
            </p>
          </div>

          <div
            v-reveal="{ direction: 'right', delay: 100 }"
            class="bg-background rounded-3xl border border-border shadow-lg p-8 lg:p-10"
          >
            <div class="flex items-center gap-6 mb-8">
              <div class="text-center flex flex-col gap-2">
                <div class="text-6xl font-second font-black text-primary">
                  {{ averageRating }}
                </div>
                <div class="flex items-center justify-center gap-0.5">
                  <app-icon
                    v-for="n in 5"
                    :key="n"
                    name="star"
                    class="w-4 h-4 fill-accent text-accent"
                  />
                </div>
                <div class="text-xs text-muted-foreground">
                  {{ totalReviews }} отзывов
                </div>
              </div>
              <div class="flex-1 flex flex-col gap-2">
                <div
                  v-for="item in ratingDistribution"
                  :key="item.stars"
                  class="flex items-center gap-2"
                >
                  <span class="text-xs text-muted-foreground w-4 text-right">{{ item.stars }}</span>
                  <app-icon
                    name="star"
                    class="w-3 h-3 fill-accent text-accent flex-shrink-0"
                  />
                  <div class="flex-1 bg-muted rounded-full h-2 overflow-hidden">
                    <div
                      class="bg-accent h-full rounded-full transition-all duration-700"
                      :style="{ width: `${item.width}%` }"
                    />
                  </div>
                  <span class="text-xs text-muted-foreground w-6">{{ item.count }}</span>
                </div>
              </div>
            </div>
            <app-button
              variant="primary"
              size="md-block"
              @click="scrollToReviewForm"
            >
              Написать отзыв
            </app-button>
          </div>
        </div>

        <app-pagination
          v-if="reviews.length"
          :links="paginationLinks"
          class="mt-10"
        />
      </div>
    </section>

    <section class="py-16 lg:py-24 bg-background">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
          v-reveal
          class="flex flex-wrap items-center gap-3 mb-10"
        >
          <span class="text-sm font-semibold text-muted-foreground">Фильтр:</span>
          <app-button
            v-for="f in filters"
            :key="f.label"
            :variant="activeRating === f.value ? 'primary' : 'outline'"
            size="sm"
            class="rounded-full"
            @click="selectRating(f.value)"
          >
            {{ f.label }}
          </app-button>
        </div>

        <div
          v-if="!reviews.length"
          class="rounded-3xl border border-border bg-background px-6 py-16 text-center"
        >
          <p class="font-second text-xl font-black text-foreground">
            Отзывов пока нет
          </p>
          <p class="mt-2 text-sm text-muted-foreground">
            Станьте первым, кто поделится опытом посещения нашего сада.
          </p>
        </div>

        <div
          v-else
          class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6"
        >
          <div
            v-for="(review, index) in reviews"
            :key="review.id"
            v-reveal="{ delay: index * 70 }"
            class="group flex flex-col h-full rounded-2xl border border-border bg-background p-6 hover:border-primary hover:shadow-lg hover:shadow-primary/20 transition-all duration-300"
          >
            <div class="flex items-center gap-1 mb-4">
              <app-icon
                v-for="n in 5"
                :key="n"
                name="star"
                :class="n <= review.rating ? 'fill-accent text-accent' : 'text-muted-foreground/30'"
                class="w-4 h-4"
              />
            </div>
            <p class="text-sm text-muted-foreground leading-relaxed flex-1">
              "{{ reviewText(review) }}"
            </p>
            <div class="pt-4 border-t border-border flex flex-col gap-0.5 mt-4">
              <div class="text-sm font-bold text-foreground">
                {{ authorName(review.user) }}
              </div>
              <div class="text-xs text-muted-foreground">
                {{ formatDate(review.created_at) }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section
      id="write-review"
      class="py-20 lg:py-28 bg-muted"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-start">
          <div
            v-reveal="{ direction: 'left' }"
            class="lg:sticky lg:top-28 flex flex-col gap-6"
          >
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-second font-black text-foreground leading-tight">
              Ваш <span class="text-primary">отзыв</span> важен для нас
            </h2>
            <p class="text-muted-foreground leading-relaxed">
              Ваш опыт помогает другим семьям сделать правильный выбор. Расскажите о своих впечатлениях — хороших и не очень. Мы читаем каждый отзыв.
            </p>
            <div class="grid grid-cols-3 gap-4">
              <div class="text-center p-4 bg-background rounded-2xl border border-border flex flex-col items-center gap-1">
                <app-icon
                  name="star"
                  :size="26"
                  class="fill-accent text-accent"
                />
                <div class="text-xl font-second font-black text-primary">
                  {{ averageRating }}
                </div>
                <div class="text-xs text-muted-foreground">
                  средний балл
                </div>
              </div>
              <div class="text-center p-4 bg-background rounded-2xl border border-border flex flex-col items-center gap-1">
                <app-icon
                  name="message-square-text"
                  :size="24"
                  class="text-primary"
                />
                <div class="text-xl font-second font-black text-primary">
                  {{ totalReviews }}
                </div>
                <div class="text-xs text-muted-foreground">
                  отзывов
                </div>
              </div>
              <div class="text-center p-4 bg-background rounded-2xl border border-border flex flex-col items-center gap-1">
                <app-icon
                  name="circle-check"
                  :size="24"
                  class="text-primary"
                />
                <div class="text-xl font-second font-black text-primary">
                  98%
                </div>
                <div class="text-xs text-muted-foreground">
                  рекомендуют
                </div>
              </div>
            </div>
            <div class="relative rounded-2xl overflow-hidden shadow-lg border border-border">
              <img
                src="https://images.unsplash.com/photo-1587654780291-39c9404d746b?w=600&h=300&fit=crop&auto=format"
                alt="Дети в детском саду"
                class="w-full object-cover"
                style="aspect-ratio: 2 / 1;"
              >
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent" />
              <div class="absolute bottom-4 left-4 right-4">
                <p class="text-background text-sm font-semibold italic">
                  "Счастливые дети — счастливые родители"
                </p>
                <p class="text-background/70 text-xs mt-1">
                  — команда «Мери Поппинс»
                </p>
              </div>
            </div>
          </div>

          <div
            v-reveal="{ direction: 'right', delay: 100 }"
            class="bg-background rounded-3xl border-2 border-border shadow-lg p-8 lg:p-10 flex flex-col gap-6"
          >
            <div class="flex flex-col gap-2">
              <h3 class="text-2xl font-second font-black text-foreground">
                Ваш отзыв
              </h3>
              <p class="text-sm text-muted-foreground">
                Расскажите о вашем опыте с нами
              </p>
            </div>

            <site-review-form
              v-if="currentUser"
              :user="currentUser"
            />

            <div
              v-else
              class="flex flex-col items-start gap-4 rounded-xl bg-muted p-5"
            >
              <p class="text-sm text-muted-foreground">
                Чтобы оставить отзыв, войдите в аккаунт. Мы публикуем отзывы только от наших родителей.
              </p>
              <app-button
                variant="primary"
                size="sm"
                @click="router.visit(Routes.login)"
              >
                Войти
                <app-icon
                  name="arrow-right"
                  class="w-4 h-4"
                />
              </app-button>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
