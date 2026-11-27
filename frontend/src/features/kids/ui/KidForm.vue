<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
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
import type { KidForm as KidFormData } from '../model/types'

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

const form = useForm<KidFormData>({
  group_id: props.kid?.group_id != null ? String(props.kid.group_id) : null,
  pricing_plans_id:
    props.kid?.pricing_plans_id != null ? String(props.kid.pricing_plans_id) : null,
  name: props.kid?.name ?? '',
  surname: props.kid?.surname ?? '',
  patronymic: props.kid?.patronymic ?? '',
  birth_date: props.kid?.birth_date ?? '',
  user_ids: props.kid?.users?.map((user) => user.id) ?? [],
})

const submit = (): void => {
  const options = {
    preserveScroll: true,
    onSuccess: () => emit('saved'),
  }

  if (props.kid) {
    form.put(`${AdminRoutes.kids}/${props.kid.id}`, options)
    return
  }

  form.post(AdminRoutes.kids, options)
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
        for="kid-name"
      >
        Имя
      </label>
      <app-input
        id="kid-name"
        v-model="form.name"
        size="sm"
        :error="form.errors.name"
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
        v-model="form.surname"
        size="sm"
        :error="form.errors.surname"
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
        v-model="form.patronymic"
        size="sm"
        :error="form.errors.patronymic"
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
        :value="form.birth_date"
        :class="inputVariants({ size: 'sm', error: !!form.errors.birth_date })"
        type="date"
        @input="form.birth_date = ($event.target as HTMLInputElement).value"
      >
      <p
        v-if="form.errors.birth_date"
        class="mt-1 text-xs text-destructive"
      >
        {{ form.errors.birth_date }}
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
        :value="form.group_id ?? ''"
        :class="inputVariants({ size: 'sm', error: !!form.errors.group_id })"
        @change="form.group_id = ($event.target as HTMLSelectElement).value || null"
      >
        <option value="">
          Без группы
        </option>
        <option
          v-for="group in groups"
          :key="group.id"
          :value="group.id"
        >
          {{ group.name }}
        </option>
      </select>
      <p
        v-if="form.errors.group_id"
        class="mt-1 text-xs text-destructive"
      >
        {{ form.errors.group_id }}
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
        :value="form.pricing_plans_id ?? ''"
        :class="inputVariants({ size: 'sm', error: !!form.errors.pricing_plans_id })"
        @change="
          form.pricing_plans_id = ($event.target as HTMLSelectElement).value || null
        "
      >
        <option value="">
          Без тарифа
        </option>
        <option
          v-for="plan in pricingPlans"
          :key="plan.id"
          :value="plan.id"
        >
          {{ plan.name }}
        </option>
      </select>
      <p
        v-if="form.errors.pricing_plans_id"
        class="mt-1 text-xs text-destructive"
      >
        {{ form.errors.pricing_plans_id }}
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
        v-model="form.user_ids"
        multiple
        :class="[
          inputVariants({ size: 'sm', error: !!form.errors.user_ids }),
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
        v-if="form.errors.user_ids"
        class="mt-1 text-xs text-destructive"
      >
        {{ form.errors.user_ids }}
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
