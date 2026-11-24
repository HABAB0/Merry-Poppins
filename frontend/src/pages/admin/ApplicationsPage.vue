<script setup lang="ts">
import { computed, ref } from 'vue'
import { AppBadge, AppButton, AppIcon, AppInput, type BadgeVariants } from '@/shared'
import { AdminCard, AdminPageHeader } from '@/widgets/admin-shell'
import { AdminStatCard, type AdminStat } from '@/widgets/admin-dashboard'

interface ApplicationRow {
  id: number
  parent: string
  phone: string
  comment: string
  group: string
  date: string
  status: 'new' | 'processing' | 'done'
}

const search = ref('')
const activeFilter = ref<'all' | ApplicationRow['status']>('all')

const stats: AdminStat[] = [
  {
    label: 'Всего заявок',
    value: '7',
    icon: 'inbox',
    trend: 'за неделю',
    tone: 'primary',
    trendVariant: 'neutral',
  },
  {
    label: 'Новые',
    value: '3',
    icon: 'user-plus',
    trend: 'требуют ответа',
    tone: 'warning',
    trendVariant: 'warning',
  },
  {
    label: 'В работе',
    value: '2',
    icon: 'clock',
    trend: 'обрабатываются',
    tone: 'secondary',
    trendVariant: 'secondary',
  },
  {
    label: 'Обработано',
    value: '2',
    icon: 'circle-check',
    trend: 'за неделю',
    tone: 'success',
    trendVariant: 'success',
  },
]

const rows: ApplicationRow[] = [
  {
    id: 1,
    parent: 'Екатерина Иванова',
    phone: '+7 (912) 345-67-89',
    comment: 'Хотим прийти на экскурсию в субботу',
    group: 'Почемучки',
    date: '20 ноября 2026',
    status: 'new',
  },
  {
    id: 2,
    parent: 'Сергей Морозов',
    phone: '+7 (903) 111-22-33',
    comment: 'Интересует группа с логопедом',
    group: 'Фантазёры',
    date: '19 ноября 2026',
    status: 'processing',
  },
  {
    id: 3,
    parent: 'Ольга Кузнецова',
    phone: '+7 (926) 777-88-99',
    comment: 'Расскажите, пожалуйста, о питании',
    group: 'Малыши',
    date: '18 ноября 2026',
    status: 'done',
  },
  {
    id: 4,
    parent: 'Алексей Фёдоров',
    phone: '+7 (915) 222-33-44',
    comment: 'Нужна подготовка к школе',
    group: 'Знайки',
    date: '18 ноября 2026',
    status: 'new',
  },
  {
    id: 5,
    parent: 'Наталья Орлова',
    phone: '+7 (985) 555-66-77',
    comment: 'Хотим прийти на экскурсию в субботу',
    group: 'Почемучки',
    date: '17 ноября 2026',
    status: 'processing',
  },
  {
    id: 6,
    parent: 'Павел Егоров',
    phone: '+7 (977) 888-99-00',
    comment: 'Интересует группа с логопедом',
    group: 'Фантазёры',
    date: '16 ноября 2026',
    status: 'done',
  },
  {
    id: 7,
    parent: 'Ирина Никитина',
    phone: '+7 (916) 123-45-67',
    comment: 'Расскажите, пожалуйста, о питании',
    group: 'Малыши',
    date: '15 ноября 2026',
    status: 'new',
  },
]

const statusMap: Record<
  ApplicationRow['status'],
  { label: string; variant: BadgeVariants['variant'] }
> = {
  new: { label: 'Новая', variant: 'warning' },
  processing: { label: 'В работе', variant: 'secondary' },
  done: { label: 'Обработана', variant: 'success' },
}

const filters: Array<{ value: 'all' | ApplicationRow['status']; label: string }> = [
  { value: 'all', label: 'Все' },
  { value: 'new', label: 'Новые' },
  { value: 'processing', label: 'В работе' },
  { value: 'done', label: 'Обработанные' },
]

const filteredRows = computed(() => {
  const query = search.value.trim().toLowerCase()

  return rows.filter((row) => {
    const matchesFilter = activeFilter.value === 'all' || row.status === activeFilter.value
    const matchesQuery =
      !query ||
      row.parent.toLowerCase().includes(query) ||
      row.phone.toLowerCase().includes(query) ||
      row.group.toLowerCase().includes(query) ||
      row.comment.toLowerCase().includes(query)

    return matchesFilter && matchesQuery
  })
})
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Заявки"
      description="Заявки на пробные занятия и экскурсии"
    >
      <template #actions>
        <app-button
          variant="outline"
          size="sm"
        >
          <app-icon
            name="download"
            :size="16"
          />
          Экспорт
        </app-button>
        <app-button
          size="sm"
        >
          <app-icon
            name="plus"
            :size="16"
          />
          Новая заявка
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
      title="Все заявки"
      description="Следите за статусом обращений"
      :padded="false"
    >
      <template #actions>
        <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:items-center">
          <div class="w-full sm:w-[220px]">
            <app-input
              v-model="search"
              size="sm"
              leading-icon="search"
              placeholder="Поиск по заявкам..."
            />
          </div>
          <div class="flex flex-wrap items-center gap-2">
            <app-button
              v-for="filter in filters"
              :key="filter.value"
              :variant="activeFilter === filter.value ? 'primary' : 'outline'"
              size="sm"
              @click="activeFilter = filter.value"
            >
              {{ filter.label }}
            </app-button>
          </div>
        </div>
      </template>

      <div class="overflow-x-auto">
        <div class="w-full min-w-[860px] text-left text-sm">
          <div>
            <div class="grid grid-cols-7 items-center text-[11px] uppercase tracking-wider text-muted-foreground">
              <div class="min-w-0 px-5 py-3 font-bold">
                Родитель
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Телефон
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Комментарий
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Группа
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Дата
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
              class="grid grid-cols-7 items-center border-t border-border"
            >
              <div class="min-w-0 px-5 py-3">
                <span class="font-semibold text-foreground">{{ row.parent }}</span>
              </div>
              <div class="min-w-0 px-5 py-3 text-muted-foreground">
                {{ row.phone }}
              </div>
              <div class="min-w-0 px-5 py-3 text-muted-foreground">
                {{ row.comment }}
              </div>
              <div class="min-w-0 px-5 py-3 text-muted-foreground">
                {{ row.group }}
              </div>
              <div class="min-w-0 px-5 py-3 text-muted-foreground">
                {{ row.date }}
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
                    aria-label="Открыть заявку"
                  >
                    <app-icon
                      name="chevron-right"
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
          Показано {{ filteredRows.length }} из {{ rows.length }} заявок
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
