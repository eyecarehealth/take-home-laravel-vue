<template>
  <v-app>
    <ExamRequestComponent />
  </v-app>
</template>

<script>
import ExamRequestComponent from './components/screens/ExamRequestComponent.vue'

export default {
  name: 'App',
  components: {
    ExamRequestComponent
  }
}
</script>

<style>
html {
  overflow-y: auto;
}

body {
  font-family: 'Arial', 'Helvetica', sans-serif;
  background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}
</style>
