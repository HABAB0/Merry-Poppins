import { tv, type VariantProps } from 'tailwind-variants'

export const badgeVariants = tv({
  base: 'inline-flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-0.5 text-[11px] font-bold',

  variants: {
    variant: {
      primary: 'bg-primary/10 text-primary',
      secondary: 'bg-secondary/10 text-secondary',
      success: 'bg-success/10 text-success',
      warning: 'bg-accent/20 text-foreground',
      danger: 'bg-destructive/10 text-destructive',
      neutral: 'bg-muted text-muted-foreground',
    },
  },

  defaultVariants: {
    variant: 'neutral',
  },
})

export type BadgeVariants = VariantProps<typeof badgeVariants>
