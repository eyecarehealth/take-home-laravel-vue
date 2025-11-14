import { defineStore } from "pinia";
import { useQuery } from "@tanstack/vue-query";
import { ListExamsResponse } from "@/domain/responses/exam.responses";
import { Exam } from "@/modules/exams/types";
import { ref, watch } from "vue";
import { Package } from "@/modules/packages/types";
import { ListPackagesResponse } from "@/domain/responses/package.responses";

export const useRequestStore = defineStore("request", () => {
  const examValue = ref("");
  const packageValue = ref("");

  const { data: exams, isLoading: isExamsLoading } = useQuery<Exam[]>({
    queryKey: ["list-exams"],
    queryFn: async () => {
      const response = await fetch("//localhost:8000/api/exams", {
        headers: {
          "content-type": "application/json",
        },
      });
      const json = (await response.json()) as ListExamsResponse;

      return json.data.exams.map(({ id, name, createdAt, updatedAt }) => ({
        id,
        name,
        createdAt: new Date(Date.parse(createdAt)),
        updatedAt: new Date(Date.parse(updatedAt)),
      }));
    },
  });

  const examsRecord = ref({});

  watch(exams, (val) => {
    examsRecord.value = val?.reduce(
      (arr, { id, name }) => ({ ...arr, [id]: name }),
      {} as any
    );
  });

  const { data: packages, isLoading: isPackagesLoading } = useQuery<Package[]>({
    queryKey: ["list-packages"],
    queryFn: async () => {
      const response = await fetch("//localhost:8000/api/packages", {
        headers: {
          "content-type": "application/json",
        },
      });
      const json = (await response.json()) as ListPackagesResponse;

      return json.data.packages.map(
        ({ id, name, exams, createdAt, updatedAt }) => ({
          id,
          name,
          exams: exams.map((exam) => ({
            id: exam.id,
            name: exam.name,
            comment: exam?.comment,
            group: exam?.group,
            laterality: exam?.laterality,
            createdAt: new Date(Date.parse(exam.createdAt)),
            updatedAt: new Date(Date.parse(exam.updatedAt)),
          })),
          createdAt: new Date(Date.parse(createdAt)),
          updatedAt: new Date(Date.parse(updatedAt)),
        })
      ) as any;
    },
  });

  const packagesRecord = ref({});

  watch(packages, (val) => {
    packagesRecord.value = Array.isArray(val)
      ? val.reduce((arr, { id, name }) => ({ ...arr, [id]: name }), {} as any)
      : {};
  });

  const clearExam = () => {
    examValue.value = "";
  };

  const clearPackage = () => {
    packageValue.value = "";
  };

  return {
    exams,
    isExamsLoading,
    examsRecord,

    packages,
    isPackagesLoading,
    packagesRecord,

    examValue,
    packageValue,

    clearExam,
    clearPackage,
  };
});
