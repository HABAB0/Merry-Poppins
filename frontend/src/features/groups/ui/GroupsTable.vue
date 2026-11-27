<script setup lang="ts">
import { ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import { useDebounceFn } from '@vueuse/core'
import { AppButton, AppIcon, AppInput, type Group } from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { AdminCard } from '@/widgets/admin-shell'
import { formatDate, groupKidsCount } from '../model/format'

interface Props {
  groups: Group[]
  initialSearch?: string
}

const props = defineProps<Props>()

const emit = defineEmits<{
  view: [group: Group]
  edit: [group: Group]
  delete: [group: Group]
}>()

const search = ref(props.initialSearch ?? '')

const runSearch = useDebounceFn((value: string): void => {
  router.get(
    AdminRoutes.groups,
    { search: value },
    {
      preserveState: true,
      preserveScroll: true,
      replace: true,
      only: ['groups', 'filters'],
    },
  )
}, 300)

watch(search, (value) => {
  runSearch(value)
})
</script>

<template>
  <admin-card
    title="Список групп"
    description="Группы детского сада и количество детей"
    :padded="false"
  >
    <template #actions>
      <div class="w-full sm:w-[260px]">
        <app-input
          v-model="search"
          size="sm"
          leading-icon="search"
          placeholder="Поиск группы..."
        />
      </div>
    </template>

    <div class="overflow-x-auto">
      <div class="w-full min-w-[720px] text-left text-sm">
        <div class="grid grid-cols-4 items-center text-[11px] uppercase tracking-wider text-muted-foreground">
          <div class="min-w-0 px-5 py-3 font-bold">
            Группа
          </div>
          <div class="min-w-0 px-5 py-3 font-bold">
            Дети
          </div>
          <div class="min-w-0 px-5 py-3 font-bold">
            Создана
          </div>
          <div class="min-w-0 px-5 py-3 text-right font-bold">
            Действия
          </div>
        </div>

        <div
          v-for="group in groups"
          :key="group.id"
          class="grid grid-cols-4 items-center border-t border-border"
        >
          <div class="min-w-0 px-5 py-3">
            <p class="truncate font-semibold text-foreground">
              {{ group.name }}
            </p>
          </div>
          <div class="min-w-0 px-5 py-3 text-muted-foreground">
            {{ groupKidsCount(group) }}
          </div>
          <div class="min-w-0 px-5 py-3 text-muted-foreground">
            {{ formatDate(group.created_at) }}
          </div>
          <div class="min-w-0 px-5 py-3">
            <div class="flex items-center justify-end gap-1">
              <app-button
                variant="ghost"
                size="icon-sm"
                aria-label="Открыть группу"
                @click="emit('view', group)"
              >
                <app-icon
                  name="chevron-right"
                  :size="16"
                />
              </app-button>
              <app-button
                variant="ghost"
                size="icon-sm"
                aria-label="Редактировать группу"
                @click="emit('edit', group)"
              >
                <app-icon
                  name="pencil"
                  :size="16"
                />
              </app-button>
              <app-button
                variant="ghost"
                size="icon-sm"
                aria-label="Удалить группу"
                @click="emit('delete', group)"
              >
                <app-icon
                  name="trash-2"
                  :size="16"
                />
              </app-button>
            </div>
          </div>
        </div>

        <p
          v-if="!groups.length"
          class="px-5 py-6 text-center text-sm text-muted-foreground"
        >
          Группы не найдены
        </p>
      </div>
    </div>
  </admin-card>
</template>
