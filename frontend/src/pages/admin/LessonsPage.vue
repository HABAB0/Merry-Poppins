<script setup lang="ts">
import { AppBadge, AppButton, AppIcon, type BadgeVariants } from '@/shared'
import { AdminCard, AdminPageHeader } from '@/widgets/admin-shell'
import { AdminStatCard, type AdminStat } from '@/widgets/admin-dashboard'

interface LessonRow {
  id: number
  day: string
  time: string
  title: string
  group: string
  teacher: string
  room: string
  status: 'scheduled' | 'done' | 'cancelled'
}

const stats: AdminStat[] = [
  {
    label: 'Занятий в неделю',
    value: '24',
    icon: 'book-open-check',
    trend: 'по расписанию',
    tone: 'primary',
    trendVariant: 'neutral',
  },
  {
    label: 'Сегодня',
    value: '5',
    icon: 'calendar',
    trend: 'занятий',
    tone: 'secondary',
    trendVariant: 'neutral',
  },
  {
    label: 'Педагогов',
    value: '8',
    icon: 'teacher',
    trend: 'ведут занятия',
    tone: 'success',
    trendVariant: 'neutral',
  },
  {
    label: 'Отменено',
    value: '1',
    icon: 'circle-x',
    trend: 'на этой неделе',
    tone: 'danger',
    trendVariant: 'danger',
  },
]

const rows: LessonRow[] = [
  {
    id: 1,
    day: 'Понедельник',
    time: '09:00 – 09:30',
    title: 'Развитие речи',
    group: 'Почемучки',
    teacher: 'Анна Смирнова',
    room: '102',
    status: 'scheduled',
  },
  {
    id: 2,
    day: 'Понедельник',
    time: '10:00 – 10:40',
    title: 'Музыкальное занятие',
    group: 'Фантазёры',
    teacher: 'Елена Григорьева',
    room: 'Музыкальный зал',
    status: 'scheduled',
  },
  {
    id: 3,
    day: 'Вторник',
    time: '09:30 – 10:00',
    title: 'Лепка и аппликация',
    group: 'Малыши',
    teacher: 'Мария Козлова',
    room: '101',
    status: 'done',
  },
  {
    id: 4,
    day: 'Среда',
    time: '11:00 – 11:30',
    title: 'Английский язык',
    group: 'Знайки',
    teacher: 'Ирина Белова',
    room: '104',
    status: 'scheduled',
  },
  {
    id: 5,
    day: 'Четверг',
    time: '09:00 – 09:30',
    title: 'Физкультура',
    group: 'Почемучки',
    teacher: 'Татьяна Литвинова',
    room: 'Спортивный зал',
    status: 'scheduled',
  },
  {
    id: 6,
    day: 'Четверг',
    time: '10:00 – 10:40',
    title: 'Окружающий мир',
    group: 'Фантазёры',
    teacher: 'Светлана Романова',
    room: '103',
    status: 'cancelled',
  },
  {
    id: 7,
    day: 'Пятница',
    time: '11:00 – 11:40',
    title: 'Творческая мастерская',
    group: 'Знайки',
    teacher: 'Елена Григорьева',
    room: 'Творческая студия',
    status: 'scheduled',
  },
]

const statusMap: Record<LessonRow['status'], { label: string; variant: BadgeVariants['variant'] }> = {
  scheduled: { label: 'Запланировано', variant: 'secondary' },
  done: { label: 'Проведено', variant: 'success' },
  cancelled: { label: 'Отменено', variant: 'danger' },
}
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Занятия"
      description="Расписание занятий, педагоги и кабинеты"
    >
      <template #actions>
        <app-button
          variant="outline"
          size="sm"
        >
          <app-icon
            name="calendar"
            :size="16"
          />
          Неделя
        </app-button>
        <app-button
          size="sm"
        >
          <app-icon
            name="plus"
            :size="16"
          />
          Добавить занятие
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
      title="Расписание на неделю"
      description="20 – 24 ноября 2026"
      :padded="false"
    >
      <template #actions>
        <div class="flex items-center gap-2">
          <app-button
            variant="ghost"
            size="icon-sm"
            aria-label="Предыдущая неделя"
          >
            <app-icon
              name="chevron-right"
              :size="16"
              class="rotate-180"
            />
          </app-button>
          <app-button
            variant="ghost"
            size="icon-sm"
            aria-label="Следующая неделя"
          >
            <app-icon
              name="chevron-right"
              :size="16"
            />
          </app-button>
        </div>
      </template>

      <div class="overflow-x-auto">
        <div class="w-full min-w-[920px] text-left text-sm">
          <div>
            <div class="grid grid-cols-8 items-center text-[11px] uppercase tracking-wider text-muted-foreground">
              <div class="min-w-0 px-5 py-3 font-bold">
                День
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Время
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Занятие
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Группа
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Педагог
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Кабинет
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
              v-for="row in rows"
              :key="row.id"
              class="grid grid-cols-8 items-center border-t border-border"
            >
              <div class="min-w-0 px-5 py-3 font-semibold text-foreground">
                {{ row.day }}
              </div>
              <div class="min-w-0 px-5 py-3">
                <div class="flex items-center gap-2 text-muted-foreground">
                  <app-icon
                    name="clock"
                    :size="15"
                  />
                  {{ row.time }}
                </div>
              </div>
              <div class="min-w-0 px-5 py-3 font-semibold text-foreground">
                {{ row.title }}
              </div>
              <div class="min-w-0 px-5 py-3">
                <app-badge variant="secondary">
                  {{ row.group }}
                </app-badge>
              </div>
              <div class="min-w-0 px-5 py-3 text-muted-foreground">
                {{ row.teacher }}
              </div>
              <div class="min-w-0 px-5 py-3 text-muted-foreground">
                {{ row.room }}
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
                    aria-label="Редактировать занятие"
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
    </admin-card>
  </div>
</template>
