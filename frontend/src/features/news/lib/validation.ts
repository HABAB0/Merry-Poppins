import { toTypedSchema } from '@vee-validate/zod'
import { z } from 'zod'

const imageFileSchema = z
  .instanceof(File)
  .nullable()
  .refine((file) => !file || file.type.startsWith('image/'), {
    message: 'Загрузите изображение в формате JPG, PNG, GIF или WebP.',
  })
  .refine((file) => !file || file.size <= 5 * 1024 * 1024, {
    message: 'Размер изображения не должен превышать 5 МБ.',
  })

const newsSchemaRaw = z.object({
  name: z
    .string()
    .trim()
    .min(1, 'Введите заголовок новости.')
    .max(255, 'Заголовок не должен превышать 255 символов.'),
  description: z.string(),
  images: z.string(),
  category_ids: z.array(z.number().int().positive()),
  image_file: imageFileSchema,
})

export const newsSchema = toTypedSchema(newsSchemaRaw)
export type NewsFormValues = z.infer<typeof newsSchemaRaw>
