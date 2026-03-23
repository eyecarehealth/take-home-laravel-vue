<template>
  <div class="main-wrapper">
    <div class="sidebar-overlay" :class="{ 'show': isSidebarOpen }" @click="isSidebarOpen = false"></div>
    <Sidebar :is-open="isSidebarOpen" :class="{ 'mobile-open': isSidebarOpen }" />
    <div class="content-wrapper">
      <main class="p-4">
        <button class="btn btn-light d-lg-none mb-3" @click="isSidebarOpen = !isSidebarOpen">
            <i class="bi bi-list fs-4"></i>
        </button>
        <slot></slot>
      </main>
    </div>
  </div>
</template>

<script>
import Sidebar from '../components/ui/Sidebar.vue';

export default {
  name: 'MainLayout',
  components: {
    Sidebar
  },
  data() {
      return {
          isSidebarOpen: false
      }
  }
}
</script>

<style scoped>
.main-wrapper {
  display: flex;
}

.content-wrapper {
  width: 100%;
  transition: margin-left 0.3s ease;
}

@media (min-width: 992px) {
    .content-wrapper {
        margin-left: 280px;
        width: calc(100% - 280px);
    }
}

.sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1040;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s;
}

.sidebar-overlay.show {
    opacity: 1;
    visibility: visible;
}
</style>