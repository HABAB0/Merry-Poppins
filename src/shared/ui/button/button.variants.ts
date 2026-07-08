import { tv, type VariantProps } from 'tailwind-variants'

export const buttonVariants = tv({
  base: 'flex items-center justify-center font-main gap-2 bg-primary text-white rounded-2xl text-base font-bold hover:bg-orange-600 transition-all duration-200 shadow-lg shadow-orange-200 cursor-pointer hover:-translate-y-0.5 disabled:bg-surface-soft disabled:text-muted-foreground disabled:cursor-not-allowed disabled:border-transparent',
  variants: {
    variant: {
      primary: '',
      secondary: 'bg-transparent border-2 border-secondary text-secondary rounded-2xl text-base font-bold hover:bg-secondary hover:text-white shadow-none',
      ghost: 'bg-transparent hover:bg-gray-100 active:bg-gray-200',
      danger: 'bg-red-500 text-white hover:bg-red-600 active:bg-red-700',
    },
    size: {
      sm: 'px-4 py-2 rounded-full',
      md: 'px-10 py-4',
      lg: '',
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
