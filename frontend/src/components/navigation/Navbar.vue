<template>
    <header>
        <h1>Sistema</h1>
        <nav class="navigation" v-for="item in routesFull" v-bind:key="item.id">
            <NavLink :path="item.path" :label="item.label" :is-active="item.isActive" />
        </nav>
    </header>
</template>

<script>

import { routes } from '@/router';
import NavLink from './NavLink.vue';
import { excludePatchList } from '@/utils/constants/constants.generic';

function resolveRoutesFull() {
    const currentPath = this.$route.path;

    return this.routes
        .filter((router) => !excludePatchList.includes(router.path))
        .map((router) => ({
            ...router,
            isActive: router.path === currentPath
        }))
}

export default {
    name: "NavBar",
    data() {
        return {
            routes: routes
        }
    },
    computed: {
        routesFull: resolveRoutesFull
    },
    components: {
        NavLink
    }
}
</script>

<style scoped>
header {
    display: flex;
    justify-content: start;
    padding: 5px;
    align-items: center;
}

.navigation {
    display: flex;
    gap: 7px;
    margin-left: 20px;
    font-size: 18px;
}
</style>