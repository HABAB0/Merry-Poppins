<script setup lang="ts">
import { computed, ref } from 'vue'
import { AppBadge, AppButton, AppIcon, AppInput, type BadgeVariants } from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { AdminCard, AdminPageHeader } from '@/widgets/admin-shell'
import { AdminStatCard, type AdminStat } from '@/widgets/admin-dashboard'

interface UserRow {
  id: number
  name: string
  email: string
  role: 'Родитель' | 'Воспитатель' | 'Администратор'
  registered: string
  status: 'active' | 'blocked'
}

const search = ref('')

const stats: AdminStat[] = [
  {
    label: 'Всего пользователей',
    value: '248',
    icon: 'users',
    trend: '+12 за месяц',
    tone: 'primary',
    trendVariant: 'primary',
  },
  {
    label: 'Родители',
    value: '186',
    icon: 'profile',
    trend: '75% от всех',
    tone: 'secondary',
    trendVariant: 'neutral',
  },
  {
    label: 'Воспитатели',
    value: '42',
    icon: 'teacher',
    trend: '17% от всех',
    tone: 'success',
    trendVariant: 'neutral',
  },
  {
    label: 'Администраторы',
    value: '20',
    icon: 'shield',
    trend: '8% от всех',
    tone: 'warning',
    trendVariant: 'neutral',
  },
]

const rows: UserRow[] = [
  {
    id: 1,
    name: 'Анна Смирнова',
    email: 'anna.smirnova@mail.ru',
    role: 'Родитель',
    registered: '20 ноября 2026',
    status: 'active',
  },
  {
    id: 2,
    name: 'Игорь Петров',
    email: 'i.petrov@mail.ru',
    role: 'Родитель',
    registered: '20 ноября 2026',
    status: 'active',
  },
  {
    id: 3,
    name: 'Мария Козлова',
    email: 'm.kozlova@merry.ru',
    role: 'Воспитатель',
    registered: '19 ноября 2026',
    status: 'active',
  },
  {
    id: 4,
    name: 'Дмитрий Соколов',
    email: 'd.sokolov@mail.ru',
    role: 'Родитель',
    registered: '18 ноября 2026',
    status: 'blocked',
  },
  {
    id: 5,
    name: 'Ольга Волкова',
    email: 'o.volkova@merry.ru',
    role: 'Администратор',
    registered: '1 сентября 2025',
    status: 'active',
  },
]

const statusMap: Record<UserRow['status'], { label: string; variant: BadgeVariants['variant'] }> = {
  active: { label: 'Активен', variant: 'success' },
  blocked: { label: 'Заблокирован', variant: 'danger' },
}

const filteredRows = computed(() => {
  const query = search.value.trim().toLowerCase()
  if (!query) return rows

  return rows.filter(
    (row) =>
      row.name.toLowerCase().includes(query) ||
      row.email.toLowerCase().includes(query) ||
      row.role.toLowerCase().includes(query),
  )
})
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Пользователи"
      description="Родители, воспитатели и администраторы платформы"
    >
      <template #actions>
        <app-button
          :to="AdminRoutes.users"
          size="sm"
        >
          <app-icon
            name="user-plus"
            :size="16"
          />
          Добавить пользователя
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
      title="Список пользователей"
      description="Управление доступом и ролями"
      :padded="false"
    >
      <template #actions>
        <div class="w-full sm:w-[240px]">
          <app-input
            v-model="search"
            size="sm"
            leading-icon="search"
            placeholder="Поиск пользователя..."
          />
        </div>
      </template>

      <div class="overflow-x-auto">
        <div class="w-full min-w-[820px] text-left text-sm">
          <div>
            <div class="grid grid-cols-5 items-center text-[11px] uppercase tracking-wider text-muted-foreground">
              <div class="min-w-0 px-5 py-3 font-bold">
                Пользователь
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Роль
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Регистрация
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
                <div class="flex min-w-0 flex-col gap-0.5">
                  <p class="truncate font-semibold text-foreground">
                    {{ row.name }}
                  </p>
                  <p class="truncate text-xs text-muted-foreground">
                    {{ row.email }}
                  </p>
                </div>
              </div>
              <div class="min-w-0 px-5 py-3">
                <app-badge variant="neutral">
                  {{ row.role }}
                </app-badge>
              </div>
              <div class="min-w-0 px-5 py-3 text-muted-foreground">
                {{ row.registered }}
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
                    aria-label="Заблокировать"
                  >
                    <app-icon
                      name="shield"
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
          Показано {{ filteredRows.length }} из {{ rows.length }} пользователей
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
