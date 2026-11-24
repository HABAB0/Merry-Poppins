<script setup lang="ts">
import { ref } from 'vue'
import { AppButton, AppIcon, AppInput } from '@/shared'
import { AdminCard, AdminPageHeader } from '@/widgets/admin-shell'

interface NotificationSetting {
  key: string
  label: string
  description: string
  enabled: boolean
}

const form = ref({
  name: 'Мэри Поппинс',
  phone: '+7 (495) 123-45-67',
  email: 'info@merry.ru',
  address: 'г. Москва, ул. Лесная, 12',
  hours: 'Пн–Пт, 07:30–19:00',
  site: 'https://merry-poppins.ru',
  description:
    'Частный детский сад для детей от 2 до 7 лет. Развивающие занятия, творческие мастерские и бережный подход к каждому ребёнку.',
})

const notifications = ref<NotificationSetting[]>([
  {
    key: 'applications',
    label: 'Новые заявки',
    description: 'Письмо при каждой заявке с сайта',
    enabled: true,
  },
  {
    key: 'reviews',
    label: 'Отзывы',
    description: 'Уведомлять о новых отзывах',
    enabled: true,
  },
  {
    key: 'digest',
    label: 'Еженедельный дайджест',
    description: 'Сводка по саду каждый понедельник',
    enabled: false,
  },
])

const password = ref('')
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Настройки"
      description="Информация о саде, уведомления и безопасность"
    >
      <template #actions>
        <app-button
          size="sm"
        >
          <app-icon
            name="save"
            :size="16"
          />
          Сохранить изменения
        </app-button>
      </template>
    </admin-page-header>

    <div class="grid gap-6 xl:grid-cols-3">
      <div class="flex flex-col gap-6 xl:col-span-2">
        <admin-card
          title="Основные настройки"
          description="Данные отображаются на сайте и в документах"
        >
          <div class="grid gap-4 sm:grid-cols-2">
            <label class="flex flex-col gap-1.5">
              <span class="text-xs font-semibold text-muted-foreground">Название сада</span>
              <app-input
                v-model="form.name"
                placeholder="Название"
              />
            </label>

            <label class="flex flex-col gap-1.5">
              <span class="text-xs font-semibold text-muted-foreground">Телефон</span>
              <app-input
                v-model="form.phone"
                type="tel"
                placeholder="+7 (___) ___-__-__"
              />
            </label>

            <label class="flex flex-col gap-1.5">
              <span class="text-xs font-semibold text-muted-foreground">Email</span>
              <app-input
                v-model="form.email"
                type="email"
                placeholder="info@example.ru"
              />
            </label>

            <label class="flex flex-col gap-1.5">
              <span class="text-xs font-semibold text-muted-foreground">Часы работы</span>
              <app-input
                v-model="form.hours"
                placeholder="Пн–Пт, 07:30–19:00"
              />
            </label>

            <label class="flex flex-col gap-1.5 sm:col-span-2">
              <span class="text-xs font-semibold text-muted-foreground">Адрес</span>
              <app-input
                v-model="form.address"
                leading-icon="map-pin"
                placeholder="Город, улица, дом"
              />
            </label>

            <label class="flex flex-col gap-1.5 sm:col-span-2">
              <span class="text-xs font-semibold text-muted-foreground">Сайт</span>
              <app-input
                v-model="form.site"
                leading-icon="external-link"
                placeholder="https://"
              />
            </label>

            <label class="flex flex-col gap-1.5 sm:col-span-2">
              <span class="text-xs font-semibold text-muted-foreground">Описание</span>
              <textarea
                v-model="form.description"
                rows="4"
                class="w-full resize-none rounded-xl border-2 border-border bg-background px-4 py-3 text-sm text-foreground outline-none transition-colors duration-200 placeholder:text-muted-foreground focus:border-primary focus:ring-4 focus:ring-primary/10"
                placeholder="Коротко о детском саде"
              />
            </label>
          </div>

          <div class="flex flex-col gap-2 pt-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-muted-foreground">
              Изменения вступят в силу после сохранения
            </p>
            <app-button
              size="sm"
            >
              <app-icon
                name="save"
                :size="16"
              />
              Сохранить
            </app-button>
          </div>
        </admin-card>

        <admin-card
          title="Социальные сети"
          description="Ссылки в подвале сайта"
        >
          <div class="grid gap-4 sm:grid-cols-2">
            <label class="flex flex-col gap-1.5">
              <span class="text-xs font-semibold text-muted-foreground">ВКонтакте</span>
              <app-input
                placeholder="https://vk.com/..."
                leading-icon="external-link"
              />
            </label>

            <label class="flex flex-col gap-1.5">
              <span class="text-xs font-semibold text-muted-foreground">MAX</span>
              <app-input
                placeholder="https://max.ru/..."
                leading-icon="external-link"
              />
            </label>
          </div>
        </admin-card>
      </div>

      <div class="flex flex-col gap-6">
        <admin-card
          title="Уведомления"
          description="Куда и как присылать события"
        >
          <div class="flex flex-col">
            <div
              v-for="item in notifications"
              :key="item.key"
              class="flex items-center justify-between gap-3 border-b border-border py-3 first:pt-0 last:border-b-0 last:pb-0"
            >
              <div class="flex flex-col gap-0.5">
                <p class="text-sm font-semibold text-foreground">
                  {{ item.label }}
                </p>
                <p class="text-xs text-muted-foreground">
                  {{ item.description }}
                </p>
              </div>

              <button
                type="button"
                role="switch"
                :aria-checked="item.enabled"
                :aria-label="item.label"
                class="relative h-6 w-11 shrink-0 rounded-full transition-colors"
                :class="item.enabled ? 'bg-primary' : 'bg-muted'"
                @click="item.enabled = !item.enabled"
              >
                <span
                  class="absolute top-0.5 h-5 w-5 rounded-full bg-background shadow-sm transition-all"
                  :class="item.enabled ? 'left-[22px]' : 'left-0.5'"
                />
              </button>
            </div>
          </div>
        </admin-card>

        <admin-card
          title="Безопасность"
          description="Пароль администратора"
        >
          <div class="flex flex-col gap-3">
            <label class="flex flex-col gap-1.5">
              <span class="text-xs font-semibold text-muted-foreground">Новый пароль</span>
              <app-input
                v-model="password"
                type="password"
                leading-icon="key"
                placeholder="Минимум 8 символов"
              />
            </label>

            <app-button
              size="sm-block"
              :disabled="password.length < 8"
            >
              <app-icon
                name="shield"
                :size="16"
              />
              Изменить пароль
            </app-button>

            <p class="text-xs text-muted-foreground">
              После смены пароля все активные сессии будут завершены.
            </p>
          </div>
        </admin-card>
      </div>
    </div>
  </div>
</template>
