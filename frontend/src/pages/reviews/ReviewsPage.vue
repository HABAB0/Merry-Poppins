<script setup lang="ts">
import { computed, ref } from 'vue'
import { AppButton, AppIcon } from '@/shared'
import { BackgroundShapes } from '@/widgets/background-shapes'

interface Review {
  id: number
  author: string
  date: string
  rating: number
  text: string
}

const reviews = ref<Review[]>([
  {
    id: 1,
    author: 'Олег',
    date: '3 октября 2024',
    rating: 5,
    text: 'Мы с женой ходим в детский сад с 12 месяцев, с октября 2020. В сад попали случайно — друзья посоветовали другой сад. За время посещения нам всё очень нравилось, хотя иногда бывали замечания. С радостью с сада, идёт вместе. Всем рекомендуем этот сад.',
  },
  {
    id: 2,
    author: 'Инна',
    date: '15 сентября 2024',
    rating: 5,
    text: 'Мой ребёнок уже 2 месяца посещает детский сад. Очень нравится. С 2 лет с занятиями: в группе с воспитателем несколько занятий — с ними занимаются и с развитием чтения. Разнообразные занятия и хорошая кормёжка, помогли раскрыться моему ребёнку. Я рада, что нашла этот сад.',
  },
  {
    id: 3,
    author: 'Анжелика',
    date: '1 сентября 2024',
    rating: 5,
    text: 'Я забираю каждого ребёнка довольной и счастливой. У нас в группе постоянно проводятся мероприятия. Я часто отправляю дочку в Большой, помогу Насте Максимовой в образовательный и культурный центр. Своё уже, что ты занимаешься любимым делом!',
  },
  {
    id: 4,
    author: 'Дмитрий',
    date: '20 августа 2024',
    rating: 5,
    text: 'Очень доволен выбором детского сада. Дочка ходит с удовольствием, развивается на глазах. Педагоги внимательные и любящие детей. Рекомендую всем родителям!',
  },
  {
    id: 5,
    author: 'Марина',
    date: '5 августа 2024',
    rating: 5,
    text: 'Замечательный коллектив, чистота и порядок, вкусное питание. Сын с удовольствием идёт в сад каждый день. Особенно нравятся занятия по рисованию и хореография.',
  },
  {
    id: 6,
    author: 'Сергей',
    date: '18 июля 2024',
    rating: 4,
    text: 'Хороший сад, хорошие воспитатели. Ребёнку нравится. Единственное — хотелось бы побольше кружков. В целом очень доволен.',
  },
])

const filter = ref('Все отзывы')
const filters = ['Все отзывы', '5 звёзд', '4 звезды', '3 звезды']

const form = ref({
  name: '',
  rating: 0,
  message: '',
})

const totalReviews = computed(() => reviews.value.length)

const filteredReviews = computed(() => {
  if (filter.value === 'Все отзывы') return reviews.value

  const stars = Number(filter.value.charAt(0))
  return reviews.value.filter((review) => review.rating === stars)
})

const averageRating = computed(() => {
  if (!totalReviews.value) return '0.0'

  const total = reviews.value.reduce((sum, review) => sum + review.rating, 0)
  return (total / totalReviews.value).toFixed(1)
})

const ratingDistribution = computed(() =>
  [5, 4, 3, 2, 1].map((stars) => {
    const count = reviews.value.filter((review) => review.rating === stars).length
    const width = totalReviews.value ? `${(count / totalReviews.value) * 100}%` : '0%'

    return { stars, count, width }
  }),
)

const submitReview = () => {
  if (!form.value.rating) return

  reviews.value.unshift({
    id: Date.now(),
    author: form.value.name,
    date: 'только что',
    rating: form.value.rating,
    text: form.value.message,
  })

  form.value = { name: '', rating: 0, message: '' }
}

const scrollToReviewForm = () => {
  document.getElementById('write-review')?.scrollIntoView({ behavior: 'smooth' })
}
</script>

