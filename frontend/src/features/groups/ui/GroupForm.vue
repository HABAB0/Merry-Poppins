<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { useForm } from 'vee-validate'
import { AppButton, AppInput, type Group } from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { groupSchema } from '../lib/validation'

interface Props {
  group?: Group | null
}

const props = withDefaults(defineProps<Props>(), {
  group: null,
})

const emit = defineEmits<{
  saved: []
  cancel: []
}>()

const processing = ref(false)

const { defineField, handleSubmit, errors, setErrors } = useForm({
  validationSchema: groupSchema,
  initialValues: {
    name: props.group?.name ?? '',
  },
})

const [name, nameAttrs] = defineField('name')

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

  if (props.group) {
    router.put(`${AdminRoutes.groups}/${props.group.id}`, values, options)
    return
  }

  router.post(AdminRoutes.groups, values, options)
})
</script>

<template>
  <form
    class="grid gap-4"
    @submit.prevent="submit"
  >
    <div>
      <label
        class="mb-1 block text-xs font-semibold text-foreground"
        for="group-name"
      >
        Название группы
      </label>
      <app-input
        id="group-name"
        v-model="name"
        v-bind="nameAttrs"
        size="sm"
        :error="errors.name"
        placeholder="Например, Малыши"
      />
    </div>

    <div class="flex flex-wrap gap-2">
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
