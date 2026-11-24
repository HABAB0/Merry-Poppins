<script setup lang="ts">
import { AppBadge, AppButton, AppIcon, type BadgeVariants } from '@/shared'
import { AdminCard, AdminPageHeader } from '@/widgets/admin-shell'
import { AdminStatCard, type AdminStat } from '@/widgets/admin-dashboard'

interface Tariff {
  id: number
  name: string
  price: string
  period: string
  description: string
  features: string[]
  status: 'active' | 'draft' | 'archived'
}

const stats: AdminStat[] = [
  {
    label: 'Всего тарифов',
    value: '4',
    icon: 'badge-dollar-sign',
    trend: 'в каталоге',
    tone: 'primary',
    trendVariant: 'neutral',
  },
  {
    label: 'Активных',
    value: '3',
    icon: 'circle-check',
    trend: 'доступны на сайте',
    tone: 'success',
    trendVariant: 'success',
  },
  {
    label: 'Средний чек',
    value: '21 000 ₽',
    icon: 'wallet',
    trend: '+8% за месяц',
    tone: 'secondary',
    trendVariant: 'primary',
  },
  {
    label: 'Оплачено за месяц',
    value: '42',
    icon: 'trending-up',
    trend: '+6 к прошлому',
    tone: 'warning',
    trendVariant: 'success',
  },
]

const tariffs: Tariff[] = [
  {
    id: 1,
    name: 'Пробный',
    price: '0 ₽',
    period: 'первое посещение',
    description: 'Познакомьтесь с садом и педагогами',
    features: ['Знакомство с группой', 'Пробное занятие', 'Консультация педагога'],
    status: 'active',
  },
  {
    id: 2,
    name: 'Полдня',
    price: '18 000 ₽',
    period: 'в месяц',
    description: 'Утренние занятия и прогулка',
    features: ['Пребывание до 13:00', 'Питание и прогулки', 'Развивающие занятия', 'Творческая мастерская'],
    status: 'active',
  },
  {
    id: 3,
    name: 'Полный день',
    price: '25 000 ₽',
    period: 'в месяц',
    description: 'Полный день в детском саду',
    features: ['Пребывание до 19:00', 'Пятиразовое питание', 'Все занятия и кружки', 'Дневной сон'],
    status: 'active',
  },
  {
    id: 4,
    name: 'Выходного дня',
    price: '8 000 ₽',
    period: 'в месяц',
    description: 'Занятия по субботам',
    features: ['Субботние занятия', 'Творческие мастер-классы', 'Прогулка и игры'],
    status: 'archived',
  },
]

const statusMap: Record<Tariff['status'], { label: string; variant: BadgeVariants['variant'] }> = {
  active: { label: 'Активен', variant: 'success' },
  draft: { label: 'Черновик', variant: 'warning' },
  archived: { label: 'В архиве', variant: 'neutral' },
}
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Тарифы"
      description="Стоимость пребывания и дополнительные услуги"
    >
      <template #actions>
        <app-button
          size="sm"
        >
          <app-icon
            name="plus"
            :size="16"
          />
          Добавить тариф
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

    <div class="grid gap-4 sm:grid-cols-2 2xl:grid-cols-4">
      <admin-card
        v-for="tariff in tariffs"
        :key="tariff.id"
        :title="tariff.name"
        :description="tariff.description"
      >
        <template #actions>
          <app-badge :variant="statusMap[tariff.status].variant">
            {{ statusMap[tariff.status].label }}
          </app-badge>
        </template>

        <div class="flex flex-col gap-5">
          <div class="flex flex-col gap-1">
            <p class="font-second text-3xl font-black text-foreground">
              {{ tariff.price }}
            </p>
            <p class="text-xs font-medium text-muted-foreground">
              {{ tariff.period }}
            </p>
          </div>

          <ul class="flex flex-col gap-2">
            <li
              v-for="feature in tariff.features"
              :key="feature"
              class="flex items-start gap-2 text-sm text-muted-foreground"
            >
              <app-icon
                name="check"
                :size="15"
                class="shrink-0 text-success"
              />
              {{ feature }}
            </li>
          </ul>

          <div class="flex flex-wrap items-center gap-2 border-t border-border pt-4">
            <app-button
              variant="outline"
              size="sm"
            >
              <app-icon
                name="pencil"
                :size="15"
              />
              Изменить
            </app-button>
            <app-button
              variant="ghost"
              size="icon-sm"
              aria-label="Удалить тариф"
            >
              <app-icon
                name="trash-2"
                :size="16"
              />
            </app-button>
          </div>
        </div>
      </admin-card>
    </div>
  </div>
</template>
