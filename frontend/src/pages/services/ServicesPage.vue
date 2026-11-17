<script setup lang="ts">
import {AppButton, AppIcon} from "@/shared";
import HeroSection from "@/widgets/services-page/hero/ui/HeroSection.vue";

const additionalServices = [
  {
    title: 'Логопед',
    price: '2 000 ₽/занятие',
    isFree: false,
    emoji: '🗣️',
    image: 'https://images.unsplash.com/photo-1596464716127-f2a82984de30?w=560&h=380&fit=crop&auto=format',
    description: 'Профессиональные услуги логопеда для детей, которые нуждаются в коррекции речевых нарушений.',
    features: ['Индивидуальные занятия', 'Коррекция речевых нарушений', 'Развитие речи', 'Игровая методика']
  },
  {
    title: 'Хореография',
    price: 'Бесплатно',
    isFree: true,
    emoji: '💃',
    image: 'https://images.unsplash.com/photo-1547153760-18fc86324498?w=560&h=380&fit=crop&auto=format',
    description: 'Предлагаем увлекательные занятия по хореографии, которые помогут детям развить физическую активность.',
    features: ['Разные возрастные группы', 'Разнообразные стили танца', 'Развитие физических навыков', 'Творческое самовыражение']
  },
  {
    title: 'Рисование песком',
    price: '600 ₽/занятие',
    isFree: false,
    emoji: '🏖️',
    image: 'https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?w=560&h=380&fit=crop&auto=format',
    description: 'Уникальные занятия по рисованию песком, которые развивают мелкую моторику и сенсорное восприятие.',
    features: ['Интерактивные занятия', 'Развитие мелкой моторики', 'Сенсорное восприятие', 'Творческое самовыражение']
  },
  {
    title: 'Изучение языков',
    price: '600 ₽/занятие',
    isFree: false,
    emoji: '🌍',
    image: 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=560&h=380&fit=crop&auto=format',
    description: 'Увлекательная программа по изучению языков, которая поможет вашим детям погрузиться в языковую среду.',
    features: ['Игровое обучение', 'Многоязычная среда', 'Занятия с носителями языка', 'Развитие фонетики']
  }
]

const handleSubmit = () => {
  console.log('Form submitted')
}
</script>

