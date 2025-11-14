import { Exam } from "@/modules/exams/types";

export type Package = {
  id: number;
  name: string;
  exams: Exam[];
  createdAt: Date;
  updatedAt: Date;
};
