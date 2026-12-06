<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3'
import { AppIcon, AppButton, Routes, useModal } from '@/shared'
import { computed, ref } from 'vue'
import { useWindowScroll } from '@vueuse/core'

interface NavItem {
  label: string
  href: string
  exact?: boolean
}

const page = usePage()
const { y } = useWindowScroll()
const menuOpen = ref(false)
const { openModal } = useModal()
const isPageOnTop = computed(() => y.value === 0)
const user = computed(() => page.props.auth.user)
const isAuthenticated = computed(() => !!user.value)

const navItems: NavItem[] = [
  { label: 'Главная', href: Routes.home, exact: true },
  { label: 'Услуги', href: Routes.services },
  { label: 'Новости', href: Routes.news },
  { label: 'Отзывы', href: Routes.reviews },
  { label: 'О нас', href: Routes.aboutUs },
]

const currentPath = computed(() => {
  const path = (page.url ?? '').split('?')[0] ?? ''

  return path.split('#')[0] ?? ''
})

const isActive = (item: NavItem): boolean =>
  item.exact
    ? currentPath.value === item.href
    : currentPath.value === item.href || currentPath.value.startsWith(`${item.href}/`)

const desktopLinkClass = (item: NavItem): string[] => [
  'link border-b-2 border-transparent transition-colors',
  isActive(item)
    ? 'border-primary text-primary font-bold'
    : 'text-foreground/70 hover:text-primary',
]

const mobileLinkClass = (item: NavItem): string[] => [
  'rounded-xl px-3 py-2 transition-colors',
  isActive(item)
    ? 'bg-primary/10 text-primary font-bold'
    : 'text-foreground/70 hover:text-primary',
]

const logout = () => {
  router.get('/logout')
}

const openSignup = (): void => {
  menuOpen.value = false
  openModal('application-signup')
}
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
      <Link :href="Routes.home">
        <img src="@/assets/images/logo.png" alt="логотип" class="w-20 lg:w-24" />
      </Link>
      <Link
        :href="Routes.home"
        class="flex flex-col items-start font-semibold text-muted-foreground/70"
      >
        <span class="text-lg lg:text-2xl font-second font-extrabold text-primary leading-tight"
          >Мери Поппинс</span
        >
        <span class="text-xs lg:text-base hidden sm:block">детский сад</span>
      </Link>
    </div>
    <nav class="hidden lg:flex text-xl font-semibold text-foreground/70 gap-6">
      <Link
        v-for="item in navItems"
        :key="item.href"
        :href="item.href"
        :class="desktopLinkClass(item)"
      >
        {{ item.label }}
      </Link>
    </nav>
    <div class="flex items-center gap-2">
      <app-button
        v-if="isAuthenticated"
        variant="secondary"
        size="sm-block"
        class="px-3"
        @click="logout"
      >
        <app-icon name="logout" size="20" />
      </app-button>
      <app-button
        v-if="!isAuthenticated"
        class="hidden lg:flex"
        variant="secondary"
        size="sm"
        @click="router.visit(Routes.login)"
      >
        <app-icon class="w-3 lg:w-6" name="profile" />
        Войти
      </app-button>
      <app-button
        class="hidden lg:flex"
        variant="primary"
        size="sm"
        @click="openSignup"
      >
        Записаться
        <app-icon class="w-4 lg:w-8" name="arrow-right" />
      </app-button>
      <button class="lg:hidden p-2" @click="menuOpen = !menuOpen">
        <app-icon :name="menuOpen ? '' : 'menu'" class="w-6 h-6 text-foreground" />
      </button>
    </div>
    <div
      v-if="menuOpen"
      class="absolute h-screen top-full left-0 right-0 bg-background/95 backdrop-blur-md shadow-lg lg:hidden"
    >
      <nav class="flex flex-col p-4 gap-2 text-lg font-semibold text-foreground/70">
        <Link
          v-for="item in navItems"
          :key="item.href"
          :href="item.href"
          :class="mobileLinkClass(item)"
          @click="menuOpen = false"
        >
          {{ item.label }}
        </Link>

        <app-button
          variant="secondary"
          size="sm-block"
          class="lg:hidden"
          @click="
            menuOpen = false;
            router.visit(Routes.login)
          "
        >
          Войти
        </app-button>
        <app-button variant="primary" size="sm-block" class="lg:hidden" @click="openSignup">
          Записаться
        </app-button>
      </nav>
    </div>
  </header>
</template>
