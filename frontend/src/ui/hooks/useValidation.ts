import { reactive, ref, set } from "vue";
import * as z from "zod";

type UseValidationOptions<T> = {
  schema: T;
  initialValues?: Partial<z.input<T>>;
};

export function useValidation<T extends z.ZodObject>({
  schema,
  initialValues,
}: UseValidationOptions<T>) {
  const values = reactive<z.input<T>>(initialValues ?? ({} as any));
  const errors = reactive<Record<keyof z.input<T>, string[]>>({} as any);
  const isSubmitting = ref(false);
  const keys = [...schema.keyof().options];

  const handleSubmit = (onSubmit: (data: z.Infer<T>) => void) => {
    isSubmitting.value = true;

    for (const key of keys) {
      set(errors, key, []);
    }

    try {
      onSubmit(z.parse(schema, values));
    } catch (error) {
      if (error instanceof z.ZodError) {
        const fieldErrors = z.flattenError(error).fieldErrors;
        for (const key in fieldErrors) {
          set(errors, key, fieldErrors[key as keyof typeof fieldErrors]);
        }
      }
    } finally {
      isSubmitting.value = false;
    }
  };

  const clear = () => {
    for (const key of Object.keys(values)) {
      set(values, key, "");
      set(errors, key, []);
    }
  };

  return {
    isSubmitting,
    handleSubmit,
    values,
    errors,
    clear,
  };
}
