import * as z from "zod";
import { Laterality } from "@/domain/enum/laterality.enum";

export const CreatePackageSchema = z.object({
  name: z.string().trim().nonempty(),
  observations: z.string().trim(),
  exams: z
    .array(
      z.object({
        exam_id: z.number(),
        name: z.string(),
        laterality: z.string().optional(),
        comment: z.string(),
      })
    )
    .min(1),
});

export const AddExamToPackageSchema = z.object({
  exam: z.string().trim().nonempty(),
  laterality: z.string().optional(),
  comment: z.string().trim().nonempty(),
});
