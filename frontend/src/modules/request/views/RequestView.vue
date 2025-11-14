<script setup lang="ts">
import PageTemplate from "@/modules/shared/components/templates/Page/PageTemplate.vue";
import AddForm from "@/modules/request/components/organisms/AddForm.vue";
import { reactive, ref, set } from "vue";
import { Exam } from "@/modules/exams/types";
import { Package } from "@/modules/packages/types";
import { lateralityLabels } from "@/domain/enum/laterality.enum";
import DefaultButton from "@/modules/shared/components/atoms/Button/DefaultButton.vue";
import FormControlSelect from "@/modules/shared/components/molecules/Form/FormControlSelect.vue";
import FormControl from "@/modules/shared/components/molecules/Form/FormControl.vue";
import { JSendResponse } from "@/infrastructure/http/jsend";

const detached = reactive({});
const detachedObservations = ref("");
const packages = reactive({});

const onAddDetached = (exam: Exam) => {
  set(detached, exam.id, {
    ...exam,
    laterality: "",
    comment: "",
    group: "Individual",
  });
};

const onAddPackage = (p: Package) => {
  const exams = p.exams.map((exam) => ({
    ...exam,
    laterality: exam.laterality || "",
    comment: exam.comment || "",
    group: exam.group || "Individual",
  }));

  set(packages, p.id, {
    ...p,
    exams,
    observations: "",
  });
};

const submit = async () => {
  const payload = {
    detached: {
      observations: detachedObservations.value,
      exams: Object.keys(detached).map(
        (key) => detached[key as keyof typeof detached]
      ),
    },
    ...Object.keys(packages).reduce(
      (arr, packageId) => ({
        ...arr,
        [packageId]: packages[packageId as keyof typeof packages],
      }),
      {} as any
    ),
  };

  try {
    const response = await fetch("//localhost:8000/api/request-exams", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(payload),
    });

    const json = (await response.json()) as JSendResponse<{ url: string }>;

    const url = json.data.url;

    window.open(url, "_blank");
  } catch {}
};
</script>

<template>
  <PageTemplate title="Solicitação de Exames">
    <div class="space-y-4">
      <AddForm @addDetached="onAddDetached" @addPackage="onAddPackage" />
      <div
        class="border-2 p-4 border-gray-300 rounded-xl border-dashed space-y-2.5"
      >
        <span class="block font-medium text-gray-600"> Exames Avulsos </span>
        <div
          class="relative overflow-x-auto bg-white shadow-xs rounded-xl border border-gray-200"
        >
          <table class="w-full text-sm text-left rtl:text-right text-body">
            <thead
              class="text-sm text-body bg-gray-50 border-b rounded-base border-gray-200"
            >
              <tr>
                <th class="p-1.5">Exame</th>
                <th class="p-1.5">Lateralidade</th>
                <th class="p-1.5">Comentário</th>
                <th class="p-1.5">Impressão</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(exam, key) in detached" :key="key">
                <td class="p-1.5">{{ exam.name }}</td>
                <td class="p-1.5">
                  <select
                    v-model="detached[key].laterality"
                    :class="[
                      'border text-sm rounded-xl block w-full px-3 py-1.5 shadow-xs placeholder:text-fg-danger-strong',
                      'border-gray-300',
                      'bg-white',
                      'text-gray-900',
                      'outline-none',
                    ]"
                  >
                    <option disabled value="">Selecione...</option>
                    <option
                      v-for="(option, lKey) in lateralityLabels"
                      :value="lKey"
                    >
                      {{ option }}
                    </option>
                  </select>
                </td>
                <td class="p-1.5">
                  <input
                    v-model="detached[key].comment"
                    :class="[
                      'border text-sm rounded-xl block w-full px-3 py-1.5 shadow-xs placeholder:text-fg-danger-strong',
                      'border-gray-300',
                      'bg-white',
                      'text-gray-900',
                      'outline-none',
                      'placeholder:italic',
                    ]"
                    placeholder="Adicionar comentário..."
                  />
                </td>
                <td class="p-1.5">
                  <select
                    v-model="detached[key].group"
                    :class="[
                      'border text-sm rounded-xl block w-full px-3 py-1.5 shadow-xs placeholder:text-fg-danger-strong',
                      'border-gray-300',
                      'bg-white',
                      'text-gray-900',
                      'outline-none',
                    ]"
                  >
                    <option
                      v-for="option in [
                        'Individual',
                        'Grupo 1',
                        'Grupo 2',
                        'Grupo 3',
                        'Grupo 4',
                        'Grupo 5',
                      ]"
                      :value="option"
                    >
                      {{ option }}
                    </option>
                  </select>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <FormControl
          label="Observações"
          :name="`detached.observations`"
          v-model="detachedObservations"
        />
      </div>
      <div
        v-for="p in packages"
        class="border-2 p-4 border-gray-300 rounded-xl space-y-2.5"
      >
        <span class="block font-medium text-gray-600">
          {{ p.name }}
        </span>
        <div
          class="relative overflow-x-auto bg-white shadow-xs rounded-xl border border-gray-200"
        >
          <table class="w-full text-sm text-left rtl:text-right text-body">
            <thead
              class="text-sm text-body bg-gray-50 border-b rounded-base border-gray-200"
            >
              <tr>
                <th class="p-1.5">Exame</th>
                <th class="p-1.5">Lateralidade</th>
                <th class="p-1.5">Comentário</th>
                <th class="p-1.5">Impressão</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(exam, key) in p.exams" :key="key">
                <td class="p-1.5">{{ exam.name }}</td>
                <td class="p-1.5">
                  <select
                    v-model="p.exams[key].laterality"
                    :class="[
                      'border text-sm rounded-xl block w-full px-3 py-1.5 shadow-xs placeholder:text-fg-danger-strong',
                      'border-gray-300',
                      'bg-white',
                      'text-gray-900',
                      'outline-none',
                    ]"
                  >
                    <option disabled value="">Selecione...</option>
                    <option
                      v-for="(option, lKey) in lateralityLabels"
                      :value="lKey"
                    >
                      {{ option }}
                    </option>
                  </select>
                </td>
                <td class="p-1.5">
                  <input
                    v-model="p.exams[key].comment"
                    :class="[
                      'border text-sm rounded-xl block w-full px-3 py-1.5 shadow-xs placeholder:text-fg-danger-strong',
                      'border-gray-300',
                      'bg-white',
                      'text-gray-900',
                      'outline-none',
                      'placeholder:italic',
                    ]"
                    placeholder="Adicionar comentário..."
                  />
                </td>
                <td class="p-1.5">
                  <select
                    v-model="p.exams[key].group"
                    :class="[
                      'border text-sm rounded-xl block w-full px-3 py-1.5 shadow-xs placeholder:text-fg-danger-strong',
                      'border-gray-300',
                      'bg-white',
                      'text-gray-900',
                      'outline-none',
                    ]"
                  >
                    <option
                      v-for="option in [
                        'Individual',
                        'Grupo 1',
                        'Grupo 2',
                        'Grupo 3',
                        'Grupo 4',
                        'Grupo 5',
                      ]"
                      :value="option"
                    >
                      {{ option }}
                    </option>
                  </select>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <FormControl
          label="Observações"
          :name="`${p.id}.observations`"
          v-model="p.observations"
        />
      </div>
      <DefaultButton @click="submit"> Solicitar </DefaultButton>
    </div>
  </PageTemplate>
</template>
