import { toTypedSchema } from '@vee-validate/zod'
import { z } from 'zod'
import { passwordValid } from '@/shared'

const baseUserSchemaRaw = z.object({
  role_id: z.string().uuid('Выберите роль пользователя.'),
  name: z
    .string()
    .trim()
    .min(1, 'Введите имя.')
    .max(255, 'Имя не должно превышать 255 символов.'),
  surname: z
    .string()
    .trim()
    .min(1, 'Введите фамилию.')
    .max(255, 'Фамилия не должна превышать 255 символов.'),
  patronymic: z.string().trim().max(255, 'Отчество не должно превышать 255 символов.'),
  login: z
    .string()
    .trim()
    .min(6, 'Логин должен содержать минимум 6 символов.')
    .max(255, 'Логин не должен превышать 255 символов.'),
  email: z.union([
    z.literal(''),
    z.string().email('Введите корректный email.').max(255, 'Email не должен превышать 255 символов.'),
  ]),
  password: passwordValid,
})

export const userSchema = (isEdit: boolean) =>
  toTypedSchema(
    baseUserSchemaRaw.extend({
      password: isEdit ? z.union([z.literal(''), passwordValid]) : passwordValid,
    }),
  )

export type UserFormValues = z.infer<typeof baseUserSchemaRaw>
