import { JSendResponse } from "@/infrastructure/http/jsend";

export type ListExamsResponse = JSendResponse<{
  exams: Array<{
    id: number;
    name: string;
    createdAt: string;
    updatedAt: string;
  }>;
}>;

export type CreateExamResponse = JSendResponse<{
  exam: {
    id: number;
    name: string;
    createdAt: string;
    updatedAt: string;
  };
}>;
