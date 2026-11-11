import { tv, type VariantProps } from 'tailwind-variants'

export const inputVariants = tv({
  base: 'w-full rounded-xl border-2 border-border bg-background px-4 text-foreground outline-none transition-colors duration-200 placeholder:text-muted-foreground focus:border-primary focus:ring-4 focus:ring-primary/10',

  variants: {
    size: {
      sm: 'h-10 text-sm',
      md: 'h-12 text-sm',
      lg: 'h-14 text-base',
    },
    error: {
      true: 'border-destructive focus:border-destructive focus:ring-destructive/20',
      false: '',
    },
    disabled: {
      true: 'bg-muted cursor-not-allowed opacity-50',
    },
    leading: {
      true: 'pl-12',
    },
    trailing: {
      true: 'pr-12',
    },
  },
  defaultVariants: {
    size: 'md',
    error: false,
  },
})

export type InputVariants = VariantProps<typeof inputVariants>