<template>
  <div class="min-h-screen bg-background text-foreground">
    <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-br from-primary/10 via-accent/10 to-secondary/10">
      <background-shapes />

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
          <div
            v-reveal="{ direction: 'left' }"
            class="flex flex-col gap-6"
          >
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-second font-black text-foreground leading-tight">
              Отзывы о <span class="text-primary">«Мери Поппинс»</span>
            </h1>
            <p class="text-lg text-muted-foreground leading-relaxed">
              Нам доверяют сотни семей. Читайте честные отзывы родителей или поделитесь своим опытом.
            </p>
          </div>

          <div
            v-reveal="{ direction: 'right', delay: 100 }"
            class="bg-background rounded-3xl border border-border shadow-lg p-8 lg:p-10"
          >
            <div class="flex items-center gap-6 mb-8">
              <div class="text-center flex flex-col gap-2">
                <div class="text-6xl font-second font-black text-primary">
                  {{ averageRating }}
                </div>
                <div class="flex items-center justify-center gap-0.5">
                  <app-icon
                    v-for="n in 5"
                    :key="n"
                    name="star"
                    class="w-4 h-4 fill-accent text-accent"
                  />
                </div>
                <div class="text-xs text-muted-foreground">
                  {{ totalReviews }} отзывов
                </div>
              </div>
              <div class="flex-1 flex flex-col gap-2">
                <div
                  v-for="item in ratingDistribution"
                  :key="item.stars"
                  class="flex items-center gap-2"
                >
                  <span class="text-xs text-muted-foreground w-4 text-right">{{ item.stars }}</span>
                  <app-icon
                    name="star"
                    class="w-3 h-3 fill-accent text-accent flex-shrink-0"
                  />
                  <div class="flex-1 bg-muted rounded-full h-2 overflow-hidden">
                    <div
                      class="bg-accent h-full rounded-full transition-all duration-700"
                      :style="{ width: item.width }"
                    />
                  </div>
                  <span class="text-xs text-muted-foreground w-6">{{ item.count }}</span>
                </div>
              </div>
            </div>
            <app-button
              variant="primary"
              size="md-block"
              @click="scrollToReviewForm"
            >
              Написать отзыв
            </app-button>
          </div>
        </div>
      </div>
    </section>

    <section class="py-16 lg:py-24 bg-background">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
          v-reveal
          class="flex flex-wrap items-center gap-3 mb-10"
        >
          <span class="text-sm font-semibold text-muted-foreground">Фильтр:</span>
          <app-button
            v-for="f in filters"
            :key="f"
            :variant="filter === f ? 'primary' : 'outline'"
            size="sm"
            class="rounded-full"
            @click="filter = f"
          >
            {{ f }}
          </app-button>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <div
            v-for="(review, index) in filteredReviews"
            :key="review.id"
            v-reveal="{ delay: index * 70 }"
            class="group flex flex-col h-full rounded-2xl border border-border bg-background p-6 hover:border-primary hover:shadow-lg hover:shadow-primary/20 transition-all duration-300"
          >
            <div class="flex items-center gap-1 mb-4">
              <app-icon
                v-for="n in 5"
                :key="n"
                name="star"
                :class="n <= review.rating ? 'fill-accent text-accent' : 'text-muted-foreground/30'"
                class="w-4 h-4"
              />
            </div>
            <p class="text-sm text-muted-foreground leading-relaxed flex-1 line-clamp-4">
              "{{ review.text }}"
            </p>
            <app-button
              variant="ghost"
              size="sm"
              class="self-start text-secondary hover:text-primary p-0 h-auto mt-2"
            >
              Читать полностью
              <app-icon
                name="arrow-right"
                class="w-3 h-3"
              />
            </app-button>
            <div class="pt-4 border-t border-border flex flex-col gap-0.5">
              <div class="text-sm font-bold text-foreground">
                {{ review.author }}
              </div>
              <div class="text-xs text-muted-foreground">
                {{ review.date }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section
      id="write-review"
      class="py-20 lg:py-28 bg-muted"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-start">
          <div
            v-reveal="{ direction: 'left' }"
            class="lg:sticky lg:top-28 flex flex-col gap-6"
          >
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-second font-black text-foreground leading-tight">
              Ваш <span class="text-primary">отзыв</span> важен для нас
            </h2>
            <p class="text-muted-foreground leading-relaxed">
              Ваш опыт помогает другим семьям сделать правильный выбор. Расскажите о своих впечатлениях — хороших и не очень. Мы читаем каждый отзыв.
            </p>
            <div class="grid grid-cols-3 gap-4">
              <div class="text-center p-4 bg-background rounded-2xl border border-border flex flex-col items-center gap-1">
                <app-icon
                  name="star"
                  :size="26"
                  class="fill-accent text-accent"
                />
                <div class="text-xl font-second font-black text-primary">
                  {{ averageRating }}
                </div>
                <div class="text-xs text-muted-foreground">
                  средний балл
                </div>
              </div>
              <div class="text-center p-4 bg-background rounded-2xl border border-border flex flex-col items-center gap-1">
                <app-icon
                  name="message-square-text"
                  :size="24"
                  class="text-primary"
                />
                <div class="text-xl font-second font-black text-primary">
                  {{ totalReviews }}
                </div>
                <div class="text-xs text-muted-foreground">
                  отзывов
                </div>
              </div>
              <div class="text-center p-4 bg-background rounded-2xl border border-border flex flex-col items-center gap-1">
                <app-icon
                  name="circle-check"
                  :size="24"
                  class="text-primary"
                />
                <div class="text-xl font-second font-black text-primary">
                  98%
                </div>
                <div class="text-xs text-muted-foreground">
                  рекомендуют
                </div>
              </div>
            </div>
            <div class="relative rounded-2xl overflow-hidden shadow-lg border border-border">
              <img
                src="https://images.unsplash.com/photo-1587654780291-39c9404d746b?w=600&h=300&fit=crop&auto=format"
                alt="Дети в детском саду"
                class="w-full object-cover"
                style="aspect-ratio: 2 / 1;"
              >
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent" />
              <div class="absolute bottom-4 left-4 right-4">
                <p class="text-background text-sm font-semibold italic">
                  "Счастливые дети — счастливые родители"
                </p>
                <p class="text-background/70 text-xs mt-1">
                  — команда «Мери Поппинс»
                </p>
              </div>
            </div>
          </div>

          <div
            v-reveal="{ direction: 'right', delay: 100 }"
            class="bg-background rounded-3xl border-2 border-border shadow-lg p-8 lg:p-10 flex flex-col gap-6"
          >
            <div class="flex flex-col gap-2">
              <h3 class="text-2xl font-second font-black text-foreground">
                Ваш отзыв
              </h3>
              <p class="text-sm text-muted-foreground">
                Расскажите о вашем опыте с нами
              </p>
            </div>

            <form
              class="flex flex-col gap-5"
              @submit.prevent="submitReview"
            >
              <div class="flex flex-col gap-2">
                <label class="text-sm font-semibold text-foreground">Имя</label>
                <input
                  v-model="form.name"
                  type="text"
                  placeholder="Как вас зовут?"
                  required
                  class="w-full px-4 py-3.5 rounded-xl border-2 border-border bg-background text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary transition-colors duration-200 text-sm"
                >
              </div>

              <div class="flex flex-col gap-3">
                <label class="text-sm font-semibold text-foreground">Оценка</label>
                <div class="flex items-center gap-2">
                  <button
                    v-for="n in 5"
                    :key="n"
                    type="button"
                    class="cursor-pointer transition-transform duration-100 hover:scale-110"
                    @click="form.rating = n"
                  >
                    <app-icon
                      name="star"
                      :class="n <= form.rating ? 'fill-accent text-accent' : 'text-muted-foreground/30'"
                      class="w-8 h-8 transition-colors duration-150"
                    />
                  </button>
                </div>
                <p class="text-xs text-muted-foreground">
                  Нажмите на звезду, чтобы поставить оценку
                </p>
              </div>

              <div class="flex flex-col gap-2">
                <label class="text-sm font-semibold text-foreground">Ваше сообщение</label>
                <textarea
                  v-model="form.message"
                  placeholder="Расскажите о своём опыте — что понравилось, что можно улучшить..."
                  required
                  rows="5"
                  class="w-full px-4 py-3.5 rounded-xl border-2 border-border bg-background text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary transition-colors duration-200 text-sm resize-none"
                />
                <p class="text-xs text-muted-foreground text-right">
                  {{ form.message.length }}/500
                </p>
              </div>

              <app-button
                type="submit"
                variant="primary"
                size="md-block"
                :disabled="form.rating === 0 || !form.name || !form.message"
              >
                Отправить отзыв
              </app-button>
            </form>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
