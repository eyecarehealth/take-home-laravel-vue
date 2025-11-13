import * as z from "zod";
import { Laterality } from "@/domain/enum/laterality.enum";

export const CreatePackageSchema = z.object({
  name: z.string().trim().nonempty(),
  observations: z.string().trim(),
  exams: z
    .array(
      z.object({
        id: z.number(),
        name: z.string(),
        laterality: z.string(),
        comment: z.string(),
      })
    )
    .min(1),
});

export const AddExamToPackageSchema = z.object({
  exam: z.string().trim().nonempty(),
  laterality: z
    .string()
    .refine((value) => Object.keys(Laterality).includes(value)),
  comment: z.string().trim().nonempty(),
});
