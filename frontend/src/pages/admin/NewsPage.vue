<script setup lang="ts">
import { computed, ref } from 'vue'
import { AppBadge, AppButton, AppIcon, AppInput, type BadgeVariants } from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { AdminCard, AdminPageHeader } from '@/widgets/admin-shell'
import { AdminStatCard, type AdminStat } from '@/widgets/admin-dashboard'

interface NewsRow {
  id: number
  title: string
  category: string
  date: string
  author: string
  status: 'published' | 'pending' | 'draft'
}

const search = ref('')

const stats: AdminStat[] = [
  {
    label: 'Всего новостей',
    value: '36',
    icon: 'newspaper',
    trend: 'за всё время',
    tone: 'primary',
    trendVariant: 'neutral',
  },
  {
    label: 'Опубликовано',
    value: '28',
    icon: 'circle-check',
    trend: '+4 за месяц',
    tone: 'success',
    trendVariant: 'success',
  },
  {
    label: 'На проверке',
    value: '5',
    icon: 'clock',
    trend: 'ожидают',
    tone: 'warning',
    trendVariant: 'warning',
  },
  {
    label: 'Черновики',
    value: '3',
    icon: 'pencil',
    trend: 'в работе',
    tone: 'secondary',
    trendVariant: 'secondary',
  },
]

const rows: NewsRow[] = [
  {
    id: 1,
    title: 'Осенний утренник: как это было',
    category: 'События',
    date: '18 ноября 2026',
    author: 'Ольга Волкова',
    status: 'published',
  },
  {
    id: 2,
    title: 'Открыт набор в группу «Почемучки»',
    category: 'Набор',
    date: '15 ноября 2026',
    author: 'Мария Козлова',
    status: 'published',
  },
  {
    id: 3,
    title: 'Новое меню и расписание питания',
    category: 'Объявления',
    date: '12 ноября 2026',
    author: 'Ирина Белова',
    status: 'pending',
  },
  {
    id: 4,
    title: 'День открытых дверей в декабре',
    category: 'Анонсы',
    date: '10 ноября 2026',
    author: 'Ольга Волкова',
    status: 'draft',
  },
  {
    id: 5,
    title: 'Как подготовить ребёнка к детскому саду',
    category: 'Советы',
    date: '6 ноября 2026',
    author: 'Анна Смирнова',
    status: 'published',
  },
]

const statusMap: Record<NewsRow['status'], { label: string; variant: BadgeVariants['variant'] }> = {
  published: { label: 'Опубликовано', variant: 'success' },
  pending: { label: 'На проверке', variant: 'warning' },
  draft: { label: 'Черновик', variant: 'neutral' },
}

const filteredRows = computed(() => {
  const query = search.value.trim().toLowerCase()
  if (!query) return rows

  return rows.filter(
    (row) =>
      row.title.toLowerCase().includes(query) ||
      row.category.toLowerCase().includes(query) ||
      row.author.toLowerCase().includes(query),
  )
})
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Новости"
      description="Публикации, анонсы и объявления детского сада — только администратор"
    >
      <template #actions>
        <app-button
          :to="AdminRoutes.news"
          size="sm"
        >
          <app-icon
            name="plus"
            :size="16"
          />
          Добавить новость
        </app-button>
      </template>
    </admin-page-header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
      <admin-stat-card
        v-for="stat in stats"
        :key="stat.label"
        :stat="stat"
      />
    </div>

    <admin-card
      title="Все публикации"
      description="Управление новостями сайта"
      :padded="false"
    >
      <template #actions>
        <div class="w-full sm:w-[240px]">
          <app-input
            v-model="search"
            size="sm"
            leading-icon="search"
            placeholder="Поиск новости..."
          />
        </div>
      </template>

      <div class="overflow-x-auto">
        <div class="w-full min-w-[760px] text-left text-sm">
          <div>
            <div class="grid grid-cols-5 items-center text-[11px] uppercase tracking-wider text-muted-foreground">
              <div class="min-w-0 px-5 py-3 font-bold">
                Новость
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Дата
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Автор
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Статус
              </div>
              <div class="min-w-0 px-5 py-3 text-right font-bold">
                Действия
              </div>
            </div>
          </div>

          <div>
            <div
              v-for="row in filteredRows"
              :key="row.id"
              class="grid grid-cols-5 items-center border-t border-border"
            >
              <div class="min-w-0 px-5 py-3">
                <div class="flex items-center gap-3">
                  <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <app-icon
                      name="newspaper"
                      :size="17"
                    />
                  </span>
                  <div class="flex min-w-0 flex-col gap-0.5">
                    <p class="truncate font-semibold text-foreground">
                      {{ row.title }}
                    </p>
                    <p class="text-xs text-muted-foreground">
                      {{ row.category }}
                    </p>
                  </div>
                </div>
              </div>
              <div class="min-w-0 px-5 py-3 text-muted-foreground">
                {{ row.date }}
              </div>
              <div class="min-w-0 px-5 py-3 text-muted-foreground">
                {{ row.author }}
              </div>
              <div class="min-w-0 px-5 py-3">
                <app-badge :variant="statusMap[row.status].variant">
                  {{ statusMap[row.status].label }}
                </app-badge>
              </div>
              <div class="min-w-0 px-5 py-3">
                <div class="flex items-center justify-end gap-1">
                  <app-button
                    variant="ghost"
                    size="icon-sm"
                    aria-label="Редактировать"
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
          Показано {{ filteredRows.length }} из {{ rows.length }} публикаций
        </p>
        <div class="flex items-center gap-2">
          <app-button
            variant="outline"
            size="sm"
          >
            Назад
          </app-button>
          <app-button
            variant="outline"
            size="sm"
          >
            Вперёд
          </app-button>
        </div>
      </div>
    </admin-card>
  </div>
</template>
