import type { Directive, DirectiveBinding } from 'vue'

export type RevealDirection = 'up' | 'down' | 'left' | 'right' | 'zoom' | 'fade'

export interface RevealOptions {
  /** Откуда появляется блок. По умолчанию `up` — снизу вверх. */
  direction?: RevealDirection
  /** Задержка перед появлением в миллисекундах. Удобно для каскада карточек. */
  delay?: number
  /** Длительность анимации в миллисекундах. */
  duration?: number
  /** Насколько блок смещён до появления (px). */
  distance?: number
  /** Какая часть блока должна попасть во viewport, чтобы запустить анимацию. */
  threshold?: number
}

const DEFAULT_OPTIONS: Required<RevealOptions> = {
  direction: 'up',
  delay: 0,
  duration: 700,
  distance: 24,
  threshold: 0.15,
}

const observers = new WeakMap<HTMLElement, IntersectionObserver>()
const cleanupTimers = new WeakMap<HTMLElement, number>()
/** Элементы, которые ещё ждут появления во viewport. */
const pending = new WeakSet<HTMLElement>()

function resolveOptions(value: RevealOptions | undefined): Required<RevealOptions> {
  return { ...DEFAULT_OPTIONS, ...value }
}

function prefersReducedMotion(): boolean {
  return (
    typeof window !== 'undefined' &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches
  )
}

function applyReveal(el: HTMLElement, options: Required<RevealOptions>) {
  el.classList.add('reveal', `reveal--${options.direction}`)
  el.style.setProperty('--reveal-delay', `${options.delay}ms`)
  el.style.setProperty('--reveal-duration', `${options.duration}ms`)
  el.style.setProperty('--reveal-distance', `${options.distance}px`)
}

function resetElement(el: HTMLElement, options: Required<RevealOptions>) {
  el.classList.remove('reveal', `reveal--${options.direction}`, 'reveal--visible')
  el.style.removeProperty('--reveal-delay')
  el.style.removeProperty('--reveal-duration')
  el.style.removeProperty('--reveal-distance')
}

/**
 * Директива для scroll-reveal анимации.
 *
 * @example
 * <div v-reveal>Появится снизу</div>
 * <div v-reveal="{ delay: 120 }">С задержкой</div>
 * <div v-reveal="{ direction: 'left', distance: 40 }">Слева</div>
 */
export const vReveal: Directive<HTMLElement, RevealOptions | undefined> = {
  // Именно beforeMount, а не created: Vue патчит атрибут class уже после
  // created, и `el.className = '...'` стирает добавленные там классы.
  beforeMount(el, binding: DirectiveBinding<RevealOptions | undefined>) {
    if (typeof window === 'undefined' || prefersReducedMotion()) return

    applyReveal(el, resolveOptions(binding.value))
    pending.add(el)
  },

  mounted(el, binding: DirectiveBinding<RevealOptions | undefined>) {
    if (!pending.has(el)) return

    const options = resolveOptions(binding.value)

    if (!('IntersectionObserver' in window)) {
      pending.delete(el)
      resetElement(el, options)
      return
    }

    const observer = new IntersectionObserver(
      (entries) => {
        for (const entry of entries) {
          if (!entry.isIntersecting) continue

          el.classList.add('reveal--visible')
          pending.delete(el)
          observer.unobserve(el)

          // После завершения анимации убираем служебные классы, чтобы они
          // не перекрывали hover-трансформации и transition самого элемента.
          const timer = window.setTimeout(
            () => resetElement(el, options),
            options.duration + options.delay + 50,
          )
          cleanupTimers.set(el, timer)
        }
      },
      {
        threshold: options.threshold,
        rootMargin: '0px 0px -10% 0px',
      },
    )

    observer.observe(el)
    observers.set(el, observer)
  },

  // Если компонент перерисовался до появления, Vue снова перезапишет class —
  // возвращаем служебные классы, чтобы блок не мигнул видимым.
  updated(el, binding: DirectiveBinding<RevealOptions | undefined>) {
    if (!pending.has(el)) return

    applyReveal(el, resolveOptions(binding.value))
  },

  unmounted(el) {
    pending.delete(el)
    observers.get(el)?.disconnect()
    observers.delete(el)

    const timer = cleanupTimers.get(el)
    if (timer) window.clearTimeout(timer)
    cleanupTimers.delete(el)
  },
}
