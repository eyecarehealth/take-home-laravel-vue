<!-- eslint-disable vue/valid-v-slot -->
<template>
  <div
    :class="`${
      currentPack?.id ? 'exams-list__card' : 'exams-list__card-standalone'
    }`"
  >
    <v-row>
      <v-col cols="7" class="d-flex justify-start">
        <h3>{{ title }}</h3>
      </v-col>

      <v-col cols="5" class="d-flex flex-row">
        <v-select
          class="mr-4"
          v-model="print"
          :items="gpOptions"
          label="Impressão:"
          outlined
          dense
        ></v-select>

        <v-btn text color="error" @click="removePackage">
          Remover Pacote
        </v-btn>
      </v-col>
    </v-row>

    <v-data-table :items="localItems" :headers="headers">
      <template #item.laterality="{ item }">
        <v-select
          v-model="item.laterality"
          :items="latOptions"
          dense
          outlined
          hide-details
        ></v-select>
      </template>
      <template #item.comment="{ item }">
        <v-text-field
          v-model="item.comment"
          dense
          outlined
          hide-details
        ></v-text-field>
      </template>
      <template #item.group="{ item }">
        <v-select
          v-model="item.group"
          :items="gpOptions"
          dense
          outlined
          hide-details
        ></v-select>
      </template>

      <template #item.actions="{ item }">
        <v-btn @click="deleteExam(item)" icon color="error">
          <v-icon>mdi-trash-can</v-icon>
        </v-btn>
      </template>
    </v-data-table>

    <v-row v-if="currentPack?.id">
      <v-col cols="12">
        <v-text-field
          v-model="localObservations"
          outlined
          dense
          label="Observações"
          disabled
        >
        </v-text-field>
      </v-col>
    </v-row>
  </div>
</template>

<script>
import { groupOptions, lateralityOptions } from '@/helpers/constants';

export default {
  name: 'ExamsList',

  props: {
    isStandalone: {
      type: Boolean,
      default: false,
    },

    items: {
      type: Array,
      default: () => [],
    },

    currentPack: {
      type: Object,
      default: () => {},
    },
  },

  data() {
    return {
      print: '',
      localItems: [],
      latOptions: lateralityOptions,
      gpOptions: groupOptions,
      localObservations: '',
      headers: [
        { text: 'Nome', value: 'name' },
        { text: 'Lateralidade', value: 'laterality', width: '150px' },
        { text: 'Comentário', value: 'comment' },
        { text: 'Grupo', value: 'group' },
        { text: 'Ações', value: 'actions' },
      ],
    };
  },

  computed: {
    title() {
      return this.isStandalone ? 'Exames Avulsos' : this.currentPack.name;
    },
  },

  methods: {
    setPrintGroup(print) {
      const printGroup = print;

      this.localItems = this.currentPack?.id
        ? this.currentPack.exams.map((el) => {
            const current = el;
            current.group = printGroup;
            return current;
          })
        : this.items.map((el) => {
            const current = el;
            current.group = printGroup;
            return current;
          });
    },

    removePackage() {
      this.print = '';
      this.$emit('removePackage', this.currentPack?.id || 'standalone');
    },

    deleteExam(item) {
      console.log('🚀 ~ item:', item);

      this.localItems = this.localItems.filter((el) => el.id !== item.id);
    },
  },

  watch: {
    print(newVal) {
      this.setPrintGroup(newVal);
    },
    items: {
      immediate: true,
      deep: true,
      handler(newval) {
        this.localItems = newval || [];

        if (this.currentPack?.id) {
          this.localItems = this.currentPack.exams;
          this.localObservations = this.currentPack.observations;
        }

        if (this.print) this.setPrintGroup(this.print);
      },
    },
  },
};
</script>

<style scoped>
.exams-list__card-standalone {
  border: 3px dashed blue;
  border-radius: 16px;
  padding: 16px;
  width: 80%;
  margin: 16px 0;
}

.exams-list__card {
  border: 3px solid blue;
  border-radius: 16px;
  padding: 16px;
  width: 80%;
  margin: 16px 0;
}
</style>
