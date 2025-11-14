import { JSendResponse } from "@/infrastructure/http/jsend";

export type ListPackagesResponse = JSendResponse<{
  packages: Array<{
    id: number;
    name: string;
    exams: Array<{
      id: number;
      name: string;
      createdAt: string;
      updatedAt: string;
    }>;
    createdAt: string;
    updatedAt: string;
  }>;
}>;

export type CreatePackageResponse = JSendResponse<{
  package: {
    id: number;
    name: string;
    exams: Array<{
      id: number;
      name: string;
      createdAt: string;
      updatedAt: string;
    }>;
    createdAt: string;
    updatedAt: string;
  };
}>;
