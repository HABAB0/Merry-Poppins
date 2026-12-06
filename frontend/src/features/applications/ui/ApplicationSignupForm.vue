<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { useForm } from 'vee-validate'
import { AppButton, AppInput, inputVariants } from '@/shared'
import { Routes } from '@/shared/lib'
import { applicationSignupSchema } from '../lib/validation'

interface Props {
  submitLabel?: string
  showCancel?: boolean
}

withDefaults(defineProps<Props>(), {
  submitLabel: 'Отправить заявку',
  showCancel: false,
})

const emit = defineEmits<{
  saved: []
  cancel: []
}>()

const processing = ref(false)
const submitted = ref(false)

const { defineField, handleSubmit, errors, setErrors, resetForm } = useForm({
  validationSchema: applicationSignupSchema,
  initialValues: {
    name: '',
    phone: '',
    comment: '',
  },
})

const [name, nameAttrs] = defineField('name')
const [phone, phoneAttrs] = defineField('phone')
const [comment, commentAttrs] = defineField('comment')

const submit = handleSubmit((values) => {
  processing.value = true
  submitted.value = false

  router.post(Routes.applicationSignup, values, {
    preserveScroll: true,
    onSuccess: () => {
      resetForm()
      submitted.value = true
      emit('saved')
    },
    onError: (serverErrors: Record<string, string>) => setErrors(serverErrors),
    onFinish: () => {
      processing.value = false
    },
  })
})
</script>

<template>
  <form
    class="flex flex-col gap-4"
    @submit.prevent="submit"
  >
    <div class="flex flex-col gap-2">
      <label
        class="text-sm font-semibold text-foreground"
        for="application-signup-name"
      >
        Ваше имя
      </label>
      <app-input
        id="application-signup-name"
        v-model="name"
        v-bind="nameAttrs"
        size="lg"
        :error="errors.name"
        placeholder="Например: Анна Иванова"
        autocomplete="name"
      />
    </div>

    <div class="flex flex-col gap-2">
      <label
        class="text-sm font-semibold text-foreground"
        for="application-signup-phone"
      >
        Телефон
      </label>
      <app-input
        id="application-signup-phone"
        v-model="phone"
        v-bind="phoneAttrs"
        type="tel"
        size="lg"
        mask="+7 (###) ###-##-##"
        :error="errors.phone"
        placeholder="+7 (000) 000-00-00"
        autocomplete="tel"
      />
    </div>

    <div class="flex flex-col gap-2">
      <label
        class="text-sm font-semibold text-foreground"
        for="application-signup-comment"
      >
        Дополнительный комментарий
      </label>
      <textarea
        id="application-signup-comment"
        v-model="comment"
        v-bind="commentAttrs"
        :class="[
          inputVariants({ size: 'md', error: !!errors.comment }),
          'min-h-28 resize-none py-3',
        ]"
        placeholder="Расскажите, какой формат или услуга вас интересует"
        @input="submitted = false"
      />
      <p
        v-if="errors.comment"
        class="text-xs text-destructive"
      >
        {{ errors.comment }}
      </p>
    </div>

    <p
      v-if="submitted"
      class="rounded-xl bg-success/10 px-4 py-3 text-sm text-success"
    >
      Спасибо! Заявка отправлена — мы свяжемся с вами в течение дня.
    </p>

    <div class="flex flex-col gap-2">
      <app-button
        type="submit"
        variant="primary"
        size="md-block"
        :disabled="processing"
      >
        {{ submitLabel }}
      </app-button>
      <app-button
        v-if="showCancel"
        type="button"
        variant="outline"
        size="md-block"
        @click="emit('cancel')"
      >
        Отмена
      </app-button>
    </div>

    <p class="text-center text-xs text-muted-foreground">
      Нажимая кнопку, вы соглашаетесь с обработкой персональных данных
    </p>
  </form>
</template>
