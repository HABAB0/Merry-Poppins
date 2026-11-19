import { toTypedSchema } from '@vee-validate/zod'
import { z } from 'zod'
import { passwordValid } from '@/shared'


const loginSchemaRaw = z.object({
  login:
    z.string(),
  password:
    passwordValid
});

export const loginSchema = toTypedSchema(loginSchemaRaw)
export type LoginFormValues = z.infer<typeof loginSchemaRaw>
