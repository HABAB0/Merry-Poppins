<script setup lang="ts">
import { AppButton, AppIcon, useModal } from '@/shared'
import { BackgroundShapes } from '@/widgets/background-shapes'

const { openModal } = useModal()

const openSignup = (): void => {
  openModal('application-signup')
}

const mapLat = '56.4780348'
const mapLon = '84.9739043'
const mapEmbedUrl = `https://www.openstreetmap.org/export/embed.html?bbox=84.9639%2C56.4730%2C84.9839%2C56.4830&layer=mapnik&marker=${mapLat}%2C${mapLon}`
const mapRouteUrl = `https://www.openstreetmap.org/?mlat=${mapLat}&mlon=${mapLon}#map=17/${mapLat}/${mapLon}`

const principles = [
  {
    icon: 'baby',
    title: 'С любовью к детям',
    description:
      'Каждый ребёнок — уникальная личность. Мы создаём среду, в которой он чувствует себя нужным и любимым.',
  },
  {
    icon: 'shield',
    title: 'Безопасность',
    description:
      'Видеонаблюдение, охрана, тщательный отбор персонала и чистота — безопасность детей на первом месте.',
  },
  {
    icon: 'trending-up',
    title: 'Развитие',
    description:
      'Авторские программы раннего развития, подготовки к школе и раскрытия творческих талантов.',
  },
  {
    icon: 'users',
    title: 'Партнёрство',
    description:
      'Мы работаем вместе с родителями — регулярные встречи, открытые уроки и обратная связь.',
  },
]

const team = [
  {
    name: 'Анна Викторовна',
    position: 'Заведующая',
    experience: '18 лет опыта',
    image:
      'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&h=400&fit=crop&auto=format',
  },
  {
    name: 'Елена Сергеевна',
    position: 'Старший воспитатель',
    experience: '12 лет опыта',
    image:
      'https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=400&h=400&fit=crop&auto=format',
  },
  {
    name: 'Ирина Николаевна',
    position: 'Воспитатель',
    experience: '8 лет опыта',
    image:
      'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&h=400&fit=crop&auto=format',
  },
  {
    name: 'Марина Дмитриевна',
    position: 'Логопед',
    experience: '10 лет опыта',
    image:
      'https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?w=400&h=400&fit=crop&auto=format',
  },
  {
    name: 'Светлана Олеговна',
    position: 'Педагог-психолог',
    experience: '9 лет опыта',
    image:
      'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?w=400&h=400&fit=crop&auto=format',
  },
  {
    name: 'Ольга Павловна',
    position: 'Хореограф',
    experience: '7 лет опыта',
    image:
      'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&h=400&fit=crop&auto=format',
  },
]

const history = [
  {
    year: '2009',
    title: 'Открытие сада',
    description: 'Первые 20 воспитанников и 4 педагога. Начало большой истории.',
  },
  {
    year: '2012',
    title: 'Расширение',
    description: 'Открыли второй корпус и добавили программы по хореографии и изучению языков.',
  },
  {
    year: '2016',
    title: 'Лицензия Минобра',
    description: 'Получили государственную лицензию на образовательную деятельность.',
  },
  {
    year: '2020',
    title: 'Онлайн-формат',
    description: 'В период пандемии запустили онлайн-занятия и дистанционную поддержку семей.',
  },
  {
    year: '2024',
    title: 'Сегодня',
    description: '200+ выпускников, 12 педагогов, 6 групп и бесконечная любовь к детям.',
  },
]
</script>

