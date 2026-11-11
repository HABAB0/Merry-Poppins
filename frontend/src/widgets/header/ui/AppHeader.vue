<script setup lang="ts">
import { AppIcon, AppButton } from '@/shared'
import { Routes } from '@/shared/lib'
import { computed, ref } from 'vue'
import { useWindowScroll } from '@vueuse/core'
import { useRouter } from 'vue-router'

const router = useRouter()
const { y } = useWindowScroll()
const menuOpen = ref(false)
const isPageOnTop = computed(() => y.value === 0)
</script>

<template>
  <header
    class="flex p-3 items-center justify-between lg:justify-around fixed top-0 left-0 right-0 z-50 transition-all duration-300"
    :class="[
      !isPageOnTop ? 'transition-all duration-300 bg-background/90 shadow-md backdrop-blur-md' : '',
      menuOpen ? 'bg-background' : '',
    ]"
  >
    <div class="flex items-center gap-2 lg:gap-3">
      <router-link :to="{ name: 'home' }">
        <img
          src="@/assets/images/logo.png"
          alt="логотип"
          class="w-20 lg:w-24"
        >
      </router-link>
      <router-link
        :to="{ name: 'home' }"
        class="flex flex-col items-start font-semibold text-muted-foreground/70"
      >
        <span class="text-lg lg:text-2xl font-second font-extrabold text-primary leading-tight">Мери Поппинс</span>
        <span class="text-xs lg:text-base hidden sm:block">детский сад</span>
      </router-link>
    </div>
    <nav class="hidden lg:flex text-xl font-semibold text-foreground/70 gap-6">
      <router-link
        :to="{ name: 'home' }"
        class="text-foreground/70 link"
      >
        Главная
      </router-link>
      <router-link
        :to="{ name: 'services' }"
        class="text-foreground/70 link"
      >
        Услуги
      </router-link>
      <router-link
        :to="{ name: 'news' }"
        class="text-foreground/70 link"
      >
        Новости
      </router-link>
      <router-link
        :to="{ name: 'reviews' }"
        class="text-foreground/70 link"
      >
        Отзывы
      </router-link>
      <router-link
        :to="{ name: 'aboutUs' }"
        class="text-foreground/70 link"
      >
        О нас
      </router-link>
    </nav>
    <div class="flex items-center gap-2">
      <app-button
        class="hidden lg:flex"
        variant="secondary"
        size="sm"
        @click="router.push(Routes.login)"
      >
        <app-icon
          class="w-3 lg:w-6"
          name="profile"
        />
        Войти
      </app-button>
      <app-button
        class="hidden lg:flex"
        variant="primary"
        size="sm"
      >
        Записаться
        <app-icon
          class="w-4 lg:w-8"
          name="arrow-right"
        />
      </app-button>
      <button
        class="lg:hidden p-2"
        @click="menuOpen = !menuOpen"
      >
        <app-icon
          :name="menuOpen ? '' : 'menu'"
          class="w-6 h-6 text-foreground"
        />
      </button>
    </div>
    <div
      v-if="menuOpen"
      class="absolute h-screen top-full left-0 right-0 bg-background/95 backdrop-blur-md shadow-lg lg:hidden"
    >
      <nav class="flex flex-col p-4 gap-4 text-lg font-semibold text-foreground/70">
        <router-link
          :to="{ name: 'home' }"
          class="text-foreground/70 hover:text-primary"
          @click="menuOpen = !menuOpen"
        >
          Главная
        </router-link>
        <router-link
          :to="{ name: 'services' }"
          class="text-foreground/70 hover:text-primary"
          @click="menuOpen = !menuOpen"
        >
          Услуги
        </router-link>
        <router-link
          :to="{ name: 'news' }"
          class="text-foreground/70 hover:text-primary"
          @click="menuOpen = !menuOpen"
        >
          Новости
        </router-link>
        <router-link
          :to="{ name: 'reviews' }"
          class="text-foreground/70 hover:text-primary"
          @click="menuOpen = !menuOpen"
        >
          Отзывы
        </router-link>
        <router-link
          :to="{ name: 'aboutUs' }"
          class="text-foreground/70 hover:text-primary"
          @click="menuOpen = !menuOpen"
        >
          О нас
        </router-link>

        <app-button
          variant="secondary"
          size="sm-block"
          class="lg:hidden"
          @click="menuOpen = false; router.push(Routes.login)"
        >
          Войти
        </app-button>
        <app-button
          variant="primary"
          size="sm-block"
          class="lg:hidden"
          @click="menuOpen = false"
        >
          Записаться
        </app-button>
      </nav>
    </div>
  </header>
</template>
