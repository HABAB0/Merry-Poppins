<script setup lang="ts">
import type { User } from '@/shared'
import { formatDate, fullName, roleLabel } from '../model/format'
import UserPanel from './UserPanel.vue'

defineProps<{ user: User }>()

const emit = defineEmits<{ close: [] }>()
</script>

<template>
  <user-panel
    title="Пользователь"
    description="Данные пользователя из базы"
    @close="emit('close')"
  >
    <div class="grid gap-4 sm:grid-cols-2">
      <div>
        <p class="text-xs text-muted-foreground">
          Пользователь
        </p>
        <p class="font-semibold text-foreground">
          {{ fullName(user) }}
        </p>
      </div>
      <div>
        <p class="text-xs text-muted-foreground">
          Роль
        </p>
        <p class="font-semibold text-foreground">
          {{ roleLabel(user.role) }}
        </p>
      </div>
      <div>
        <p class="text-xs text-muted-foreground">
          Логин
        </p>
        <p class="font-semibold text-foreground">
          {{ user.login }}
        </p>
      </div>
      <div>
        <p class="text-xs text-muted-foreground">
          Email
        </p>
        <p class="font-semibold text-foreground">
          {{ user.email ?? '—' }}
        </p>
      </div>
      <div>
        <p class="text-xs text-muted-foreground">
          Регистрация
        </p>
        <p class="font-semibold text-foreground">
          {{ formatDate(user.created_at) }}
        </p>
      </div>
      <div>
        <p class="text-xs text-muted-foreground">
          ID
        </p>
        <p class="break-all font-semibold text-foreground">
          {{ user.id }}
        </p>
      </div>
    </div>
  </user-panel>
</template>
