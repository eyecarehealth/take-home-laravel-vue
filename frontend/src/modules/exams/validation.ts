import * as z from "zod";

export const CreateExamSchema = z.object({
  name: z.string().trim().nonempty(),
});
