<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { useForm } from 'vee-validate'
import {
  AppButton,
  AppInput,
  inputVariants,
  type Group,
  type Kid,
  type PricingPlan,
  type User,
} from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { userFullName } from '../model/format'
import { kidSchema } from '../lib/validation'

interface Props {
  groups: Group[]
  pricingPlans: PricingPlan[]
  parents: User[]
  kid?: Kid | null
}

const props = defineProps<Props>()

const emit = defineEmits<{
  saved: []
  cancel: []
}>()

const processing = ref(false)

const { defineField, handleSubmit, errors, setErrors } = useForm({
  validationSchema: kidSchema,
  initialValues: {
    group_id: props.kid?.group_id != null ? String(props.kid.group_id) : null,
    pricing_plans_id:
      props.kid?.pricing_plans_id != null ? String(props.kid.pricing_plans_id) : null,
    name: props.kid?.name ?? '',
    surname: props.kid?.surname ?? '',
    patronymic: props.kid?.patronymic ?? '',
    birth_date: props.kid?.birth_date ?? '',
    user_ids: props.kid?.users?.map((user) => user.id) ?? [],
  },
})

const [name, nameAttrs] = defineField('name')
const [surname, surnameAttrs] = defineField('surname')
const [patronymic, patronymicAttrs] = defineField('patronymic')
const [birth_date, birthDateAttrs] = defineField('birth_date')
const [group_id, groupAttrs] = defineField('group_id')
const [pricing_plans_id, pricingPlanAttrs] = defineField('pricing_plans_id')
const [user_ids, userIdsAttrs] = defineField('user_ids')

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

  if (props.kid) {
    router.put(`${AdminRoutes.kids}/${props.kid.id}`, values, options)
    return
  }

  router.post(AdminRoutes.kids, values, options)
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
        for="kid-name"
      >
        Имя
      </label>
      <app-input
        id="kid-name"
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
        for="kid-surname"
      >
        Фамилия
      </label>
      <app-input
        id="kid-surname"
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
        for="kid-patronymic"
      >
        Отчество
      </label>
      <app-input
        id="kid-patronymic"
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
        for="kid-birth-date"
      >
        Дата рождения
      </label>
      <input
        id="kid-birth-date"
        v-model="birth_date"
        v-bind="birthDateAttrs"
        :class="inputVariants({ size: 'sm', error: !!errors.birth_date })"
        type="date"
      >
      <p
        v-if="errors.birth_date"
        class="mt-1 text-xs text-destructive"
      >
        {{ errors.birth_date }}
      </p>
    </div>

    <div>
      <label
        class="mb-1 block text-xs font-semibold text-foreground"
        for="kid-group"
      >
        Группа
      </label>
      <select
        id="kid-group"
        v-model="group_id"
        v-bind="groupAttrs"
        :class="inputVariants({ size: 'sm', error: !!errors.group_id })"
      >
        <option value="">
          Без группы
        </option>
        <option
          v-for="group in groups"
          :key="group.id"
          :value="String(group.id)"
        >
          {{ group.name }}
        </option>
      </select>
      <p
        v-if="errors.group_id"
        class="mt-1 text-xs text-destructive"
      >
        {{ errors.group_id }}
      </p>
    </div>

    <div>
      <label
        class="mb-1 block text-xs font-semibold text-foreground"
        for="kid-plan"
      >
        Тариф
      </label>
      <select
        id="kid-plan"
        v-model="pricing_plans_id"
        v-bind="pricingPlanAttrs"
        :class="inputVariants({ size: 'sm', error: !!errors.pricing_plans_id })"
      >
        <option value="">
          Без тарифа
        </option>
        <option
          v-for="plan in pricingPlans"
          :key="plan.id"
          :value="String(plan.id)"
        >
          {{ plan.name }}
        </option>
      </select>
      <p
        v-if="errors.pricing_plans_id"
        class="mt-1 text-xs text-destructive"
      >
        {{ errors.pricing_plans_id }}
      </p>
    </div>

    <div class="sm:col-span-2">
      <label
        class="mb-1 block text-xs font-semibold text-foreground"
        for="kid-parents"
      >
        Родители
      </label>
      <select
        id="kid-parents"
        v-model="user_ids"
        v-bind="userIdsAttrs"
        multiple
        :class="[
          inputVariants({ size: 'sm', error: !!errors.user_ids }),
          'h-auto min-h-28 py-2',
        ]"
      >
        <option
          v-for="parent in parents"
          :key="parent.id"
          :value="parent.id"
        >
          {{ userFullName(parent) }}
        </option>
      </select>
      <p
        v-if="errors.user_ids"
        class="mt-1 text-xs text-destructive"
      >
        {{ errors.user_ids }}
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
