<template>
  <v-row>
    <v-col cols="12" class="d-flex flex-column w-full">
      <v-form ref="form" v-model="valid" lazy-validation>
        <div>
          <v-text-field
            class="mb-6"
            v-model="localExam.name"
            label="Nome"
            outlined
            dense
            required
            hide-details
            :rules="rules"
          ></v-text-field>

          <v-text-field
            class="mb-6"
            v-model="localExam.comment"
            label="Comentário"
            outlined
            dense
            required
            hide-details
            :rules="rules"
          />

          <v-select
            class="mb-6"
            v-model="localExam.laterality"
            :items="latOptions"
            label="Lateralidade"
            outlined
            hide-details
            dense
          />

          <v-select
            class="mb-6"
            v-model="localExam.group"
            :items="gpOptions"
            label="Grupo"
            outlined
            dense
            required
            hide-details
            :rules="rules"
          />
        </div>

        <v-spacer></v-spacer>

        <v-row>
          <v-col cols="12">
            <v-btn
              style="width: 100%"
              solo
              color="info"
              :loading="loading"
              :disabled="!valid"
              @click="createExam"
            >
              Criar Exame
            </v-btn>
          </v-col>
        </v-row>
      </v-form>
    </v-col>
  </v-row>
</template>

<script>
import { mapActions } from 'vuex';
import { groupOptions, lateralityOptions } from '@/helpers/constants';

export default {
  name: 'CreateExam',

  data() {
    return {
      valid: true,
      latOptions: lateralityOptions,
      gpOptions: groupOptions,
      loading: false,
      localExam: {
        name: '',
        comment: '',
        group: '',
        laterality: '',
      },
      rules: [(v) => !!v || 'Este campo é obrigatório'],
    };
  },

  methods: {
    ...mapActions('exams', {
      saveExam: 'saveExam',
      fetchExamsList: 'fetchExamsList',
    }),

    async createExam() {
      this.loading = true;

      const data = await this.saveExam(this.localExam);

      setTimeout(async () => {
        await this.fetchExamsList();
      }, 1000);

      this.loading = false;
      this.$emit('after-finish', data);

      this.localExam = {
        name: '',
        comment: '',
        group: '',
        laterality: '',
      };
    },
  },
};
</script>

<style></style>
