<script setup lang="ts">
import { computed, ref } from 'vue'
import { AppBadge, AppButton, AppIcon, AppInput, type BadgeVariants } from '@/shared'
import { AdminCard, AdminPageHeader } from '@/widgets/admin-shell'
import { AdminStatCard, type AdminStat } from '@/widgets/admin-dashboard'

interface KidRow {
  id: number
  name: string
  age: string
  group: string
  parent: string
  phone: string
  status: 'active' | 'adaptation' | 'graduated'
}

const search = ref('')

const stats: AdminStat[] = [
  {
    label: 'Всего детей',
    value: '96',
    icon: 'baby',
    trend: '+5 за месяц',
    tone: 'primary',
    trendVariant: 'primary',
  },
  {
    label: 'В группах',
    value: '88',
    icon: 'shapes',
    trend: '92% от всех',
    tone: 'secondary',
    trendVariant: 'neutral',
  },
  {
    label: 'На адаптации',
    value: '5',
    icon: 'clock',
    trend: 'новые',
    tone: 'warning',
    trendVariant: 'warning',
  },
  {
    label: 'Выпускники',
    value: '3',
    icon: 'graduation-cap',
    trend: 'в этом году',
    tone: 'success',
    trendVariant: 'neutral',
  },
]

const rows: KidRow[] = [
  {
    id: 1,
    name: 'София Иванова',
    age: '4 года',
    group: 'Почемучки',
    parent: 'Екатерина Иванова',
    phone: '+7 (912) 345-67-89',
    status: 'active',
  },
  {
    id: 2,
    name: 'Артём Морозов',
    age: '5 лет',
    group: 'Фантазёры',
    parent: 'Сергей Морозов',
    phone: '+7 (903) 111-22-33',
    status: 'active',
  },
  {
    id: 3,
    name: 'Милана Кузнецова',
    age: '3 года',
    group: 'Малыши',
    parent: 'Ольга Кузнецова',
    phone: '+7 (926) 777-88-99',
    status: 'adaptation',
  },
  {
    id: 4,
    name: 'Максим Фёдоров',
    age: '6 лет',
    group: 'Знайки',
    parent: 'Алексей Фёдоров',
    phone: '+7 (915) 222-33-44',
    status: 'graduated',
  },
  {
    id: 5,
    name: 'Полина Орлова',
    age: '4 года',
    group: 'Почемучки',
    parent: 'Наталья Орлова',
    phone: '+7 (985) 555-66-77',
    status: 'active',
  },
  {
    id: 6,
    name: 'Даниил Егоров',
    age: '5 лет',
    group: 'Фантазёры',
    parent: 'Павел Егоров',
    phone: '+7 (977) 888-99-00',
    status: 'active',
  },
]

const statusMap: Record<KidRow['status'], { label: string; variant: BadgeVariants['variant'] }> = {
  active: { label: 'В группе', variant: 'success' },
  adaptation: { label: 'Адаптация', variant: 'warning' },
  graduated: { label: 'Выпускник', variant: 'neutral' },
}

const filteredRows = computed(() => {
  const query = search.value.trim().toLowerCase()
  if (!query) return rows

  return rows.filter(
    (row) =>
      row.name.toLowerCase().includes(query) ||
      row.group.toLowerCase().includes(query) ||
      row.parent.toLowerCase().includes(query),
  )
})
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Дети"
      description="Карточки воспитанников и распределение по группам"
    >
      <template #actions>
        <app-button
          size="sm"
        >
          <app-icon
            name="plus"
            :size="16"
          />
          Добавить ребёнка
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
      title="Воспитанники"
      description="Список детей детского сада"
      :padded="false"
    >
      <template #actions>
        <div class="w-full sm:w-[240px]">
          <app-input
            v-model="search"
            size="sm"
            leading-icon="search"
            placeholder="Поиск ребёнка..."
          />
        </div>
      </template>

      <div class="overflow-x-auto">
        <div class="w-full min-w-[880px] text-left text-sm">
          <div>
            <div class="grid grid-cols-7 items-center text-[11px] uppercase tracking-wider text-muted-foreground">
              <div class="min-w-0 px-5 py-3 font-bold">
                Ребёнок
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Возраст
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Группа
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Родитель
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Телефон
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
                <span class="font-semibold text-foreground">{{ row.name }}</span>
              </div>
              <div class="min-w-0 px-5 py-3 text-muted-foreground">
                {{ row.age }}
              </div>
              <div class="min-w-0 px-5 py-3">
                <app-badge variant="secondary">
                  {{ row.group }}
                </app-badge>
              </div>
              <div class="min-w-0 px-5 py-3 text-muted-foreground">
                {{ row.parent }}
              </div>
              <div class="min-w-0 px-5 py-3 text-muted-foreground">
                {{ row.phone }}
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
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="flex flex-col gap-2 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-xs text-muted-foreground">
          Показано {{ filteredRows.length }} из {{ rows.length }} детей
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
