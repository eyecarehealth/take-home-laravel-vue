<template>
  <div>
    <h1>{{ mensagem }}</h1>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'HelloWorld',
  data() {
    return {
      mensagem: 'Carregando...'
    }
  },
  mounted() {
    axios.get('http://127.0.0.1:8000/api/hello')
        .then(response => {
          this.mensagem = response.data.message;
        })
        .catch(error => {
          this.mensagem = 'Erro ao conectar com o backend';
          console.error(error);
        });
  }
}
</script>
