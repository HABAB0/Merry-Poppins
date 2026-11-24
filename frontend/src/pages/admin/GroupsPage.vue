<script setup lang="ts">
import { AppBadge, AppButton, AppIcon, type BadgeVariants } from '@/shared'
import { AdminCard, AdminPageHeader } from '@/widgets/admin-shell'
import { AdminStatCard, type AdminStat } from '@/widgets/admin-dashboard'

interface GroupCard {
  id: number
  name: string
  age: string
  teacher: string
  room: string
  kids: number
  capacity: number
  status: 'active' | 'recruiting' | 'full'
}

const stats: AdminStat[] = [
  {
    label: 'Всего групп',
    value: '8',
    icon: 'shapes',
    trend: 'в детском саду',
    tone: 'primary',
    trendVariant: 'neutral',
  },
  {
    label: 'Детей в группах',
    value: '88',
    icon: 'baby',
    trend: '92% мест',
    tone: 'secondary',
    trendVariant: 'neutral',
  },
  {
    label: 'Свободных мест',
    value: '14',
    icon: 'user-plus',
    trend: 'набор открыт',
    tone: 'success',
    trendVariant: 'success',
  },
  {
    label: 'Педагогов',
    value: '12',
    icon: 'teacher',
    trend: 'в группах',
    tone: 'warning',
    trendVariant: 'neutral',
  },
]

const groups: GroupCard[] = [
  {
    id: 1,
    name: 'Малыши',
    age: '2–3 года',
    teacher: 'Мария Козлова',
    room: 'Кабинет 101',
    kids: 14,
    capacity: 16,
    status: 'active',
  },
  {
    id: 2,
    name: 'Почемучки',
    age: '3–4 года',
    teacher: 'Анна Смирнова',
    room: 'Кабинет 102',
    kids: 16,
    capacity: 18,
    status: 'active',
  },
  {
    id: 3,
    name: 'Фантазёры',
    age: '4–5 лет',
    teacher: 'Ирина Белова',
    room: 'Кабинет 103',
    kids: 18,
    capacity: 18,
    status: 'full',
  },
  {
    id: 4,
    name: 'Знайки',
    age: '5–6 лет',
    teacher: 'Елена Григорьева',
    room: 'Кабинет 104',
    kids: 15,
    capacity: 18,
    status: 'active',
  },
  {
    id: 5,
    name: 'Солнышко',
    age: '3–4 года',
    teacher: 'Татьяна Литвинова',
    room: 'Кабинет 105',
    kids: 11,
    capacity: 16,
    status: 'recruiting',
  },
  {
    id: 6,
    name: 'Звёздочки',
    age: '4–5 лет',
    teacher: 'Светлана Романова',
    room: 'Кабинет 106',
    kids: 14,
    capacity: 18,
    status: 'recruiting',
  },
]

const statusMap: Record<GroupCard['status'], { label: string; variant: BadgeVariants['variant'] }> =
  {
    active: { label: 'Активна', variant: 'success' },
    recruiting: { label: 'Набор', variant: 'primary' },
    full: { label: 'Мест нет', variant: 'danger' },
  }

const fillPercent = (group: GroupCard): number => Math.round((group.kids / group.capacity) * 100)
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Группы"
      description="Состав групп, педагоги и заполненность мест"
    >
      <template #actions>
        <app-button
          size="sm"
        >
          <app-icon
            name="plus"
            :size="16"
          />
          Создать группу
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

    <div class="grid gap-4 lg:grid-cols-2 2xl:grid-cols-3">
      <admin-card
        v-for="group in groups"
        :key="group.id"
        :title="group.name"
        :description="`Возраст: ${group.age}`"
      >
        <template #actions>
          <app-badge :variant="statusMap[group.status].variant">
            {{ statusMap[group.status].label }}
          </app-badge>
        </template>

        <div class="flex flex-col gap-4">
          <div class="flex items-center gap-3">
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary/10 text-primary">
              <app-icon
                name="shapes"
                :size="22"
              />
            </span>
            <div class="flex min-w-0 flex-col gap-0.5">
              <p class="text-sm font-semibold text-foreground">
                {{ group.teacher }}
              </p>
              <p class="text-xs text-muted-foreground">
                {{ group.room }}
              </p>
            </div>
          </div>

          <div class="flex flex-col gap-2">
            <div class="flex items-center justify-between gap-2 text-xs">
              <span class="text-muted-foreground">Заполненность</span>
              <span class="font-bold text-foreground">
                {{ group.kids }} / {{ group.capacity }}
              </span>
            </div>
            <div class="h-2 w-full rounded-full bg-muted">
              <div
                class="h-2 rounded-full bg-primary"
                :style="{ width: `${fillPercent(group)}%` }"
              />
            </div>
          </div>

          <div class="flex items-center justify-between gap-2 border-t border-border pt-3">
            <div class="flex items-center gap-2 text-xs text-muted-foreground">
              <app-icon
                name="baby"
                :size="15"
              />
              {{ group.kids }} детей
            </div>
            <div class="flex items-center gap-1">
              <app-button
                variant="ghost"
                size="icon-sm"
                aria-label="Редактировать группу"
              >
                <app-icon
                  name="pencil"
                  :size="16"
                />
              </app-button>
              <app-button
                variant="ghost"
                size="icon-sm"
                aria-label="Открыть группу"
              >
                <app-icon
                  name="chevron-right"
                  :size="16"
                />
              </app-button>
            </div>
          </div>
        </div>
      </admin-card>
    </div>
  </div>
</template>
