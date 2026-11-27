import { toTypedSchema } from '@vee-validate/zod'
import { z } from 'zod'

const today = (): string => new Date().toISOString().slice(0, 10)

const kidSchemaRaw = z.object({
  group_id: z.string().nullable(),
  pricing_plans_id: z.string().nullable(),
  name: z
    .string()
    .trim()
    .min(1, 'Введите имя ребёнка.')
    .max(255, 'Имя не должно превышать 255 символов.'),
  surname: z
    .string()
    .trim()
    .min(1, 'Введите фамилию ребёнка.')
    .max(255, 'Фамилия не должна превышать 255 символов.'),
  patronymic: z.string().trim().max(255, 'Отчество не должно превышать 255 символов.'),
  birth_date: z
    .string()
    .min(1, 'Укажите дату рождения.')
    .regex(/^\d{4}-\d{2}-\d{2}$/, 'Дата рождения должна быть в формате ГГГГ-ММ-ДД.')
    .refine((value) => {
      if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) {
        return true
      }

      const date = new Date(`${value}T00:00:00Z`)

      return !Number.isNaN(date.getTime()) && date.toISOString().slice(0, 10) === value && value <= today()
    }, 'Дата рождения не может быть в будущем.'),
  user_ids: z.array(z.string().uuid('Некорректный идентификатор родителя.')),
})

export const kidSchema = toTypedSchema(kidSchemaRaw)
export type KidFormValues = z.infer<typeof kidSchemaRaw>
