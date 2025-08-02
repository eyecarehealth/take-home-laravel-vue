<template>
  <v-navigation-drawer
    :app="true"
    :permanent="true"
    :mini-variant="true"
    width="56"
    class="drawer primary darken-4"
  >
    <v-list dense nav>
      <v-list-item link>
        <v-list-item-icon>
          <v-img max-width="30px" src="./eyecare-symbol.webp" />
        </v-list-item-icon>
      </v-list-item>
      <v-divider class="py-2" />
      <v-list-item link>
        <v-list-item-icon>
          <LayoutGrid :size="24" color="white" />
        </v-list-item-icon>
      </v-list-item>
      <v-list-item link>
        <v-list-item-icon>
          <Users :size="24" color="white" />
        </v-list-item-icon>
      </v-list-item>
      <v-list-item link>
        <v-list-item-icon>
          <CalendarDays :size="24" color="white" />
        </v-list-item-icon>
      </v-list-item>
      <v-list-item link>
        <v-list-item-icon>
          <File :size="24" color="white" />
        </v-list-item-icon>
      </v-list-item>
      <v-list-item link>
        <v-list-item-icon>
          <Clipboard :size="24" color="white" />
        </v-list-item-icon>
      </v-list-item>
      <v-list-item link>
        <v-list-item-icon>
          <Glasses :size="24" color="white" />
        </v-list-item-icon>
      </v-list-item>
      <v-list-item link>
        <v-list-item-icon>
          <DollarSign :size="24" color="white" />
        </v-list-item-icon>
      </v-list-item>
      <v-list-item link>
        <v-list-item-icon>
          <Box :size="24" color="white" />
        </v-list-item-icon>
      </v-list-item>
    </v-list>
    <v-spacer />
    <slot name="footer" />
  </v-navigation-drawer>
</template>

<script>
import {
  LayoutGrid,
  Users,
  CalendarDays,
  File,
  Clipboard,
  Glasses,
  DollarSign,
  Box,
} from "lucide-vue";

export default {
  name: "SideNavigationDrawer",
  components: {
    LayoutGrid,
    Users,
    CalendarDays,
    File,
    Clipboard,
    Glasses,
    DollarSign,
    Box,
  },
  props: {
    right: {
      type: Boolean,
      default: false,
    },
    border: {
      type: Boolean,
      default: false,
    },
    iconColor: {
      type: String,
      default: "white",
    },
  },
};
</script>

<style scoped>
.drawer {
  overflow-y: hidden;
  display: flex;
  flex-direction: column;
}
.v-list-item {
  user-select: none;
  cursor: not-allowed;
}
.v-list-item:hover {
  background-color: var(--v-primary-darken3);
}
.v-list-item svg {
  stroke: var(--v-primary-lighten1) !important;
}
</style>
