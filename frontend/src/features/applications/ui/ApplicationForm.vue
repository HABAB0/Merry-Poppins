<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import {
  AppButton,
  AppInput,
  inputVariants,
  type Application,
  type ApplicationStatus,
} from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { applicationStatusValue, statusLabel } from '../model/format'
import type { ApplicationForm as ApplicationFormData } from '../model/types'

interface Props {
  statuses: ApplicationStatus[]
  application?: Application | null
}

const props = defineProps<Props>()

const emit = defineEmits<{
  saved: []
  cancel: []
}>()

const form = useForm<ApplicationFormData>({
  name: props.application?.name ?? '',
  phone: props.application?.phone ?? '',
  comment: props.application?.comment ?? '',
  status: applicationStatusValue(props.application?.status ?? 'new'),
})

const submit = (): void => {
  const options = {
    preserveScroll: true,
    onSuccess: () => emit('saved'),
  }

  if (props.application) {
    form.put(`${AdminRoutes.applications}/${props.application.id}`, options)
    return
  }

  form.post(AdminRoutes.applications, options)
}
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
        v-model="form.name"
        size="sm"
        :error="form.errors.name"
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
        v-model="form.phone"
        size="sm"
        :error="form.errors.phone"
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
        :value="form.status"
        :class="inputVariants({ size: 'sm', error: !!form.errors.status })"
        @change="form.status = applicationStatusValue(($event.target as HTMLSelectElement).value)"
      >
        <option
          v-for="status in statuses"
          :key="status.id"
          :value="applicationStatusValue(status.name)"
        >
          {{ statusLabel(status.name) }}
        </option>
      </select>
      <p
        v-if="form.errors.status"
        class="mt-1 text-xs text-destructive"
      >
        {{ form.errors.status }}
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
        v-model="form.comment"
        :class="[
          inputVariants({ size: 'sm', error: !!form.errors.comment }),
          'h-auto min-h-32 py-2',
        ]"
        placeholder="Комментарий к заявке"
      />
      <p
        v-if="form.errors.comment"
        class="mt-1 text-xs text-destructive"
      >
        {{ form.errors.comment }}
      </p>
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
        @click="emit('cancel')"
      >
        Отмена
      </app-button>
    </div>
  </form>
</template>
