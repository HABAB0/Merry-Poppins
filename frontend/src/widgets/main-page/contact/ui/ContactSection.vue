<script setup lang="ts">
import { ref } from 'vue'
import { AppButton } from '@/shared'

interface ContactForm {
  name: string
  phone: string
  comment: string
}

const form = ref<ContactForm>({
  name: '',
  phone: '',
  comment: '',
})

const handleSubmit = () => {
  console.log('Form submitted:', form.value)
}
</script>

<template>
  <div id="form" />
  <section id="contactForm" class="py-16 lg:py-28 bg-muted">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-center">
        <div v-reveal="{ direction: 'left' }" class="flex flex-col gap-4 lg:gap-6">
          <h2
            class="text-3xl sm:text-4xl lg:text-6xl font-second font-black text-foreground leading-tight"
          >
            Хотите увидеть <span class="text-primary">«Мери Поппинс»</span> своими глазами?
          </h2>

          <p class="text-foreground/70 leading-relaxed">
            Приходите на бесплатную экскурсию — покажем группы, расскажем о программах и ответим на
            все вопросы.
          </p>

          <img
            class="rounded-2xl object-cover overflow-hidden shadow-lg border border-border bg-border h-48 sm:h-64 flex items-center justify-center text-muted-foreground"
            src="@/assets/images/kids-on-floor.png"
            alt="фото экскурсии"
          />
        </div>

        <div
          v-reveal="{ direction: 'right', delay: 100 }"
          class="bg-background rounded-3xl border-2 border-border shadow-lg p-6 sm:p-8 lg:p-10 flex flex-col gap-4 lg:gap-6"
        >
          <div class="flex flex-col gap-2">
            <h3 class="text-xl sm:text-2xl font-second font-black text-foreground">
              Оставьте заявку
            </h3>
            <p class="text-sm text-muted-foreground">Мы свяжемся с вами в течение дня</p>
          </div>

          <form class="flex flex-col gap-4" @submit.prevent="handleSubmit">
            <label class="flex flex-col gap-2 text-sm font-semibold text-foreground">
              <span>Ваше имя</span>
              <input
                v-model="form.name"
                type="text"
                placeholder="Например: Анна Иванова"
                required
                class="w-full px-4 py-3.5 rounded-xl border-2 border-border bg-background text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary transition-colors duration-200 text-sm"
              />
            </label>

            <label class="flex flex-col gap-2 text-sm font-semibold text-foreground">
              <span>Телефон</span>
              <input
                v-model="form.phone"
                type="tel"
                placeholder="+7 (000) 000-00-00"
                required
                class="w-full px-4 py-3.5 rounded-xl border-2 border-border bg-background text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary transition-colors duration-200 text-sm"
              />
            </label>

            <div class="flex flex-col gap-2">
              <label class="text-sm font-semibold text-foreground">
                <span>Дополнительный комментарий</span>
                <textarea
                  v-model="form.comment"
                  placeholder="Расскажите подробнее о вашем вопросе или пожеланиях."
                  required
                  class="resize-none min-h-30 w-full px-4 py-3.5 rounded-xl border-2 border-border bg-background text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary transition-colors duration-200 text-sm"
                />
              </label>
            </div>

            <app-button type="submit" variant="primary" size="md-block">
              Записаться на экскурсию
            </app-button>

            <p class="text-xs text-muted-foreground text-center">
              Нажимая кнопку, вы соглашаетесь с обработкой персональных данных
            </p>
          </form>
        </div>
      </div>
    </div>
  </section>
</template>
