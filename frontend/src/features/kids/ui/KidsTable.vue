<script setup lang="ts">
import { ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import { useDebounceFn } from '@vueuse/core'
import {
  AppBadge,
  AppButton,
  AppIcon,
  AppInput,
  inputVariants,
  type Group,
  type Kid,
} from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { AdminCard } from '@/widgets/admin-shell'
import {
  ageLabel,
  formatDate,
  fullName,
  groupName,
  parentNames,
  planName,
} from '../model/format'

interface Props {
  kids: Kid[]
  groups: Group[]
  initialSearch?: string
  initialGroupId?: string
}

const props = defineProps<Props>()

const emit = defineEmits<{
  view: [kid: Kid]
  edit: [kid: Kid]
  delete: [kid: Kid]
}>()

const search = ref(props.initialSearch ?? '')
const groupId = ref(props.initialGroupId ?? '')

const runSearch = useDebounceFn((value: string, group: string): void => {
  router.get(
    AdminRoutes.kids,
    { search: value, group_id: group },
    {
      preserveState: true,
      preserveScroll: true,
      replace: true,
      only: ['kids', 'filters'],
    },
  )
}, 300)

watch([search, groupId], ([value, group]) => {
  runSearch(value, group)
})
</script>

<template>
  <admin-card
    title="Воспитанники"
    description="Список детей детского сада"
    :padded="false"
  >
    <template #actions>
      <div class="flex w-full flex-col gap-2 sm:flex-row">
        <div class="w-full sm:w-[240px]">
          <app-input
            v-model="search"
            size="sm"
            leading-icon="search"
            placeholder="Поиск ребёнка..."
          />
        </div>
        <div class="w-full sm:w-[180px]">
          <select
            v-model="groupId"
            :class="inputVariants({ size: 'sm' })"
            aria-label="Фильтр по группе"
          >
            <option value="">
              Все группы
            </option>
            <option
              v-for="group in groups"
              :key="group.id"
              :value="group.id"
            >
              {{ group.name }}
            </option>
          </select>
        </div>
      </div>
    </template>

    <div class="overflow-x-auto">
      <div class="w-full min-w-[900px] text-left text-sm">
        <div class="grid grid-cols-6 items-center text-[11px] uppercase tracking-wider text-muted-foreground">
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
            Тариф
          </div>
          <div class="min-w-0 px-5 py-3 text-right font-bold">
            Действия
          </div>
        </div>

        <div
          v-for="kid in kids"
          :key="kid.id"
          class="grid grid-cols-6 items-center border-t border-border"
        >
          <div class="min-w-0 px-5 py-3">
            <div class="flex min-w-0 flex-col gap-0.5">
              <p class="truncate font-semibold text-foreground">
                {{ fullName(kid) }}
              </p>
              <p class="truncate text-xs text-muted-foreground">
                {{ formatDate(kid.birth_date) }}
              </p>
            </div>
          </div>
          <div class="min-w-0 px-5 py-3 text-muted-foreground">
            {{ ageLabel(kid.birth_date) }}
          </div>
          <div class="min-w-0 px-5 py-3">
            <app-badge :variant="kid.group ? 'secondary' : 'neutral'">
              {{ groupName(kid) }}
            </app-badge>
          </div>
          <div class="min-w-0 truncate px-5 py-3 text-muted-foreground">
            {{ parentNames(kid) }}
          </div>
          <div class="min-w-0 px-5 py-3 text-muted-foreground">
            {{ planName(kid) }}
          </div>
          <div class="min-w-0 px-5 py-3">
            <div class="flex items-center justify-end gap-1">
              <app-button
                variant="ghost"
                size="icon-sm"
                aria-label="Открыть ребёнка"
                @click="emit('view', kid)"
              >
                <app-icon
                  name="eye"
                  :size="16"
                />
              </app-button>
              <app-button
                variant="ghost"
                size="icon-sm"
                aria-label="Редактировать"
                @click="emit('edit', kid)"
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
                @click="emit('delete', kid)"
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

    <div class="flex flex-col gap-2 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
      <p class="text-xs text-muted-foreground">
        Показано {{ kids.length }} детей
      </p>
      <div class="flex items-center gap-2">
        <app-button
          variant="outline"
          size="sm"
          disabled
        >
          Назад
        </app-button>
        <app-button
          variant="outline"
          size="sm"
          disabled
        >
          Вперёд
        </app-button>
      </div>
    </div>
  </admin-card>
</template>
