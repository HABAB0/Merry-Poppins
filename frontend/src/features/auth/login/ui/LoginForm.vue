<script setup lang="ts">
import { ref } from 'vue'
import { AppButton, AppIcon, AppInput } from '@/shared'
import { router } from '@inertiajs/vue3'
import { useForm } from 'vee-validate'
import { loginSchema } from '@/features/auth'

const showPassword = ref(false)

const { defineField, handleSubmit, errors, setErrors, isSubmitting } = useForm({
  validationSchema: loginSchema,

  initialValues: {
    login: '',
    password: '',
  },
})

const [login, loginAttrs] = defineField('login')
const [password, passwordAttrs] = defineField('password')

const onSubmit = handleSubmit((values) => {
  router.post('/login', values, {
    onError: (serverErrors) => {
      setErrors(serverErrors)
    },
  })
})
</script>

<template>
  <div
    class="relative rounded-3xl border-2 border-border bg-background p-6 shadow-2xl shadow-orange-200/50 sm:p-10"
  >
    <div class="mb-8">
      <div
        class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-primary text-white shadow-lg shadow-orange-200"
      >
        <app-icon name="profile" :size="26" />
      </div>
      <p class="mb-2 text-sm font-bold uppercase tracking-wider text-secondary">Личный кабинет</p>
      <h2 class="font-second text-3xl font-black text-foreground sm:text-4xl">Вход в аккаунт</h2>
      <p class="mt-2 text-sm text-muted-foreground">
        Введите данные, которые вы получили в детском саду
      </p>
    </div>

    <form class="space-y-5" @submit.prevent="onSubmit">
      <label for="account-login" class="mb-2 block text-sm font-bold text-foreground">
        Логин
        <app-input
          id="account-login"
          v-model="login"
          v-bind="loginAttrs"
          :error="errors.login"
          type="text"
          placeholder="Ваш логин"
          autocomplete="username"
          size="lg"
          leading-icon="profile"
          required
        />
      </label>

      <div>
        <label
          class="mb-2 flex flex-col items-start justify-between gap-1 block text-sm font-bold text-foreground"
          for="account-password"
        >
          Пароль
          <app-input
            id="account-password"
            v-model="password"
            v-bind="passwordAttrs"
            :error="errors.password"
            :type="showPassword ? 'text' : 'password'"
            placeholder="Введите пароль"
            autocomplete="current-password"
            size="lg"
            leading-icon="lock"
            required
          >
            <template #trailing>
              <button
                type="button"
                class="absolute top-1/2 right-3 flex h-9 w-9 -translate-y-1/2 cursor-pointer items-center justify-center rounded-xl text-muted-foreground transition-colors hover:bg-muted hover:text-primary"
                :aria-label="showPassword ? 'Скрыть пароль' : 'Показать пароль'"
                @click="showPassword = !showPassword"
              >
                <app-icon :name="showPassword ? 'eye-off' : 'eye'" :size="18" />
              </button>
            </template>
          </app-input>
          <button
            type="button"
            class="cursor-pointer text-xs font-semibold text-secondary transition-colors hover:text-primary"
          >
            Забыли пароль?
          </button>
        </label>
      </div>
      <app-button :disabled="isSubmitting" type="submit" variant="primary" size="md-block">
        Войти в аккаунт
        <app-icon name="arrow-right" :size="18" />
      </app-button>
    </form>
  </div>
</template>
