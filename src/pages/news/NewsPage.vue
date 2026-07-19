<script setup lang="ts">
import {AppButton, AppIcon} from "@/shared";

const newsList = [
  {
    category: 'Праздник',
    date: '10 октября 2024',
    readTime: '2 мин чтения',
    title: 'Осенний бал в саду',
    description: 'Яркий праздник с театральными костюмами, танцами и осенними поделками от наших малышей.',
    image: 'https://images.unsplash.com/photo-1560969184-10fe8719e047?w=560&h=380&fit=crop&auto=format'
  },
  {
    category: 'Мероприятие',
    date: '2 ноября 2024',
    readTime: '2 мин чтения',
    title: 'День открытых дверей',
    description: 'Приглашаем родителей познакомиться с нашими воспитателями и посетить занятия вместе с детьми.',
    image: 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=560&h=380&fit=crop&auto=format'
  },
  {
    category: 'Творчество',
    date: '15 ноября 2024',
    readTime: '2 мин чтения',
    title: 'Мастер-класс по лепке из глины',
    description: 'Совместно с приглашённым художником дети создали удивительные скульптуры из натуральной глины.',
    image: 'https://images.unsplash.com/photo-1587654780291-39c9404d746b?w=560&h=380&fit=crop&auto=format'
  },
  {
    category: 'Спорт',
    date: '28 ноября 2024',
    readTime: '3 мин чтения',
    title: 'Спортивный праздник «Зимние старты»',
    description: 'Весёлые эстафеты, прыжки в мешках и перетягивание каната — дети провели яркий спортивный день.',
    image: 'https://images.unsplash.com/photo-1516627145497-ae6968895b74?w=560&h=380&fit=crop&auto=format'
  },
  {
    category: 'Проект',
    date: '5 декабря 2024',
    readTime: '2 мин чтения',
    title: 'Новогодние украшения своими руками',
    description: 'Готовимся к Новому году! Дети мастерят гирлянды, снежинки и игрушки для украшения группы.',
    image: 'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=560&h=380&fit=crop&auto=format'
  }
]
</script>

