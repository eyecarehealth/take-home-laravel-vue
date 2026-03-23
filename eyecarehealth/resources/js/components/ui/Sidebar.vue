<template>
    <div class="sidebar d-flex flex-column flex-shrink-0 px-3 py-4 text-white" :class="{ 'mobile-open': isOpen }">
        <div class="brand-area mb-1 d-flex justify-content-center align-items-center">
             <img src="/images/logo.png" alt="Eyecare" class="logo-img">
        </div>
        <ul class="nav nav-pills flex-column mb-auto">
             <li class="nav-item mb-2">
                <a href="/" class="nav-link d-flex align-items-center py-3 shadow-sm" :class="{ active: currentPath === '/' }">
                    <i class="bi bi-file-medical me-3 fs-5"></i>
                    <span class="fs-6 fw-bold">Consulta</span>
                </a>
             </li>
            <li class="nav-item mb-2">
                <a href="/exams" class="nav-link d-flex align-items-center py-3 shadow-sm" :class="{ active: currentPath === '/exams' }">
                    <i class="bi bi-grid-fill me-3 fs-5"></i>
                    <span class="fs-6 fw-bold">Exames</span>
                </a>
             </li>
        </ul>
    </div>
</template>

<script>
export default {
    name: 'Sidebar',
    props: {
        isOpen: {
            type: Boolean,
            default: false
        }
    },
    data() {
        return {
            currentPath: window.location.pathname
        }
    }
}
</script>

<style scoped>
.sidebar {
    width: 280px;
    height: 100vh;
    background-color: #0c1d59;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1050;
    transition: all 0.3s ease-in-out;
    box-shadow: 4px 0 10px rgba(0,0,0,0.1);
}

.brand-area {
    min-height: 80px; 
    display: flex;
    justify-content: center;
}

.logo-img {
    max-height: 120px;
    max-width: 100%;
    width: auto;
    object-fit: contain;
}

.nav-link.active {
    background-color: #305bf2;
    font-weight: 600;
    border-radius: 12px;
    color: #fff !important;
    box-shadow: 0 4px 12px rgba(48, 91, 242, 0.3);
}
.nav-link {
    color: #aeb4d1 !important;
    transition: all 0.2s;
    border-radius: 12px;
    margin-bottom: 5px;
}

.nav-link:hover:not(.active) {
    color: #fff !important;
    background-color: rgba(255, 255, 255, 0.08); 
    transform: translateX(5px);
}

@media (max-width: 991px) {
    .sidebar {
        left: -280px;
    }
    
    .sidebar.mobile-open {
        left: 0;
    }
}
</style>