<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { useForm } from 'vee-validate'
import { AppButton, AppInput, inputVariants, type Worker, type WorkerStatus } from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { workerSchema } from '../lib/validation'
import WorkerPanel from './WorkerPanel.vue'

interface Props {
  statuses: WorkerStatus[]
  worker?: Worker | null
}

const props = defineProps<Props>()
const emit = defineEmits<{ close: [] }>()
const processing = ref(false)

const { defineField, handleSubmit, errors, setErrors } = useForm({
  validationSchema: workerSchema,
  initialValues: {
    status_id: props.worker?.status_id ? String(props.worker.status_id) : '',
    name: props.worker?.name ?? '',
    surname: props.worker?.surname ?? '',
    patronymic: props.worker?.patronymic ?? '',
    experience: props.worker?.experience !== undefined ? String(props.worker.experience) : '0',
    post: props.worker?.post ?? '',
    certificates: props.worker?.certificates ?? '',
  },
})

const [statusId, statusIdAttrs] = defineField('status_id')
const [name, nameAttrs] = defineField('name')
const [surname, surnameAttrs] = defineField('surname')
const [patronymic, patronymicAttrs] = defineField('patronymic')
const [experience, experienceAttrs] = defineField('experience')
const [post, postAttrs] = defineField('post')
const [certificates, certificatesAttrs] = defineField('certificates')

const statusLabel = (status: WorkerStatus): string => {
  const labels: Record<string, string> = { active: 'Работает', vacation: 'В отпуске', inactive: 'Не работает' }
  return labels[status.name] ?? status.name
}

const submit = handleSubmit((values) => {
  processing.value = true

  const payload = {
    ...values,
    status_id: Number(values.status_id),
    experience: Number(values.experience),
  }

  const options = {
    preserveScroll: true,
    onSuccess: () => emit('close'),
    onError: (serverErrors: Record<string, string>) => setErrors(serverErrors),
    onFinish: () => {
      processing.value = false
    },
  }

  if (props.worker) {
    router.put(`${AdminRoutes.staff}/${props.worker.id}`, payload, options)
    return
  }

  router.post(AdminRoutes.staff, payload, options)
})
</script>

<template>
  <worker-panel
    :title="worker ? 'Редактирование сотрудника' : 'Новый сотрудник'"
    description="Заполните данные сотрудника"
    @close="emit('close')"
  >
    <form
      class="grid gap-4 sm:grid-cols-2"
      @submit.prevent="submit"
    >
      <div>
        <label class="mb-1 block text-xs font-semibold text-foreground" for="worker-surname">Фамилия</label>
        <app-input id="worker-surname" v-model="surname" v-bind="surnameAttrs" size="sm" :error="errors.surname" placeholder="Фамилия" />
      </div>

      <div>
        <label class="mb-1 block text-xs font-semibold text-foreground" for="worker-name">Имя</label>
        <app-input id="worker-name" v-model="name" v-bind="nameAttrs" size="sm" :error="errors.name" placeholder="Имя" />
      </div>

      <div>
        <label class="mb-1 block text-xs font-semibold text-foreground" for="worker-patronymic">Отчество</label>
        <app-input id="worker-patronymic" v-model="patronymic" v-bind="patronymicAttrs" size="sm" :error="errors.patronymic" placeholder="Необязательно" />
      </div>

      <div>
        <label class="mb-1 block text-xs font-semibold text-foreground" for="worker-post">Должность</label>
        <app-input id="worker-post" v-model="post" v-bind="postAttrs" size="sm" :error="errors.post" placeholder="Должность" />
      </div>

      <div>
        <label class="mb-1 block text-xs font-semibold text-foreground" for="worker-experience">Стаж (лет)</label>
        <app-input id="worker-experience" v-model="experience" v-bind="experienceAttrs" type="number" min="0" size="sm" :error="errors.experience" placeholder="0" />
      </div>

      <div>
        <label class="mb-1 block text-xs font-semibold text-foreground" for="worker-status">Статус</label>
        <select id="worker-status" v-model="statusId" v-bind="statusIdAttrs" :class="inputVariants({ size: 'sm', error: !!errors.status_id })">
          <option value="" disabled>Выберите статус</option>
          <option v-for="status in statuses" :key="status.id" :value="String(status.id)">
            {{ statusLabel(status) }}
          </option>
        </select>
        <p v-if="errors.status_id" class="mt-1 text-xs text-destructive">{{ errors.status_id }}</p>
      </div>

      <div class="sm:col-span-2">
        <label class="mb-1 block text-xs font-semibold text-foreground" for="worker-certificates">Сертификаты / квалификация</label>
        <textarea
          id="worker-certificates"
          v-model="certificates"
          v-bind="certificatesAttrs"
          rows="3"
          :class="inputVariants({ size: 'sm', error: !!errors.certificates })"
          placeholder="Необязательно"
        />
        <p v-if="errors.certificates" class="mt-1 text-xs text-destructive">{{ errors.certificates }}</p>
      </div>

      <div class="flex flex-wrap gap-2 sm:col-span-2">
        <app-button type="submit" size="sm" :disabled="processing">Сохранить</app-button>
        <app-button type="button" variant="outline" size="sm" @click="emit('close')">Отмена</app-button>
      </div>
    </form>
  </worker-panel>
</template>
