import type { Directive } from 'vue'
import type { RevealOptions } from './reveal'

declare module 'vue' {
  interface GlobalDirectives {
    vReveal: Directive<HTMLElement, RevealOptions | undefined>
  }
}
