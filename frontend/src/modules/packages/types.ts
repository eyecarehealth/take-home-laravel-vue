import { Exam } from "@/modules/exams/types";

export type Package = {
  id: number;
  name: string;
  exams: Array<
    Exam & {
      comment: string;
      laterality: string | null;
      group: string | null;
    }
  >;
  createdAt: Date;
  updatedAt: Date;
};
