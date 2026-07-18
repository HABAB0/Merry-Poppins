<script setup lang="ts">
import { ref } from 'vue'
import {AppButton} from "@/shared";

interface AgeOption {
  value: string
  label: string
}

interface ContactForm {
  name: string
  phone: string
  age: string
}

const ageOptions: AgeOption[] = [
  { value: '', label: 'Выберите возраст' },
  { value: '1.5-2', label: '1.5 – 2 года' },
  { value: '2-3', label: '2 – 3 года' },
  { value: '3-4', label: '3 – 4 года' },
  { value: '4-5', label: '4 – 5 лет' },
  { value: '5-6', label: '5 – 6 лет' },
  { value: '6-7', label: '6 – 7 лет' }
]

const form = ref<ContactForm>({
  name: '',
  phone: '',
  age: ''
})

const handleSubmit = () => {
  console.log('Form submitted:', form.value)
}
</script>

<template>
  <section  class="py-28 bg-gray-50">
    <div class="max-w-7xl mx-auto px-8">

      <div class="grid grid-cols-2 gap-16 items-center">

        <div class="flex flex-col gap-6">

          <h2 class="text-5xl font-black text-gray-900 leading-tight">
            Хотите увидеть <span class="text-orange-500">«Мери Поппинс»</span> своими глазами?
          </h2>

          <p class="text-gray-600 leading-relaxed">
            Приходите на бесплатную экскурсию — покажем группы, расскажем о программах и ответим на все вопросы.
          </p>

          <div class="rounded-2xl overflow-hidden shadow-lg border border-gray-200 bg-gray-200 h-64 flex items-center justify-center text-gray-400">
            Фото экскурсии
          </div>
        </div>

        <div class="bg-white rounded-3xl border-2 border-gray-200 shadow-lg p-10 flex flex-col gap-6">

          <div class="flex flex-col gap-2">
            <h3 class="text-2xl font-black text-gray-900">Оставьте заявку</h3>
            <p class="text-sm text-gray-500">Мы свяжемся с вами в течение дня</p>
          </div>

          <form class="flex flex-col gap-4" @submit.prevent="handleSubmit">

            <div class="flex flex-col gap-2">
              <label class="text-sm font-semibold text-gray-900">Ваше имя</label>
              <input
                v-model="form.name"
                type="text"
                placeholder="Например: Анна Иванова"
                required
                class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:border-orange-500 transition-colors duration-200 text-sm"
              >
            </div>

            <div class="flex flex-col gap-2">
              <label class="text-sm font-semibold text-gray-900">Телефон</label>
              <input
                v-model="form.phone"
                type="tel"
                placeholder="+7 (000) 000-00-00"
                required
                class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:border-orange-500 transition-colors duration-200 text-sm"
              >
            </div>

            <div class="flex flex-col gap-2">
              <label class="text-sm font-semibold text-gray-900">Возраст ребёнка</label>
              <select
                v-model="form.age"
                class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 bg-white text-gray-900 focus:outline-none focus:border-orange-500 transition-colors duration-200 text-sm appearance-none cursor-pointer"
              >
                <option
                  v-for="option in ageOptions"
                  :key="option.value"
                  :value="option.value"
                >
                  {{ option.label }}
                </option>
              </select>
            </div>

            <app-button
              type="submit"
              variant="primary"
              size="md-block"
            >
              Записаться на экскурсию
            </app-button>

            <p class="text-xs text-gray-500 text-center">
              Нажимая кнопку, вы соглашаетесь с обработкой персональных данных
            </p>
          </form>
        </div>

      </div>
    </div>
  </section>
</template>
