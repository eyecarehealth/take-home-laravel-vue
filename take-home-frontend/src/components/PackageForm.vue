<template>
  <div>
    <v-form v-model="valid" lazy-validation>
      <v-row>
        <v-col cols="12">
          <v-text-field
            v-model="form.name"
            outlined
            dense
            required
            :rules="rules"
            label="Nome"
          ></v-text-field>

          <v-text-field
            v-model="form.observations"
            outlined
            dense
            required
            :rules="rules"
            label="Observações"
          ></v-text-field>
        </v-col>
      </v-row>

      <v-row class="text-left">
        <v-col cols="6" class="d-flex flex-column justify-start">
          <h3 class="mb-4">Selecionar Exame</h3>

          <div class="d-flex flex-column">
            <v-select
              class="mb-6"
              :items="getExamsList"
              v-model="currentExamId"
              item-value="id"
              item-text="name"
              hide-details
              placeholder="Selecione o exame"
              outlined
              dense
            >
            </v-select>

            <v-text-field
              class="mb-6"
              v-model="localExam.laterality"
              label="Lateralidade"
              disabled
              outlined
              hide-details
              dense
            />

            <v-text-field
              class="mb-6"
              v-model="localExam.comment"
              label="Comentário"
              disabled
              hide-details
              outlined
              dense
            />
          </div>

          <v-spacer></v-spacer>

          <v-btn solo color="info" @click="addExam">Adicionar Exame</v-btn>
        </v-col>

        <v-divider vertical></v-divider>

        <v-col cols="6" class="d-flex flex-column">
          <h3 class="mb-4 text-left">Criar Novo Exame</h3>
          <create-exam @after-finish="includeNewExam" />
        </v-col>
      </v-row>

      <v-row>
        <v-col cols="12">
          <v-data-table :headers="headers" :items="form.exams" />
        </v-col>
      </v-row>
    </v-form>

    <v-row>
      <v-col cols="12" class="d-flex flex-row mt-4">
        <v-btn color="info" solo @click="$emit('close-form')"> Voltar </v-btn>

        <v-spacer></v-spacer>

        <v-btn
          color="info"
          solo
          @click="createPackage"
          :disabled="!valid && !form.exams?.length > 0"
        >
          {{ packageToEdit?.id ? 'Editar Pacote' : 'Criar Pacote' }}
        </v-btn>
      </v-col>
    </v-row>
  </div>
</template>

<script>
import { mapActions, mapGetters } from 'vuex';
import { lateralityOptions } from '@/helpers/constants';
import CreateExam from './CreateExam.vue';

export default {
  name: 'PackageForm',

  components: {
    CreateExam,
  },

  props: {
    packageToEdit: {
      type: Object,
      default: () => {},
      required: false,
    },
  },

  data() {
    return {
      valid: false,
      latOptions: lateralityOptions,
      form: {
        name: '',
        observations: '',
        exams: [],
      },
      rules: [(v) => !!v || 'Este campo é obrigatório'],
      headers: [
        {
          text: 'Exame',
          value: 'name',
        },
        {
          text: 'Lateralidade',
          value: 'laterality',
        },
        {
          text: 'Comentário',
          value: 'comment',
        },
      ],
      currentExamId: null,
      localExam: {},
    };
  },

  computed: {
    ...mapGetters('exams', {
      getExamsList: 'getExamsList',
    }),
  },

  methods: {
    ...mapActions('packages', {
      fetchPackages: 'fetchPackages',
      savePackage: 'savePackage',
    }),

    addExam() {
      console.log('🚀 ~ this.form:', this.form);
      this.form.exams.push(this.localExam);

      this.localExam = {};
      this.currentExamId = null;
    },

    includeNewExam(data) {
      this.localExam = data;

      this.addExam();
    },

    async createPackage() {
      await this.savePackage(this.form);

      setTimeout(async () => {
        await this.fetchPackages();
      }, 1000);

      this.$emit('close-form');
    },
  },

  watch: {
    packageToEdit: {
      immediate: true,
      deep: true,
      handler(newval) {
        console.log('🚀 ~ newval:', newval);
        if (newval?.id) this.form = JSON.parse(JSON.stringify(newval));
        else
          this.form = {
            name: '',
            observations: '',
            exams: [],
          };
      },
    },

    currentExamId(newval) {
      if (newval)
        [this.localExam] = this.getExamsList.filter((el) => el.id === newval);
    },
  },
};
</script>

<style></style>
