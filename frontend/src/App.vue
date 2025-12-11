<template>
  <div id="app">
    <Navbar />
     <router-view />
  </div>
</template>

<script>
import Navbar from './components/navigation/Navbar.vue';

export default {
  name: 'App',
  components: {
    Navbar
  },
}
</script>

<style>
#app {
  font-family: Avenir, Helvetica, Arial, sans-serif;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  color: #2c3e50;
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

button {
  padding: 8px;
  outline: none;
  border: 0.5px solid #80808040;
  border-radius: 5px;
  cursor: pointer;
}


.btn-primary {
  background: #6251f9;
  color: white;
  border: none;
  padding: 8px 14px;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
}

.btn-outline {
  background: white;
  color: #6251f9;
  border: 1px solid #6251f9;
  padding: 8px 14px;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
}

.btn-danger {
  background: #ff4a4f;
  color: white;
  border: none;
  padding: 6px 10px;
  border-radius: 6px;
  cursor: pointer;
}

input,
select,
textarea {
    padding: 8px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
</style>
