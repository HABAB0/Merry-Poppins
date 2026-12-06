import { toTypedSchema } from '@vee-validate/zod'
import { z } from 'zod'

const applicationSchemaRaw = z.object({
  name: z
    .string()
    .trim()
    .min(1, 'Введите имя родителя.')
    .max(255, 'Имя не должно превышать 255 символов.'),
  phone: z
    .string()
    .trim()
    .min(1, 'Введите телефон.')
    .max(255, 'Телефон не должен превышать 255 символов.'),
  comment: z.string().max(2000, 'Комментарий не должен превышать 2000 символов.'),
  status: z.enum(['new', 'processing', 'done'], {
    errorMap: () => ({ message: 'Выберите статус заявки.' }),
  }),
})

const applicationSignupSchemaRaw = z.object({
  name: z
    .string()
    .trim()
    .min(1, 'Введите имя родителя.')
    .max(255, 'Имя не должно превышать 255 символов.'),
  phone: z
    .string()
    .trim()
    .min(1, 'Введите телефон.')
    .max(255, 'Телефон не должен превышать 255 символов.'),
  comment: z.string().max(2000, 'Комментарий не должен превышать 2000 символов.'),
})

export const applicationSchema = toTypedSchema(applicationSchemaRaw)
export const applicationSignupSchema = toTypedSchema(applicationSignupSchemaRaw)
export type ApplicationFormValues = z.infer<typeof applicationSchemaRaw>
export type ApplicationSignupFormValues = z.infer<typeof applicationSignupSchemaRaw>
