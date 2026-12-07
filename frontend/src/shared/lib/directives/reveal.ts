import type { Directive } from 'vue'

type RevealOptions = {
  direction?: 'up' | 'down' | 'left' | 'right' | 'zoom' | 'fade'
  delay?: number
}

const observers = new WeakMap<HTMLElement, IntersectionObserver>()

export const vReveal: Directive<HTMLElement, RevealOptions | undefined> = {
  mounted(el, binding) {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return

    const direction = binding.value?.direction ?? 'up'
    const delay = binding.value?.delay ?? 0

    el.classList.add('reveal', `reveal--${direction}`)
    if (delay) el.style.transitionDelay = `${delay}ms`

    const observer = new IntersectionObserver(
      (entries) => {
        if (!entries[0]?.isIntersecting) return
        el.classList.add('reveal--visible')
        observer.disconnect()
        observers.delete(el)
      },
      { threshold: 0.1 },
    )

    observer.observe(el)
    observers.set(el, observer)
  },

  unmounted(el) {
    observers.get(el)?.disconnect()
    observers.delete(el)
  },
}
