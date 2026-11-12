<script setup lang="ts">
import { ref } from 'vue'
import { AppButton, AppIcon, AppInput } from '@/shared'
import { useLogin } from '@/entities'

const { mutate: login, isLoading, error } = useLogin()

const form = ref({
  login: '',
  password: '',
})

const showPassword = ref(false)

function handleSubmit() {
  login({
    email: form.value.login,
    password: form.value.password,
  })
}
</script>

<template>
  <div
    class="relative rounded-3xl border-2 border-border bg-background p-6 shadow-2xl shadow-orange-200/50 sm:p-10"
  >
    <div class="mb-8">
      <div
        class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-primary text-white shadow-lg shadow-orange-200"
      >
        <app-icon
          name="profile"
          :size="26"
        />
      </div>
      <p class="mb-2 text-sm font-bold uppercase tracking-wider text-secondary">
        Личный кабинет
      </p>
      <h2 class="font-second text-3xl font-black text-foreground sm:text-4xl">
        Вход в аккаунт
      </h2>
      <p class="mt-2 text-sm text-muted-foreground">
        Введите данные, которые вы получили в детском саду
      </p>
    </div>

    <form
      class="space-y-5"
      @submit.prevent="handleSubmit"
    >
      <div>
        <label
          for="account-login"
          class="mb-2 block text-sm font-bold text-foreground"
        >Логин</label>
        <app-input
          id="account-login"
          v-model="form.login"
          type="text"
          placeholder="Ваш логин"
          autocomplete="username"
          size="lg"
          leading-icon="profile"
        />
      </div>

      <div>
        <div class="mb-2 flex items-center justify-between gap-4">
          <label
            for="account-password"
            class="block text-sm font-bold text-foreground"
          >Пароль</label>
          <button
            type="button"
            class="cursor-pointer text-xs font-semibold text-secondary transition-colors hover:text-primary"
          >
            Забыли пароль?
          </button>
        </div>
        <app-input
          id="account-password"
          v-model="form.password"
          :type="showPassword ? 'text' : 'password'"
          placeholder="Введите пароль"
          autocomplete="current-password"
          size="lg"
          leading-icon="lock"
        >
          <template #trailing>
            <button
              type="button"
              class="absolute top-1/2 right-3 flex h-9 w-9 -translate-y-1/2 cursor-pointer items-center justify-center rounded-xl text-muted-foreground transition-colors hover:bg-muted hover:text-primary"
              :aria-label="showPassword ? 'Скрыть пароль' : 'Показать пароль'"
              @click="showPassword = !showPassword"
            >
              <app-icon
                :name="showPassword ? 'eye-off' : 'eye'"
                :size="18"
              />
            </button>
          </template>
        </app-input>
      </div>
      <app-button
        type="submit"
        variant="primary"
        size="md-block"
        :disabled="isLoading"
      >
        Войти в аккаунт
        <app-icon
          name="arrow-right"
          :size="18"
        />
      </app-button>

      <p
        v-if="error"
        class="text-center text-sm font-semibold text-destructive"
      >
        Неверный логин или пароль. Проверьте данные и попробуйте ещё раз.
      </p>
    </form>
  </div>
</template>
