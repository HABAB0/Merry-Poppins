<script setup lang="ts">
import { computed, ref } from 'vue'
import { AppButton, AppIcon } from '@/shared'
import { AdminCard, AdminPageHeader } from '@/widgets/admin-shell'
import { AdminStatCard, type AdminStat } from '@/widgets/admin-dashboard'

interface ReviewRow {
  id: number
  name: string
  date: string
  rating: number
  text: string
}

const rows = ref<ReviewRow[]>([
  {
    id: 1,
    name: 'Екатерина Иванова',
    date: '20 ноября 2026',
    rating: 5,
    text: 'Ходим в «Мэри Поппинс» второй год. Воспитатели очень внимательные, ребёнок бежит в садик с удовольствием. Отдельное спасибо за творческие занятия!',
  },
  {
    id: 2,
    name: 'Сергей Морозов',
    date: '19 ноября 2026',
    rating: 5,
    text: 'Отличный детский сад. Чисто, уютно, много развивающих игр. Очень удобно, что есть группа полного дня.',
  },
  {
    id: 3,
    name: 'Ольга Кузнецова',
    date: '18 ноября 2026',
    rating: 4,
    text: 'В целом всё нравится, но хотелось бы больше информации о питании в течение дня. В остальном — прекрасный коллектив.',
  },
  {
    id: 4,
    name: 'Алексей Фёдоров',
    date: '15 ноября 2026',
    rating: 2,
    text: 'К сожалению, не смогли попасть в группу из-за отсутствия мест. Надеемся на расширение.',
  },
])

const deletedCount = ref(0)

const averageRating = computed(() => {
  if (!rows.value.length) return '0.0'

  const total = rows.value.reduce((sum, review) => sum + review.rating, 0)
  return (total / rows.value.length).toFixed(1)
})

const stats = computed<AdminStat[]>(() => [
  {
    label: 'Всего отзывов',
    value: String(rows.value.length),
    icon: 'message-square-text',
    trend: 'на сайте',
    tone: 'primary',
    trendVariant: 'primary',
  },
  {
    label: 'Средняя оценка',
    value: averageRating.value,
    icon: 'star',
    trend: 'из 5',
    tone: 'warning',
    trendVariant: 'warning',
  },
  {
    label: 'Новые за месяц',
    value: '9',
    icon: 'trending-up',
    trend: 'без модерации',
    tone: 'success',
    trendVariant: 'success',
  },
  {
    label: 'Удалено',
    value: String(deletedCount.value),
    icon: 'trash-2',
    trend: 'по решению администратора',
    tone: 'secondary',
    trendVariant: 'neutral',
  },
])

const deleteReview = (id: number) => {
  rows.value = rows.value.filter((review) => review.id !== id)
  deletedCount.value += 1
}
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Отзывы"
      description="Отзывы публикуются сразу и не требуют модерации"
    />

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
      <admin-stat-card
        v-for="stat in stats"
        :key="stat.label"
        :stat="stat"
      />
    </div>

    <admin-card
      title="Отзывы родителей"
      description="Опубликованные отзывы можно только удалить"
    >
      <div class="grid gap-4 lg:grid-cols-2">
        <article
          v-for="review in rows"
          :key="review.id"
          class="flex flex-col gap-3 rounded-2xl border border-border bg-background p-4"
        >
          <div class="flex min-w-0 flex-col gap-0.5">
            <p class="truncate text-sm font-bold text-foreground">
              {{ review.name }}
            </p>
            <p class="text-xs text-muted-foreground">
              {{ review.date }}
            </p>
          </div>

          <div class="flex items-center gap-1">
            <app-icon
              v-for="star in 5"
              :key="star"
              name="star"
              :size="15"
              :class="star <= review.rating ? 'fill-accent text-accent' : 'text-muted-foreground/30'"
            />
          </div>

          <p class="text-sm leading-relaxed text-muted-foreground">
            {{ review.text }}
          </p>

          <div class="flex flex-wrap items-center gap-2">
            <app-button
              variant="outline"
              size="sm"
              @click="deleteReview(review.id)"
            >
              <app-icon
                name="trash-2"
                :size="15"
              />
              Удалить
            </app-button>
          </div>
        </article>
      </div>
    </admin-card>
  </div>
</template>
