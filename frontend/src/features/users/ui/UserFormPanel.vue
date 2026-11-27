<script setup lang="ts">
import { computed, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { useForm } from 'vee-validate'
import { AppButton, AppInput, inputVariants, type Role, type User } from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { roleLabel } from '../model/format'
import { userSchema } from '../lib/validation'
import UserPanel from './UserPanel.vue'

interface Props {
  roles: Role[]
  user?: User | null
}

const props = defineProps<Props>()

const emit = defineEmits<{ close: [] }>()

const processing = ref(false)

const { defineField, handleSubmit, errors, setErrors } = useForm({
  validationSchema: computed(() => userSchema(Boolean(props.user))),
  initialValues: {
    role_id: props.user?.role_id ?? '',
    name: props.user?.name ?? '',
    surname: props.user?.surname ?? '',
    patronymic: props.user?.patronymic ?? '',
    login: props.user?.login ?? '',
    email: props.user?.email ?? '',
    password: '',
  },
})

const [role_id, roleAttrs] = defineField('role_id')
const [login, loginAttrs] = defineField('login')
const [name, nameAttrs] = defineField('name')
const [surname, surnameAttrs] = defineField('surname')
const [patronymic, patronymicAttrs] = defineField('patronymic')
const [email, emailAttrs] = defineField('email')
const [password, passwordAttrs] = defineField('password')

const submit = handleSubmit((values) => {
  const payload: Record<string, string> = { ...values }

  if (props.user && !payload.password) {
    delete payload.password
  }

  processing.value = true

  const options = {
    preserveScroll: true,
    onSuccess: () => emit('close'),
    onError: (serverErrors: Record<string, string>) => setErrors(serverErrors),
    onFinish: () => {
      processing.value = false
    },
  }

  if (props.user) {
    router.put(`${AdminRoutes.users}/${props.user.id}`, payload, options)
    return
  }

  router.post(AdminRoutes.users, payload, options)
})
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
          v-model="role_id"
          v-bind="roleAttrs"
          :class="inputVariants({ size: 'sm', error: !!errors.role_id })"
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
          v-if="errors.role_id"
          class="mt-1 text-xs text-destructive"
        >
          {{ errors.role_id }}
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
          v-model="login"
          v-bind="loginAttrs"
          size="sm"
          :error="errors.login"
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
          v-model="name"
          v-bind="nameAttrs"
          size="sm"
          :error="errors.name"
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
          v-model="surname"
          v-bind="surnameAttrs"
          size="sm"
          :error="errors.surname"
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
          v-model="patronymic"
          v-bind="patronymicAttrs"
          size="sm"
          :error="errors.patronymic"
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
          v-model="email"
          v-bind="emailAttrs"
          type="email"
          size="sm"
          :error="errors.email"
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
          v-model="password"
          v-bind="passwordAttrs"
          type="password"
          size="sm"
          :error="errors.password"
          :placeholder="user ? 'Оставьте пустым, чтобы не менять' : 'Пароль'"
        />
      </div>

      <div class="flex flex-wrap gap-2 sm:col-span-2">
        <app-button
          type="submit"
          size="sm"
          :disabled="processing"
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
