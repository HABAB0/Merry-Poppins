import { toTypedSchema } from '@vee-validate/zod'
import { z } from 'zod'

const reviewSchemaRaw = z.object({
  user_id: z.string().uuid('Выберите автора отзыва.'),
  text: z
    .string()
    .trim()
    .min(1, 'Введите текст отзыва.')
    .max(2000, 'Текст отзыва не должен превышать 2000 символов.'),
  rating: z
    .number({ invalid_type_error: 'Укажите оценку.' })
    .int('Оценка должна быть числом.')
    .min(1, 'Оценка должна быть не ниже 1.')
    .max(5, 'Оценка должна быть не выше 5.'),
})

const siteReviewSchemaRaw = z.object({
  text: z
    .string()
    .trim()
    .min(1, 'Введите текст отзыва.')
    .max(2000, 'Текст отзыва не должен превышать 2000 символов.'),
  rating: z
    .number({ invalid_type_error: 'Укажите оценку.' })
    .int('Оценка должна быть числом.')
    .min(1, 'Оценка должна быть не ниже 1.')
    .max(5, 'Оценка должна быть не выше 5.'),
})

export const reviewSchema = toTypedSchema(reviewSchemaRaw)
export const siteReviewSchema = toTypedSchema(siteReviewSchemaRaw)
export type ReviewFormValues = z.infer<typeof reviewSchemaRaw>
export type SiteReviewFormValues = z.infer<typeof siteReviewSchemaRaw>
