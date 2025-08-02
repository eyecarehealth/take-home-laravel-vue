<template>
  <v-app>
    <v-app-bar app color="white" elevation="1" class="px-4">
      <v-btn icon>
        <v-icon>mdi-menu</v-icon>
      </v-btn>

      <AppLogo class="mr-10" />

      <div class="d-flex align-center mr-6">
        <span class="font-weight-medium text-body-1 grey--text text--darken-1"
          >Clínica Eyecare Health</span
        >
        <v-icon size="18" class="ml-1">mdi-chevron-down</v-icon>
      </div>
      <v-spacer />
      <v-btn text class="grey--text text--darken-1">
        <v-avatar class="mr-2" color="primary darken-1" size="32">
          <span class="white--text">SB</span>
        </v-avatar>
        <span class="text-capitalize">Olá, Dr. Sulivan</span>
        <v-icon size="18">mdi-chevron-down</v-icon>
      </v-btn>
    </v-app-bar>

    <SideNavigationDrawer mini-variant :width="56">
      <template #footer>
        <div class="white--text text-caption px-0">v3.2.8</div>
      </template>
    </SideNavigationDrawer>

    <v-main>
      <v-container class="mt-4">
        <router-view />
      </v-container>
    </v-main>
  </v-app>
</template>

<script>
import SideNavigationDrawer from "@/components/Partials/SideNavigationDrawer.vue";
import AppLogo from "@/components/Layout/AppLogo.vue";

export default {
  name: "App",
  components: {
    SideNavigationDrawer,
    AppLogo,
  },
};
</script>
