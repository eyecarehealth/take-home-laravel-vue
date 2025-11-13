import { JSendResponse } from "@/infrastructure/http/jsend";

export type ListPackagesResponse = JSendResponse<{
  exams: Array<{
    id: number;
    name: string;
    observations: string;
  }>;
}>;

export type CreatePackageResponse = JSendResponse<{
  exam: {
    id: number;
    name: string;
    observations: string;
  };
}>;
