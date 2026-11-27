import { toTypedSchema } from '@vee-validate/zod'
import { z } from 'zod'

const groupSchemaRaw = z.object({
  name: z
    .string()
    .trim()
    .min(1, 'Введите название группы.')
    .max(255, 'Название группы не должно превышать 255 символов.'),
})

export const groupSchema = toTypedSchema(groupSchemaRaw)
export type GroupFormValues = z.infer<typeof groupSchemaRaw>