<template>
  <div class="min-h-screen bg-background text-foreground">
    <section
      class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-br from-primary/10 via-accent/10 to-secondary/10"
    >
      <background-shapes />
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
          <div
            v-reveal="{ direction: 'left' }"
            class="flex flex-col gap-10"
          >
            <h1
              class="text-4xl sm:text-5xl lg:text-6xl font-second font-black text-foreground leading-tight"
            >
              Мы рядом — <span class="text-primary">приходите</span> в гости
            </h1>
            <p class="text-lg text-muted-foreground leading-relaxed">
              «Мери Поппинс» работает с 2009 года. За это время мы стали настоящим домом для сотен
              детей и их семей. Приходите познакомиться!
            </p>

            <div class="flex flex-col gap-4">
              <div
                class="flex items-start gap-4 p-4 bg-background rounded-2xl border border-border hover:border-primary hover:shadow-md transition-all duration-200 group"
              >
                <div
                  class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 bg-primary/10 text-primary"
                >
                  <app-icon
                    size="20"
                    name="map"
                  />
                </div>
                <div class="min-w-0">
                  <p class="text-xs text-muted-foreground mb-0.5">
                    Адрес
                  </p>
                  <p class="text-sm font-bold text-foreground">
                    ул. Никитина, 56
                  </p>
                  <p class="text-xs text-muted-foreground mt-0.5">
                    ул. Никитина, 56б (второй корпус)
                  </p>
                </div>
              </div>

              <div
                class="flex items-start gap-4 p-4 bg-background rounded-2xl border border-border hover:border-primary hover:shadow-md transition-all duration-200 group"
              >
                <div
                  class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 bg-secondary/10 text-secondary"
                >
                  <app-icon
                    size="20"
                    name="phone"
                  />
                </div>
                <div class="min-w-0">
                  <p class="text-xs text-muted-foreground mb-0.5">
                    Телефон
                  </p>
                  <a
                    href="tel:+78049044545"
                    class="text-sm font-bold text-foreground hover:text-primary transition-colors block"
                  >8 904 904 4545</a>
                  <p class="text-xs text-muted-foreground mt-0.5">
                    Пн–Пт: 07:00 – 21:00
                  </p>
                </div>
              </div>

              <div
                class="flex items-start gap-4 p-4 bg-background rounded-2xl border border-border hover:border-primary hover:shadow-md transition-all duration-200 group"
              >
                <div
                  class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 bg-primary/10 text-primary"
                >
                  <app-icon
                    size="20"
                    name="mail"
                  />
                </div>
                <div class="min-w-0">
                  <p class="text-xs text-muted-foreground mb-0.5">
                    Email
                  </p>
                  <a
                    href="mailto:meriPopins@mail.ru"
                    class="text-sm font-bold text-foreground hover:text-primary transition-colors block"
                  >meriPopins@mail.ru</a>
                  <p class="text-xs text-muted-foreground mt-0.5">
                    Ответим в течение дня
                  </p>
                </div>
              </div>
            </div>

            <div class="flex items-center gap-3">
              <span class="text-sm text-muted-foreground font-medium">Мы в соцсетях:</span>
              <app-button
                variant="outline"
                class="w-10 h-10 rounded-full border-2 text-xs font-bold hover:bg-secondary hover:text-background hover:border-transparent"
              >
                ВК
              </app-button>
              <app-button
                variant="outline"
                class="w-10 h-10 rounded-full border-2 text-xs font-bold hover:bg-sky-500 hover:text-background hover:border-transparent"
              >
                ТГ
              </app-button>
              <app-button
                variant="outline"
                class="w-10 h-10 rounded-full border-2 text-xs font-bold hover:bg-orange-500 hover:text-background hover:border-transparent"
              >
                ОК
              </app-button>
            </div>
          </div>

          <div
            v-reveal="{ direction: 'right', delay: 100 }"
            class="relative"
          >
            <div
              class="rounded-3xl overflow-hidden shadow-2xl border-4 border-background"
              style="aspect-ratio: 4 / 3"
            >
              <iframe
                title="Карта — детский сад Мери Поппинс, ул. Никитина, 56, Томск"
                :src="mapEmbedUrl"
                class="w-full h-full border-0"
                loading="lazy"
              />
            </div>
            <div
              class="absolute -bottom-5 left-6 right-6 sm:left-8 sm:right-auto bg-background rounded-2xl shadow-xl border border-border p-4 flex items-center gap-3"
            >
              <div
                class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary flex-shrink-0"
              >
                <app-icon
                  size="20"
                  name="map"
                />
              </div>
              <div>
                <p class="text-xs font-bold text-foreground">
                  Детский сад «Мери Поппинс»
                </p>
                <p class="text-xs text-muted-foreground">
                  ул. Никитина, 56 · Томск
                </p>
              </div>
              <a
                :href="mapRouteUrl"
                target="_blank"
                rel="noopener noreferrer"
                class="ml-auto inline-flex flex-shrink-0 items-center gap-1 text-xs font-semibold text-primary hover:underline"
              >
                Маршрут
                <app-icon
                  name="arrow-right"
                  :size="12"
                />
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-20 bg-background">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-center gap-14 text-center">
          <div
            v-reveal
            class="flex flex-col items-center gap-4"
          >
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-second font-black text-foreground">
              Почему родители выбирают <span class="text-primary">нас</span>
            </h2>
          </div>

          <div class="w-full grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div
              v-for="(principle, index) in principles"
              :key="principle.title"
              v-reveal="{ delay: index * 80 }"
              class="group flex flex-col items-center p-6 rounded-2xl border border-border bg-background hover:border-primary hover:shadow-lg hover:shadow-primary/20 transition-all duration-300"
            >
              <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-primary/10 text-primary">
                <app-icon
                  :name="principle.icon"
                  :size="26"
                />
              </div>
              <h3
                class="font-second font-black text-foreground mb-2 group-hover:text-primary transition-colors"
              >
                {{ principle.title }}
              </h3>
              <p class="text-sm text-muted-foreground leading-relaxed">
                {{ principle.description }}
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-20 lg:py-28 bg-muted">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-center gap-14 text-center">
          <div
            v-reveal
            class="flex flex-col items-center gap-4"
          >
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-second font-black text-foreground">
              Наша <span class="text-secondary">команда</span>
            </h2>
            <p class="text-muted-foreground max-w-xl">
              Профессионалы с многолетним опытом, которые искренне любят своё дело
            </p>
          </div>

          <div class="w-full grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <div
              v-for="(member, index) in team"
              :key="member.name"
              v-reveal="{ delay: index * 80 }"
              class="group relative flex flex-col h-full rounded-3xl overflow-hidden border border-border bg-background hover:shadow-xl hover:shadow-primary/20 hover:-translate-y-1 transition-all duration-300 cursor-pointer"
            >
              <div
                class="relative overflow-hidden"
                style="aspect-ratio: 1 / 1"
              >
                <img
                  :src="member.image"
                  :alt="member.name"
                  class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                >
                <div
                  class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent transition-opacity duration-300 opacity-0 group-hover:opacity-100"
                />
                <div
                  class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-background text-foreground text-xs font-bold px-4 py-2 rounded-full shadow-lg whitespace-nowrap transition-all duration-300 opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0"
                >
                  {{ member.experience }}
                </div>
              </div>
              <div class="flex flex-col flex-1 p-5 gap-3">
                <h3
                  class="font-second font-black text-foreground text-lg group-hover:text-primary transition-colors"
                >
                  {{ member.name }}
                </h3>
                <p class="text-sm text-muted-foreground">
                  {{ member.position }}
                </p>
                <div class="flex items-center justify-between pt-3 border-t border-border mt-auto">
                  <span class="text-xs text-muted-foreground bg-muted px-3 py-1 rounded-full">{{
                    member.experience
                  }}</span>
                  <button
                    class="inline-flex items-center gap-1 text-xs font-semibold text-secondary hover:text-primary transition-colors cursor-pointer"
                  >
                    Подробнее
                    <app-icon
                      name="arrow-right"
                      :size="12"
                    />
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-20 bg-background overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-center gap-14 text-center">
          <div
            v-reveal
            class="flex flex-col items-center gap-4"
          >
            <h2 class="text-3xl sm:text-4xl font-second font-black text-foreground">
              15 лет вместе с <span class="text-primary">вами</span>
            </h2>
          </div>

          <div class="w-full relative">
            <div
              class="absolute left-1/2 -translate-x-px top-0 bottom-0 w-0.5 bg-border hidden md:block"
            />

            <div class="flex flex-col gap-8 md:gap-0">
              <div
                v-for="(event, index) in history"
                :key="event.year"
                v-reveal="{ delay: index * 80 }"
                class="md:flex md:items-center md:gap-8"
                :class="{ 'md:flex-row-reverse': index % 2 !== 0 }"
              >
                <div
                  class="md:w-1/2"
                  :class="index % 2 === 0 ? 'md:pr-12 md:text-right' : 'md:pl-12'"
                >
                  <div
                    class="inline-block mb-2 text-3xl font-second font-black"
                    :class="index % 2 === 0 ? 'md:ml-auto' : ''"
                    style="color: var(--color-primary)"
                  >
                    {{ event.year }}
                  </div>
                  <h3 class="text-lg font-second font-black text-foreground mb-1">
                    {{ event.title }}
                  </h3>
                  <p class="text-sm text-muted-foreground leading-relaxed">
                    {{ event.description }}
                  </p>
                </div>
                <div class="hidden md:flex md:w-0 justify-center relative">
                  <div
                    class="w-4 h-4 rounded-full bg-primary border-4 border-background shadow-md absolute"
                  />
                </div>
                <div class="hidden md:block md:w-1/2" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-16 bg-muted">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
          v-reveal
          class="relative flex flex-col items-center rounded-3xl overflow-hidden bg-gradient-to-br from-primary to-orange-600 p-10 lg:p-16 text-center shadow-xl"
        >
          <div
            class="absolute inset-0 opacity-10"
            style="
              background-image: radial-gradient(circle, white 1px, transparent 1px);
              background-size: 24px 24px;
            "
          />
          <div
            class="absolute top-[15%] left-[5%] w-[55px] h-[55px] opacity-15 bg-background rounded-full"
          />
          <div
            class="absolute right-[6%] bottom-[15%] w-0 h-0 opacity-15 border-l-[20px] border-r-[20px] border-b-[40px] border-l-transparent border-r-transparent border-b-background"
          />

          <div class="relative z-10 flex flex-col items-center gap-8">
            <h2 class="text-2xl lg:text-4xl font-second font-black text-background">
              Хотите познакомиться лично?
            </h2>
            <p class="text-background/85 mb-8 max-w-lg leading-relaxed">
              Запишитесь на бесплатную экскурсию — покажем сад, познакомим с командой и ответим на
              все вопросы
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
              <app-button
                variant="secondary"
                class="bg-background text-primary font-bold px-8 py-4 rounded-2xl hover:bg-muted border-transparent text-sm shadow-lg"
                @click="openSignup"
              >
                Записаться на экскурсию
                <app-icon
                  name="arrow-right"
                  class="w-4 h-4"
                />
              </app-button>
              <a
                href="tel:+78049044545"
                class="inline-flex items-center justify-center gap-2 border-2 border-background/60 text-background font-bold px-8 py-4 rounded-2xl hover:bg-background/10 transition-colors duration-200 cursor-pointer text-sm"
              >
                <app-icon
                  name="phone"
                  size="20"
                />
                Позвонить
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
