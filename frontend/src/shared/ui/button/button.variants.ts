import { tv, type VariantProps } from 'tailwind-variants'

export const buttonVariants = tv({
  base: 'inline-flex items-center justify-center gap-2 font-bold transition-all duration-200 cursor-pointer active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed disabled:shadow-none select-none',

  variants: {
    variant: {
      primary: 'bg-primary text-white hover:bg-primary/90 shadow-lg shadow-primary/25 hover:-translate-y-0.5',

      destructive: 'bg-destructive text-white hover:bg-destructive/90 shadow-lg shadow-destructive/25 hover:-translate-y-0.5',

      secondary: 'bg-transparent border-2 border-secondary text-secondary hover:bg-secondary hover:text-white shadow-none',

      outline: 'bg-transparent border-2 border-border text-foreground hover:border-primary hover:text-primary shadow-none',

      ghost: 'bg-transparent text-muted-foreground hover:bg-primary/10 hover:text-primary shadow-none',

      link: 'bg-transparent text-secondary hover:text-primary p-0 h-auto shadow-none hover:-translate-y-0 underline-offset-4 hover:underline',

      icon: 'bg-white/10 text-white hover:bg-primary shadow-none hover:-translate-y-0.5',
    },

    size: {
      sm: 'px-4 py-2 rounded-full text-sm font-semibold',

      md: 'px-8 py-4 rounded-2xl text-base',

      'md-block': 'w-full py-4 rounded-xl text-base',

      'sm-block': 'w-full py-3 rounded-xl text-sm',

      'icon-sm': 'w-9 h-9 rounded-full text-xs',
    },

    fullWidth: {
      true: 'w-full',
    },
  },

  defaultVariants: {
    variant: 'primary',
    size: 'md',
  },
})

export type ButtonVariants = VariantProps<typeof buttonVariants>
