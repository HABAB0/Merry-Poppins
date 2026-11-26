<script setup lang="ts">
import { computed, ref } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { AppButton, AppIcon } from '@/shared'
import { AdminPageHeader } from '@/widgets/admin-shell'
import {
  UserDetailsPanel,
  UserFormPanel,
  UsersStats,
  UsersTable,
  type UserPanelMode,
} from '@/features/users'

interface UsersPageProps extends App.PageProps {
  [key: string]: unknown
  users: App.Models.User[]
  roles: App.Models.Role[]
  filters?: { search: string; role_id: string }
}

const page = usePage<UsersPageProps>()

const users = computed(() => page.props.users)
const roles = computed(() => page.props.roles)

const mode = ref<UserPanelMode>(null)
const selectedUser = ref<App.Models.User | null>(null)

const closePanel = (): void => {
  mode.value = null
  selectedUser.value = null
}

const openCreate = (): void => {
  selectedUser.value = null
  mode.value = 'create'
}

const openEdit = (user: App.Models.User): void => {
  selectedUser.value = user
  mode.value = 'edit'
}

const openShow = (user: App.Models.User): void => {
  selectedUser.value = user
  mode.value = 'show'
}
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Пользователи"
      description="Родители, воспитатели и администраторы платформы"
    >
      <template #actions>
        <app-button
          size="sm"
          @click="openCreate"
        >
          <app-icon
            name="user-plus"
            :size="16"
          />
          Добавить пользователя
        </app-button>
      </template>
    </admin-page-header>

    <users-stats :users="users" />

    <user-form-panel
      v-if="mode === 'create' || mode === 'edit'"
      :key="selectedUser?.id ?? 'create'"
      :roles="roles"
      :user="mode === 'edit' ? selectedUser : null"
      @close="closePanel"
    />

    <user-details-panel
      v-else-if="mode === 'show' && selectedUser"
      :user="selectedUser"
      @close="closePanel"
    />

    <users-table
      :users="users"
      :roles="roles"
      :initial-search="page.props.filters?.search ?? ''"
      :initial-role-id="page.props.filters?.role_id ?? ''"
      @view="openShow"
      @edit="openEdit"
    />
  </div>
</template>
