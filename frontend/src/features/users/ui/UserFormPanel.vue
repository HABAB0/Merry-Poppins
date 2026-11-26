<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { AppButton, AppInput, inputVariants, type Role, type User } from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { roleLabel } from '../model/format'
import type { UserForm } from '../model/types'
import UserPanel from './UserPanel.vue'

interface Props {
  roles: Role[]
  user?: User | null
}

const props = defineProps<Props>()

const emit = defineEmits<{ close: [] }>()

const form = useForm<UserForm>({
  role_id: props.user?.role_id ?? '',
  name: props.user?.name ?? '',
  surname: props.user?.surname ?? '',
  patronymic: props.user?.patronymic ?? '',
  login: props.user?.login ?? '',
  email: props.user?.email ?? '',
  password: '',
})

const submit = (): void => {
  form.transform((data) => {
    const payload: Record<string, string> = { ...data }
    if (props.user && !payload.password) delete payload.password
    return payload
  })

  const options = {
    preserveScroll: true,
    onSuccess: () => emit('close'),
  }

  if (props.user) {
    form.put(`${AdminRoutes.users}/${props.user.id}`, options)
    return
  }

  form.post(AdminRoutes.users, options)
}
</script>

<template>
  <user-panel
    :title="user ? 'Редактирование пользователя' : 'Новый пользователь'"
    description="Заполните данные и сохраните изменения"
    @close="emit('close')"
  >
    <form
      class="grid gap-4 sm:grid-cols-2"
      @submit.prevent="submit"
    >
      <div>
        <label
          class="mb-1 block text-xs font-semibold text-foreground"
          for="user-role"
        >
          Роль
        </label>
        <select
          id="user-role"
          :value="form.role_id"
          :class="inputVariants({ size: 'sm', error: !!form.errors.role_id })"
          @change="form.role_id = ($event.target as HTMLSelectElement).value"
        >
          <option
            value=""
            disabled
          >
            Выберите роль
          </option>
          <option
            v-for="role in roles"
            :key="role.id"
            :value="role.id"
          >
            {{ roleLabel(role) }}
          </option>
        </select>
        <p
          v-if="form.errors.role_id"
          class="mt-1 text-xs text-destructive"
        >
          {{ form.errors.role_id }}
        </p>
      </div>

      <div>
        <label
          class="mb-1 block text-xs font-semibold text-foreground"
          for="user-login"
        >
          Логин
        </label>
        <app-input
          id="user-login"
          v-model="form.login"
          size="sm"
          :error="form.errors.login"
          placeholder="Логин"
        />
      </div>

      <div>
        <label
          class="mb-1 block text-xs font-semibold text-foreground"
          for="user-name"
        >
          Имя
        </label>
        <app-input
          id="user-name"
          v-model="form.name"
          size="sm"
          :error="form.errors.name"
          placeholder="Имя"
        />
      </div>

      <div>
        <label
          class="mb-1 block text-xs font-semibold text-foreground"
          for="user-surname"
        >
          Фамилия
        </label>
        <app-input
          id="user-surname"
          v-model="form.surname"
          size="sm"
          :error="form.errors.surname"
          placeholder="Фамилия"
        />
      </div>

      <div>
        <label
          class="mb-1 block text-xs font-semibold text-foreground"
          for="user-patronymic"
        >
          Отчество
        </label>
        <app-input
          id="user-patronymic"
          v-model="form.patronymic"
          size="sm"
          :error="form.errors.patronymic"
          placeholder="Необязательно"
        />
      </div>

      <div>
        <label
          class="mb-1 block text-xs font-semibold text-foreground"
          for="user-email"
        >
          Email
        </label>
        <app-input
          id="user-email"
          v-model="form.email"
          type="email"
          size="sm"
          :error="form.errors.email"
          placeholder="Необязательно"
        />
      </div>

      <div class="sm:col-span-2">
        <label
          class="mb-1 block text-xs font-semibold text-foreground"
          for="user-password"
        >
          Пароль
        </label>
        <app-input
          id="user-password"
          v-model="form.password"
          type="password"
          size="sm"
          :error="form.errors.password"
          :placeholder="user ? 'Оставьте пустым, чтобы не менять' : 'Пароль'"
        />
      </div>

      <div class="flex flex-wrap gap-2 sm:col-span-2">
        <app-button
          type="submit"
          size="sm"
          :disabled="form.processing"
        >
          Сохранить
        </app-button>
        <app-button
          type="button"
          variant="outline"
          size="sm"
          @click="emit('close')"
        >
          Отмена
        </app-button>
      </div>
    </form>
  </user-panel>
</template>