<template>
  <hero-section />
    <section class="py-20 bg-background">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-2 gap-6 max-w-3xl mx-auto">

          <div v-reveal class="relative rounded-3xl p-8 lg:p-10 border-2 border-primary shadow-xl shadow-primary/20 bg-background transition-all duration-300">
            <div class="absolute -top-4 left-8 bg-primary text-background text-xs font-bold px-5 py-2 rounded-full shadow">
              Популярный выбор
            </div>
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-6 bg-primary text-background">
              <app-icon name="clock" class="w-8 h-8" />
            </div>
            <h3 class="text-2xl font-second font-black text-foreground mb-1">Полный день</h3>
            <p class="text-sm text-muted-foreground mb-5">07:00 – 19:00</p>
            <div class="text-4xl font-second font-black text-primary mb-1">от 11 000 ₽</div>
            <p class="text-sm text-muted-foreground mb-8">в месяц</p>

            <ul class="space-y-3 mb-10">
              <li v-for="item in ['5-разовое сбалансированное питание', 'Все базовые занятия', 'Ежедневные прогулки', 'Хореография включена', 'Развивающие игры']" :key="item" class="flex items-center gap-3 text-sm text-foreground">
                <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 bg-primary">
                  <app-icon name="check" class="w-3 h-3 text-background" />
                </div>
                {{ item }}
              </li>
            </ul>

            <app-button variant="primary" size="md-block">Записаться</app-button>
          </div>

          <div v-reveal="{ delay: 100 }" class="relative rounded-3xl p-8 lg:p-10 border-2 border-border bg-background hover:border-primary hover:shadow-lg transition-all duration-300">
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-6 bg-muted text-primary">
              <app-icon name="sun" class="w-8 h-8" />
            </div>
            <h3 class="text-2xl font-second font-black text-foreground mb-1">Сокращённый день</h3>
            <p class="text-sm text-muted-foreground mb-5">07:00 – 13:00</p>
            <div class="text-4xl font-second font-black text-secondary mb-1">от 7 000 ₽</div>
            <p class="text-sm text-muted-foreground mb-8">в месяц</p>

            <ul class="space-y-3 mb-10">
              <li v-for="item in ['Завтрак и обед', '2 основных занятия', 'Утренняя прогулка', 'Развивающие игры']" :key="item" class="flex items-center gap-3 text-sm text-foreground">
                <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 bg-muted">
                  <app-icon name="check" class="w-3 h-3 text-primary" />
                </div>
                {{ item }}
              </li>
            </ul>

            <app-button variant="outline" size="md-block">Записаться</app-button>
          </div>

        </div>
      </div>
    </section>

    <section class="py-6 bg-muted">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div v-reveal class="relative rounded-3xl overflow-hidden shadow-xl min-h-[260px]">
          <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=1200&h=400&fit=crop&auto=format" alt="Изучение языков" class="absolute inset-0 w-full h-full object-cover">
          <div class="absolute inset-0 bg-gradient-to-r from-secondary/90 via-secondary/70 to-transparent"></div>
          <div class="relative z-10 p-10 lg:p-14 max-w-lg">
            <div class="inline-flex items-center gap-2 bg-background/20 text-background px-3 py-1.5 rounded-full text-xs font-semibold mb-4 backdrop-blur-sm">
              🌍 Дополнительная программа
            </div>
            <h2 class="text-3xl lg:text-4xl font-second font-black text-background mb-4">Изучение языков</h2>
            <p class="text-background/80 mb-6 text-sm leading-relaxed">
              Погружение в языковую среду с носителями. Игровой метод, подходящий для детей от 2 лет.
            </p>
            <app-button variant="secondary" class="bg-background text-secondary hover:bg-muted border-transparent">
              Записаться
              <app-icon name="arrow-right" class="w-4 h-4" />
            </app-button>
          </div>
        </div>
      </div>
    </section>

    <section class="py-20 lg:py-28 bg-background">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div v-reveal class="text-center mb-14">
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-second font-black text-foreground mb-4">
            Дополнительные <span class="text-primary">услуги</span>
          </h2>
          <p class="text-muted-foreground max-w-xl mx-auto">
            Специальные занятия, которые помогут раскрыть таланты и способности вашего ребёнка
          </p>
        </div>

        <div class="grid sm:grid-cols-2 gap-6 lg:gap-8">
          <div v-for="(service, index) in additionalServices" :key="index" v-reveal="{ delay: index * 100 }" class="rounded-3xl overflow-hidden border border-border bg-background hover:shadow-lg hover:shadow-primary/20 transition-all duration-300" :class="{ 'sm:mt-8': index % 2 !== 0 }">
            <div class="relative overflow-hidden" style="aspect-ratio: 16 / 7;">
              <img :src="service.image" :alt="service.title" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
              <div v-if="service.isFree" class="absolute top-4 right-4 bg-success text-background text-xs font-bold px-3 py-1.5 rounded-full">
                Включено в пакет
              </div>
              <div class="absolute bottom-4 left-4 text-4xl">{{ service.emoji }}</div>
            </div>

            <div class="p-6 lg:p-8">
              <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2 mb-3">
                <h3 class="text-xl font-second font-black text-foreground">{{ service.title }}</h3>
                <div class="flex-shrink-0">
                  <span :class="service.isFree ? 'text-success bg-success/10' : 'text-primary bg-primary/10'" class="text-sm font-bold px-3 py-1 rounded-full">
                    {{ service.price }}
                  </span>
                </div>
              </div>

              <p class="text-sm text-muted-foreground leading-relaxed mb-5">{{ service.description }}</p>

              <ul class="grid grid-cols-2 gap-2 mb-6">
                <li v-for="(feature, fIndex) in service.features" :key="fIndex" class="flex items-start gap-2 text-xs text-foreground">
                  <div class="w-4 h-4 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <app-icon name="check" class="w-2.5 h-2.5 text-primary" />
                  </div>
                  {{ feature }}
                </li>
              </ul>

              <app-button variant="primary" size="sm-block">Записаться</app-button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="services-contact" class="py-20 lg:py-28 bg-muted">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">

          <div v-reveal="{ direction: 'left' }" class="flex flex-col gap-6">
            <div class="inline-flex items-center gap-2 bg-primary/10 text-primary px-4 py-2 rounded-full text-sm font-semibold w-fit">
              📋 Записаться
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-second font-black text-foreground leading-tight">
              Хотите узнать больше о <span class="text-primary">наших услугах?</span>
            </h2>
            <p class="text-muted-foreground leading-relaxed">
              Оставьте заявку — наш специалист расскажет подробнее о каждой программе и поможет выбрать подходящий формат для вашего ребёнка.
            </p>

            <div class="flex flex-col gap-4">
              <div class="flex items-center gap-4 p-4 bg-background rounded-2xl border border-border">
                <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
                  <app-icon name="phone" class="w-5 h-5" />
                </div>
                <div>
                  <div class="text-xs text-muted-foreground">Телефон</div>
                  <a href="tel:+78049044545" class="text-sm font-semibold text-foreground hover:text-primary transition-colors">8 904 904 4545</a>
                </div>
              </div>

              <div class="flex items-center gap-4 p-4 bg-background rounded-2xl border border-border">
                <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
                  <app-icon name="mail" class="w-6 h-5" />
                </div>
                <div>
                  <div class="text-xs text-muted-foreground">Email</div>
                  <a href="mailto:meriPopins@mail.ru" class="text-sm font-semibold text-foreground hover:text-primary transition-colors">meriPopins@mail.ru</a>
                </div>
              </div>

              <div class="flex items-center gap-4 p-4 bg-background rounded-2xl border border-border">
                <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
                  <app-icon name="map" class="w-5 h-5" />
                </div>
                <div>
                  <div class="text-xs text-muted-foreground">Адрес</div>
                  <div class="text-sm font-semibold text-foreground">ул. Никитина, 56</div>
                </div>
              </div>
            </div>
          </div>

          <div v-reveal="{ direction: 'right', delay: 100 }" class="bg-background rounded-3xl border-2 border-border shadow-lg p-8 lg:p-10">
            <h3 class="text-2xl font-second font-black text-foreground mb-2">Оставьте заявку</h3>
            <p class="text-sm text-muted-foreground mb-8">Расскажем обо всех программах подробно</p>

            <form class="flex flex-col gap-4" @submit.prevent="handleSubmit">
              <div class="flex flex-col gap-2">
                <label class="text-sm font-semibold text-foreground">Ваше имя</label>
                <input type="text" placeholder="Например: Анна Иванова" required class="w-full px-4 py-3.5 rounded-xl border-2 border-border bg-background text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary transition-colors duration-200 text-sm">
              </div>

              <div class="flex flex-col gap-2">
                <label class="text-sm font-semibold text-foreground">Телефон</label>
                <input type="tel" placeholder="+7 (000) 000-00-00" required class="w-full px-4 py-3.5 rounded-xl border-2 border-border bg-background text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary transition-colors duration-200 text-sm">
              </div>

              <div class="flex flex-col gap-2">
                <label class="text-sm font-semibold text-foreground">Интересующая услуга</label>
                <select class="w-full px-4 py-3.5 rounded-xl border-2 border-border bg-background text-foreground focus:outline-none focus:border-primary transition-colors duration-200 text-sm appearance-none cursor-pointer">
                  <option value="">Выберите услугу</option>
                  <option>Полный день</option>
                  <option>Сокращённый день</option>
                  <option>Логопед</option>
                  <option>Хореография</option>
                  <option>Рисование песком</option>
                  <option>Изучение языков</option>
                </select>
              </div>

              <app-button type="submit" variant="primary" size="md-block">
                Отправить заявку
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
