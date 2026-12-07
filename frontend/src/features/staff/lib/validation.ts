import { toTypedSchema } from '@vee-validate/zod'
import { z } from 'zod'

const workerSchemaRaw = z.object({
  status_id: z.string().min(1, 'Выберите статус'),
  name: z.string().trim().min(1, 'Введите имя').max(255, 'Слишком длинное имя'),
  surname: z.string().trim().min(1, 'Введите фамилию').max(255, 'Слишком длинная фамилия'),
  patronymic: z.string().trim().max(255, 'Слишком длинное отчество'),
  experience: z
    .string()
    .trim()
    .min(1, 'Укажите стаж')
    .refine((value) => {
      const n = Number(value)
      return Number.isInteger(n) && n >= 0 && n <= 80
    }, 'Стаж должен быть от 0 до 80'),
  post: z.string().trim().min(1, 'Введите должность').max(255, 'Слишком длинная должность'),
  certificates: z.string().trim().max(2000, 'Слишком длинный текст'),
})

export const workerSchema = toTypedSchema(workerSchemaRaw)

export type WorkerFormValues = z.infer<typeof workerSchemaRaw>
