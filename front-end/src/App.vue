<template>
  <div
    class="w-full mx-auto px-6 border-l border-r border-gray-300 min-h-screen space-y-6"
  >
    <div class="flex justify-center">
      <img alt="Vue logo" src="./assets/logo.png" />
    </div>

    <div class="flex justify-center space-x-4">
      <button
        @click="isRequestExamsOpen = true"
        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 inline-flex"
      >
        <align-left-icon
          size="1.4x"
          class="custom-class mr-2"
        ></align-left-icon>
        Nova solicitação
      </button>
      <button
        @click="isCreateExamPackageModalOpen = true"
        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 inline-flex"
      >
        <package-icon size="1.4x" class="custom-class mr-1"></package-icon>
        Criar pacote de exames
      </button>

      <button
        @click="isCreateExamModalOpen = true"
        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 inline-flex"
      >
        <activity-icon size="1.4x" class="custom-class mr-1"></activity-icon>
        Criar exame
      </button>
    </div>

    <RequestExams
      :open="isRequestExamsOpen"
      @close="isRequestExamsOpen = false"
    />

    <ExamPackagesModal
      :open="isExamPackagesModalOpen"
      @close="isExamPackagesModalOpen = false"
    ></ExamPackagesModal>

    <CreateExam
      :open="isCreateExamModalOpen"
      @close="isCreateExamModalOpen = false"
    ></CreateExam>

    <CreateExamPackage
      :open="isCreateExamPackageModalOpen"
      @close="isCreateExamPackageModalOpen = false"
    ></CreateExamPackage>
  </div>
</template>

<script>
import RequestExams from "./components/RequestExams.vue";
import ExamPackagesModal from "./components/ExamPackagesModal.vue";
import CreateExam from "./components/CreateExam.vue";
import CreateExamPackage from "./components/CreateExamPackage.vue";
import { PackageIcon, ActivityIcon, AlignLeftIcon } from "vue-feather-icons";

export default {
  name: "App",
  components: {
    ExamPackagesModal,
    CreateExam,
    CreateExamPackage,
    RequestExams,
    PackageIcon,
    ActivityIcon,
    AlignLeftIcon,
  },
  data() {
    return {
      isRequestExamsOpen: false,
      isExamPackagesModalOpen: false,
      isCreateExamModalOpen: false,
      isCreateExamPackageModalOpen: false,
    };
  },
  beforeMount() {
    document.title = "Eyecare Health";
  },
};
</script>

<style scoped>
img {
  width: 200px;
}
</style>
