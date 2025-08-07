<template>
  <div id="app">
    <ExamRequest />
  </div>
</template>

<script>



import ExamRequest from './components/ExamRequest.vue'

export default {
  name: 'App',
  components: {
    ExamRequest
  }
}
</script>

<style>
#app {
  font-family: Avenir, Helvetica, Arial, sans-serif;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  text-align: center;
  color: #2c3e50;
  margin-top: 60px;
}
</style>
