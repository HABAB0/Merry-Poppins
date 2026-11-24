<script setup lang="ts">
import { computed, ref } from 'vue'
import { AppBadge, AppButton, AppIcon, AppInput, type BadgeVariants } from '@/shared'
import { AdminCard, AdminPageHeader } from '@/widgets/admin-shell'
import { AdminStatCard, type AdminStat } from '@/widgets/admin-dashboard'

interface StaffRow {
  id: number
  name: string
  email: string
  position: 'Воспитатель' | 'Педагог' | 'Администратор' | 'Логопед'
  phone: string
  group: string
  status: 'active' | 'vacation'
}

const search = ref('')

const stats: AdminStat[] = [
  {
    label: 'Всего сотрудников',
    value: '32',
    icon: 'users',
    trend: 'в штате',
    tone: 'primary',
    trendVariant: 'neutral',
  },
  {
    label: 'Воспитатели',
    value: '18',
    icon: 'teacher',
    trend: '56% от всех',
    tone: 'secondary',
    trendVariant: 'neutral',
  },
  {
    label: 'Педагоги',
    value: '9',
    icon: 'graduation-cap',
    trend: '28% от всех',
    tone: 'success',
    trendVariant: 'neutral',
  },
  {
    label: 'Администрация',
    value: '5',
    icon: 'shield',
    trend: '16% от всех',
    tone: 'warning',
    trendVariant: 'neutral',
  },
]

const rows: StaffRow[] = [
  {
    id: 1,
    name: 'Ольга Волкова',
    email: 'o.volkova@merry.ru',
    position: 'Администратор',
    phone: '+7 (495) 123-45-67',
    group: '—',
    status: 'active',
  },
  {
    id: 2,
    name: 'Мария Козлова',
    email: 'm.kozlova@merry.ru',
    position: 'Воспитатель',
    phone: '+7 (916) 222-33-44',
    group: 'Малыши',
    status: 'active',
  },
  {
    id: 3,
    name: 'Анна Смирнова',
    email: 'a.smirnova@merry.ru',
    position: 'Воспитатель',
    phone: '+7 (926) 555-66-77',
    group: 'Почемучки',
    status: 'active',
  },
  {
    id: 4,
    name: 'Елена Григорьева',
    email: 'e.grigorieva@merry.ru',
    position: 'Педагог',
    phone: '+7 (903) 111-22-33',
    group: 'Знайки',
    status: 'vacation',
  },
  {
    id: 5,
    name: 'Ирина Белова',
    email: 'i.belova@merry.ru',
    position: 'Логопед',
    phone: '+7 (985) 777-88-99',
    group: 'Все группы',
    status: 'active',
  },
  {
    id: 6,
    name: 'Светлана Романова',
    email: 's.romanova@merry.ru',
    position: 'Педагог',
    phone: '+7 (915) 444-55-66',
    group: 'Звёздочки',
    status: 'active',
  },
]

const statusMap: Record<StaffRow['status'], { label: string; variant: BadgeVariants['variant'] }> = {
  active: { label: 'Работает', variant: 'success' },
  vacation: { label: 'В отпуске', variant: 'warning' },
}

const filteredRows = computed(() => {
  const query = search.value.trim().toLowerCase()
  if (!query) return rows

  return rows.filter(
    (row) =>
      row.name.toLowerCase().includes(query) ||
      row.position.toLowerCase().includes(query) ||
      row.group.toLowerCase().includes(query),
  )
})
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Сотрудники"
      description="Педагогический состав и администрация детского сада"
    >
      <template #actions>
        <app-button
          size="sm"
        >
          <app-icon
            name="user-plus"
            :size="16"
          />
          Добавить сотрудника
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
      title="Сотрудники"
      description="Управление составом и доступом"
      :padded="false"
    >
      <template #actions>
        <div class="w-full sm:w-[240px]">
          <app-input
            v-model="search"
            size="sm"
            leading-icon="search"
            placeholder="Поиск сотрудника..."
          />
        </div>
      </template>

      <div class="overflow-x-auto">
        <div class="w-full min-w-[900px] text-left text-sm">
          <div>
            <div class="grid grid-cols-6 items-center text-[11px] uppercase tracking-wider text-muted-foreground">
              <div class="min-w-0 px-5 py-3 font-bold">
                Сотрудник
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Должность
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Телефон
              </div>
              <div class="min-w-0 px-5 py-3 font-bold">
                Группа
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
              class="grid grid-cols-6 items-center border-t border-border"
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
                  {{ row.position }}
                </app-badge>
              </div>
              <div class="min-w-0 px-5 py-3 text-muted-foreground">
                {{ row.phone }}
              </div>
              <div class="min-w-0 px-5 py-3 text-muted-foreground">
                {{ row.group }}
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
                    aria-label="Настройки доступа"
                  >
                    <app-icon
                      name="settings"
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
          Показано {{ filteredRows.length }} из {{ rows.length }} сотрудников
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
