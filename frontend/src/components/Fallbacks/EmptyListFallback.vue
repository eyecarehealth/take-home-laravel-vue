<template>
    <p class="fallback-empty">{{ text ?? defaultMessage }}</p>
</template>

<script>
export default {
    name: 'EmptyListFallback',  
    props: {
        text: String
    }, 
    computed: {
        defaultMessage() {
            return "Ops, parece que ainda não temos nada por aqui!"
        }
    }
}
</script>

<style>
.fallback-empty {
    text-align: left;
    font-weight: bold;
    font-size: 18px;
}
</style>