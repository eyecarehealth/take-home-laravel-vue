<template>
  <div id="app">
    <div class="flex justify-center">
      <img alt="Vue logo" src="./assets/logo.png" />
    </div>
    <RequestExams />
  </div>
</template>

<script>
import RequestExams from "./components/RequestExams.vue";

export default {
  name: "App",
  components: {
    RequestExams,
  },
  mounted() {
    document.title = "Eyecare Health";
  },
};
</script>

<style scoped>
img {
  width: 200px;
}
</style>
