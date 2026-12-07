<script setup lang="ts">
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { AppButton, AppIcon, useModal, type Worker } from '@/shared'
import placeholderImage from '@/assets/icons/placeholder.svg?url'
import { BackgroundShapes } from '@/widgets/background-shapes'

const { openModal } = useModal()

const openSignup = (): void => {
  openModal('application-signup')
}

interface AboutPageProps extends App.PageProps {
  [key: string]: unknown
  workers: Worker[]
}

const page = usePage<AboutPageProps>()
const workers = computed(() => page.props.workers ?? [])

const mapLat = '56.4780348'
const mapLon = '84.9739043'
const mapEmbedUrl = `https://yandex.ru/map-widget/v1/?ll=${mapLon}%2C${mapLat}&z=17&pt=${mapLon},${mapLat},pm2rdm`
const mapRouteUrl = `https://yandex.ru/maps/?pt=${mapLon},${mapLat}&z=17&l=map&ll=${mapLon}%2C${mapLat}`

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

const fullName = (worker: Worker): string =>
  [worker.surname, worker.name, worker.patronymic].filter(Boolean).join(' ')

const experienceLabel = (years: number): string => {
  const abs = Math.abs(years)
  const mod10 = abs % 10
  const mod100 = abs % 100
  if (mod100 >= 11 && mod100 <= 14) return `${years} лет опыта`
  if (mod10 === 1) return `${years} год опыта`
  if (mod10 >= 2 && mod10 <= 4) return `${years} года опыта`
  return `${years} лет опыта`
}

const avatarByIndex = (index: number): string => {
  const images = [
    'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&h=400&fit=crop&auto=format',
    'https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=400&h=400&fit=crop&auto=format',
    'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&h=400&fit=crop&auto=format',
    'https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?w=400&h=400&fit=crop&auto=format',
    'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?w=400&h=400&fit=crop&auto=format',
    'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&h=400&fit=crop&auto=format',
  ]
  return images[index % images.length] ?? placeholderImage
}

const team = computed(() =>
  workers.value.map((worker, index) => ({
    id: worker.id,
    name: fullName(worker),
    position: worker.post,
    experience: experienceLabel(worker.experience ?? 0),
    image: avatarByIndex(index),
  })),
)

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
  </div>
</template>
