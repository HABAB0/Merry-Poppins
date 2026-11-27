<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { useForm } from 'vee-validate'
import {
  AppButton,
  AppInput,
  inputVariants,
  type Application,
  type ApplicationStatus,
} from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { applicationStatusValue, statusLabel } from '../model/format'
import { applicationSchema } from '../lib/validation'

interface Props {
  statuses: ApplicationStatus[]
  application?: Application | null
}

const props = defineProps<Props>()

const emit = defineEmits<{
  saved: []
  cancel: []
}>()

const processing = ref(false)

const { defineField, handleSubmit, errors, setErrors } = useForm({
  validationSchema: applicationSchema,
  initialValues: {
    name: props.application?.name ?? '',
    phone: props.application?.phone ?? '',
    comment: props.application?.comment ?? '',
    status: applicationStatusValue(props.application?.status ?? 'new'),
  },
})

const [name, nameAttrs] = defineField('name')
const [phone, phoneAttrs] = defineField('phone')
const [comment, commentAttrs] = defineField('comment')
const [status, statusAttrs] = defineField('status')

const submit = handleSubmit((values) => {
  processing.value = true

  const options = {
    preserveScroll: true,
    onSuccess: () => emit('saved'),
    onError: (serverErrors: Record<string, string>) => setErrors(serverErrors),
    onFinish: () => {
      processing.value = false
    },
  }

  if (props.application) {
    router.put(`${AdminRoutes.applications}/${props.application.id}`, values, options)
    return
  }

  router.post(AdminRoutes.applications, values, options)
})
</script>

<template>
  <form
    class="grid gap-4 sm:grid-cols-2"
    @submit.prevent="submit"
  >
    <div>
      <label
        class="mb-1 block text-xs font-semibold text-foreground"
        for="application-name"
      >
        Родитель
      </label>
      <app-input
        id="application-name"
        v-model="name"
        v-bind="nameAttrs"
        size="sm"
        :error="errors.name"
        placeholder="Имя и фамилия"
      />
    </div>

    <div>
      <label
        class="mb-1 block text-xs font-semibold text-foreground"
        for="application-phone"
      >
        Телефон
      </label>
      <app-input
        id="application-phone"
        v-model="phone"
        v-bind="phoneAttrs"
        size="sm"
        :error="errors.phone"
        placeholder="+7 (999) 000-00-00"
      />
    </div>

    <div>
      <label
        class="mb-1 block text-xs font-semibold text-foreground"
        for="application-status"
      >
        Статус
      </label>
      <select
        id="application-status"
        v-model="status"
        v-bind="statusAttrs"
        :class="inputVariants({ size: 'sm', error: !!errors.status })"
      >
        <option
          v-for="item in statuses"
          :key="item.id"
          :value="applicationStatusValue(item.name)"
        >
          {{ statusLabel(item.name) }}
        </option>
      </select>
      <p
        v-if="errors.status"
        class="mt-1 text-xs text-destructive"
      >
        {{ errors.status }}
      </p>
    </div>

    <div class="sm:col-span-2">
      <label
        class="mb-1 block text-xs font-semibold text-foreground"
        for="application-comment"
      >
        Комментарий
      </label>
      <textarea
        id="application-comment"
        v-model="comment"
        v-bind="commentAttrs"
        :class="[
          inputVariants({ size: 'sm', error: !!errors.comment }),
          'h-auto min-h-32 py-2',
        ]"
        placeholder="Комментарий к заявке"
      />
      <p
        v-if="errors.comment"
        class="mt-1 text-xs text-destructive"
      >
        {{ errors.comment }}
      </p>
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
        @click="emit('cancel')"
      >
        Отмена
      </app-button>
    </div>
  </form>
</template>
