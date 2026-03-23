<!-- eslint-disable vue/valid-v-slot -->
<!-- eslint-disable vue/no-mutating-props -->
<template>
  <v-dialog v-model="status" transition="dialog-bottom-transition">
    <v-card>
      <v-card-title class="text-h5">
        <p>
          {{
            mode === 'list'
              ? 'Pacotes de Exames'
              : 'Formulário de Pacote de Exames'
          }}
        </p>

        <v-spacer></v-spacer>

        <v-btn icon color="error" @click="$emit('close')">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-card-title>

      <v-card-text>
        <v-row v-if="mode === 'list'">
          <v-col cols="9">
            <v-text-field
              v-model="search"
              append-icon="mdi-magnify"
              outlined
              placeholder="Buscar exames"
            ></v-text-field>
          </v-col>

          <v-col cols="3" class="d-flex justify-center align-center pb-11">
            <v-btn @click="createPackage" large color="info">
              Novo pacote de exames
            </v-btn>
          </v-col>
        </v-row>

        <v-row v-if="mode === 'list'">
          <v-col cols="12">
            <v-data-table
              v-model="selectedPackages"
              :loading="isLoading"
              loading-text="Loading... Please wait"
              :headers="headers"
              :items="packagesList"
              show-select
            >
              <template #item.actions="{ item }">
                <v-btn @click="editPackage(item)" icon color="info">
                  <v-icon>mdi-pencil</v-icon>
                </v-btn>

                <v-btn @click="removePackage(item)" icon color="error">
                  <v-icon>mdi-trash-can</v-icon>
                </v-btn>
              </template>
            </v-data-table>
          </v-col>
        </v-row>

        <package-form
          v-if="mode !== 'list'"
          :package-to-edit="packageToEdit"
          @close-form="mode = 'list'"
        />
      </v-card-text>

      <v-card-actions v-if="mode === 'list'">
        <v-spacer></v-spacer>

        <v-btn color="info" variant="solo" @click="setPackages">
          Usar pacote na consulta
        </v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
import { mapActions, mapGetters } from 'vuex';
import PackageForm from './PackageForm.vue';

export default {
  name: 'PackagesModal',

  components: {
    PackageForm,
  },

  props: {
    status: {
      type: Boolean,
      default: false,
    },
  },

  data() {
    return {
      packagesList: [],
      selectedPackages: [],
      packageToEdit: {},
      mode: 'list',
      search: '',
      headers: [
        { text: 'Pacote de exame', value: 'name' },
        { text: 'Observações', value: 'observations' },
        { text: 'Ações', value: 'actions' },
      ],
    };
  },

  computed: {
    ...mapGetters('packages', {
      getPackages: 'getPackages',
      isLoading: 'isLoading',
      getSelectedPackages: 'getSelectedPackages',
    }),
  },

  methods: {
    ...mapActions('packages', {
      fetchPackages: 'fetchPackages',
      deletePackage: 'deletePackage',
      selectPackages: 'selectPackages',
    }),

    async removePackage(item) {
      await this.deletePackage(item.id);

      setTimeout(async () => {
        await this.fetchPackages();
        this.setNotSelectedsItems();
      }, 1000);
    },

    editPackage(item) {
      this.mode = 'edit';
      this.packageToEdit = { ...item };
    },

    createPackage() {
      this.mode = 'create';
      this.packageToEdit = {};
    },

    setPackages() {
      this.selectPackages(this.selectedPackages);
      this.$emit('close');
    },

    setNotSelectedsItems() {
      const selecteds = this.getSelectedPackages.map((el) => el.id);

      this.packagesList = this.getPackages.filter(
        (el) => !selecteds.includes(el.id),
      );
    },
  },

  async mounted() {
    await this.fetchPackages();
    this.setNotSelectedsItems();
  },

  watch: {
    status(newVal) {
      if (newVal) {
        this.setNotSelectedsItems();
      } else {
        this.selectedPackages = [];
        this.search = '';
        this.mode = 'list';
      }
    },

    getPackages() {
      this.setNotSelectedsItems();
    },

    search(newval) {
      if (newval === '') this.packagesList = this.getPackages;

      this.packagesList = this.packagesList.filter((el) =>
        el.name.includes(newval),
      );
    },
  },
};
</script>

<style></style>
