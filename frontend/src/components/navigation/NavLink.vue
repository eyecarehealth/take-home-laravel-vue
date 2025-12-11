<template>
    <router-link :class="['nav-link', { 'is-active-link': isActive }]" :to="path">{{ label }}</router-link>
</template>

<script>
    
var props = {
    path: String,
    label: String,
    isActive: Boolean
};

export default {
    name: "NavLink",
    props
}

</script>

<style scoped>
.nav-link {
    text-decoration: none;
    color: #3457BF;
    padding: 10%;
    border-radius: 7px;
}

.is-active-link {
    background: #274dc02a;
}
</style>