<template>
  <div class="min-h-screen bg-background text-foreground">

    <section class="relative pt-32 pb-16 overflow-hidden bg-gradient-to-br from-primary/10 via-accent/10 to-secondary/10">
      <div class="absolute inset-0 opacity-15 background"/>
      <div class="absolute top-[8%] right-[6%] w-16 h-16 opacity-50 bg-primary/30 rounded-full"/>
      <div class="absolute left-[3%] bottom-[10%] w-0 h-0 opacity-30 border-l-[22px] border-r-[22px] border-b-[44px] border-l-transparent border-r-transparent border-b-secondary"/>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center gap-4 text-center">
        <div class="inline-flex items-center gap-2 bg-primary/10 text-primary px-4 py-2 rounded-full text-sm font-semibold">
          📰 Жизнь нашего сада
        </div>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-second font-black text-foreground">
          Новости <span class="text-primary">«Мери Поппинс»</span>
        </h1>
        <p class="text-lg text-muted-foreground max-w-xl">
          Следите за событиями, праздниками и проектами нашего детского сада
        </p>
      </div>
    </section>

    <section class="py-12 bg-background">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="group relative rounded-3xl overflow-hidden shadow-xl border border-border cursor-pointer hover:shadow-2xl transition-shadow duration-300">
          <div class="grid lg:grid-cols-2">
            <div class="relative overflow-hidden" style="min-height: 280px;">
              <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=900&h=500&fit=crop&auto=format" alt="Проект «Мир вокруг нас»" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-r from-transparent to-black/10"></div>
              <div class="absolute top-5 left-5">
                <span class="bg-secondary text-background text-xs font-bold px-3 py-1.5 rounded-full">Проект</span>
              </div>
              <div class="absolute bottom-5 left-5 flex items-center gap-3">
                <span class="bg-background/40 text-background text-xs px-3 py-1 rounded-full backdrop-blur-sm">⭐ Главная новость</span>
              </div>
            </div>
            <div class="p-8 lg:p-12 flex flex-col justify-center bg-background">
              <div class="flex items-center gap-3 mb-4">
                <span class="text-xs text-muted-foreground">23 сентября 2024</span>
                <span class="text-muted-foreground">·</span>
                <span class="text-xs text-muted-foreground">3 мин чтения</span>
              </div>
              <h2 class="text-2xl lg:text-3xl font-second font-black text-foreground mb-4 leading-tight group-hover:text-primary transition-colors">
                Проект «Мир вокруг нас»
              </h2>
              <p class="text-sm text-muted-foreground leading-relaxed mb-6 line-clamp-3">
                В октябре 2024 года мы в детском саду «Мери Поппинс» запустили захватывающий проект «Мир вокруг нас». В ходе проекта наши воспитанники отправились в увлекательное путешествие по окружающей природе — изучали растения, насекомых, птиц и явления природы. Дети проводили мини-исследования, рисовали наблюдения и делились открытиями с друзьями.
              </p>
              <app-button variant="ghost" size="sm" class="self-start text-primary hover:text-primary-hover p-0 h-auto">
                Читать полностью
                <app-icon name="arrow-right" class="w-4 h-4" />
              </app-button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-12 lg:py-20 bg-muted">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-2 mb-10">
          <app-button variant="primary" size="sm" class="rounded-full">Все</app-button>
          <app-button variant="outline" size="sm" class="rounded-full">Проект</app-button>
          <app-button variant="outline" size="sm" class="rounded-full">Праздник</app-button>
          <app-button variant="outline" size="sm" class="rounded-full">Мероприятие</app-button>
          <app-button variant="outline" size="sm" class="rounded-full">Творчество</app-button>
          <app-button variant="outline" size="sm" class="rounded-full">Спорт</app-button>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <article v-for="news in newsList" :key="news.title" class="group flex flex-col h-full rounded-2xl overflow-hidden border border-border bg-background hover:shadow-lg hover:shadow-primary/20 hover:-translate-y-1 transition-all duration-300 cursor-pointer">
            <div class="relative overflow-hidden" style="aspect-ratio: 3 / 2;">
              <img :src="news.image" :alt="news.title" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
              <div class="absolute top-3 left-3">
                <span class="bg-primary text-background text-xs font-bold px-3 py-1.5 rounded-full">{{ news.category }}</span>
              </div>
            </div>
            <div class="p-5 flex flex-col flex-1 gap-2">
              <div class="flex items-center gap-2">
                <span class="text-xs text-muted-foreground">{{ news.date }}</span>
                <span class="text-muted-foreground text-xs">·</span>
                <span class="text-xs text-muted-foreground">{{ news.readTime }}</span>
              </div>
              <h3 class="font-second font-black text-foreground leading-snug group-hover:text-primary transition-colors">{{ news.title }}</h3>
              <p class="text-sm text-muted-foreground leading-relaxed line-clamp-2 flex-1">{{ news.description }}</p>
              <app-button variant="ghost" size="sm" class="self-start text-secondary hover:text-primary p-0 h-auto mt-2">
                Читать далее
                <app-icon name="chevron-right" class="w-3 h-3" />
              </app-button>
            </div>
          </article>
        </div>

        <div class="flex justify-center mt-12">
          <app-button variant="outline" size="md">
            Загрузить ещё
            <app-icon name="arrow-right" class="w-4 h-4" />
          </app-button>
        </div>
      </div>
    </section>

    <section class="py-16 bg-background">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-secondary to-secondary-active p-10 lg:p-16 text-center">
          <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 24px 24px;"></div>
          <div class="absolute top-[10%] left-[5%] w-[50px] h-[50px] opacity-30 bg-accent/50 rounded-full"></div>
          <div class="absolute right-[5%] bottom-[10%] w-10 h-10 opacity-15 bg-background rounded-lg rotate-[20deg]"></div>

          <div class="relative z-10 flex flex-col items-center gap-4">
            <div class="text-4xl">✉️</div>
            <h2 class="text-2xl lg:text-3xl font-second font-black text-background mb-1">Не пропустите важные новости</h2>
            <p class="text-background/80 max-w-lg text-sm leading-relaxed">
              Подпишитесь на обновления — первыми узнавайте о мероприятиях, акциях и жизни детского сада
            </p>
            <div class="flex flex-col sm:flex-row gap-3 w-full max-w-md">
              <input type="email" placeholder="ваш@email.ru" class="flex-1 px-5 py-3.5 rounded-xl text-sm text-foreground bg-background focus:outline-none focus:ring-2 focus:ring-primary/50 placeholder:text-muted-foreground">
              <app-button variant="primary" size="md" class="whitespace-nowrap shadow-lg">
                Подписаться
              </app-button>
            </div>
          </div>
        </div>
      </div>
    </section>

  </div>
</template>
