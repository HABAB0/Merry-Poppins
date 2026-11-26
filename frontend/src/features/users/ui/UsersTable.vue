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
  useModal,
  type Role,
  type User,
} from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { AdminCard } from '@/widgets/admin-shell'
import { formatDate, fullName, roleLabel } from '../model/format'
import DeleteUserModal from './DeleteUserModal.vue'

interface Props {
  users: User[]
  roles: Role[]
  initialSearch?: string
  initialRoleId?: string
}

const props = defineProps<Props>()

const emit = defineEmits<{
  view: [user: User]
  edit: [user: User]
}>()

const search = ref(props.initialSearch ?? '')
const roleId = ref(props.initialRoleId ?? '')
const pageError = ref('')
const userToDelete = ref<User | null>(null)

const { openModal } = useModal()

const runSearch = useDebounceFn((value: string, role: string): void => {
  pageError.value = ''

  router.get(
    AdminRoutes.users,
    { search: value, role_id: role },
    {
      preserveState: true,
      preserveScroll: true,
      replace: true,
      only: ['users', 'filters'],
    },
  )
}, 300)

watch([search, roleId], ([value, role]) => {
  runSearch(value, role)
})

const requestDelete = (user: User): void => {
  userToDelete.value = user
  openModal('delete-user')
}

const confirmDelete = (): void => {
  const user = userToDelete.value
  if (!user) return

  pageError.value = ''

  router.delete(`${AdminRoutes.users}/${user.id}`, {
    preserveScroll: true,
    onError: () => {
      pageError.value = 'Не удалось удалить пользователя.'
    },
  })

  userToDelete.value = null
}
</script>

<template>
  <admin-card
    title="Список пользователей"
    description="Управление доступом и ролями"
    :padded="false"
  >
    <template #actions>
      <div class="flex w-full flex-col gap-2 sm:flex-row">
        <div class="w-full sm:w-[240px]">
          <app-input
            v-model="search"
            size="sm"
            leading-icon="search"
            placeholder="Поиск пользователя..."
          />
        </div>

        <div class="w-full sm:w-[180px]">
          <select
            v-model="roleId"
            :class="inputVariants({ size: 'sm' })"
            aria-label="Фильтр по роли"
          >
            <option value="">
              Все роли
            </option>
            <option
              v-for="role in roles"
              :key="role.id"
              :value="role.id"
            >
              {{ roleLabel(role) }}
            </option>
          </select>
        </div>
      </div>
    </template>

    <p
      v-if="pageError"
      class="mb-4 rounded-xl border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive"
    >
      {{ pageError }}
    </p>

    <div class="overflow-x-auto">
      <div class="w-full min-w-[820px] text-left text-sm">
        <div>
          <div
            class="grid grid-cols-5 items-center text-[11px] uppercase tracking-wider text-muted-foreground"
          >
            <div class="min-w-0 px-5 py-3 font-bold">
              Пользователь
            </div>
            <div class="min-w-0 px-5 py-3 font-bold">
              Роль
            </div>
            <div class="min-w-0 px-5 py-3 font-bold">
              Логин
            </div>
            <div class="min-w-0 px-5 py-3 font-bold">
              Регистрация
            </div>
            <div class="min-w-0 px-5 py-3 text-right font-bold">
              Действия
            </div>
          </div>
        </div>

        <div>
          <div
            v-for="user in users"
            :key="user.id"
            class="grid grid-cols-5 items-center border-t border-border"
          >
            <div class="min-w-0 px-5 py-3">
              <div class="flex min-w-0 flex-col gap-0.5">
                <p class="truncate font-semibold text-foreground">
                  {{ fullName(user) }}
                </p>
                <p class="truncate text-xs text-muted-foreground">
                  {{ user.email ?? '—' }}
                </p>
              </div>
            </div>
            <div class="min-w-0 px-5 py-3">
              <app-badge variant="neutral">
                {{ roleLabel(user.role) }}
              </app-badge>
            </div>
            <div class="min-w-0 px-5 py-3 text-muted-foreground">
              {{ user.login }}
            </div>
            <div class="min-w-0 px-5 py-3 text-muted-foreground">
              {{ formatDate(user.created_at) }}
            </div>
            <div class="min-w-0 px-5 py-3">
              <div class="flex items-center justify-end gap-1">
                <app-button
                  variant="ghost"
                  size="icon-sm"
                  aria-label="Просмотр"
                  @click="emit('view', user)"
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
                  @click="emit('edit', user)"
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
                  @click="requestDelete(user)"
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
    </div>

    <div class="flex flex-col gap-2 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
      <p class="text-xs text-muted-foreground">
        Показано {{ users.length }} пользователей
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

  <delete-user-modal
    v-if="userToDelete"
    :user="userToDelete"
    @confirm="confirmDelete"
    @cancel="userToDelete = null"
  />
</template>
