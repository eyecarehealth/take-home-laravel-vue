<template>
    <div class="loading-container">
        <div class="loader"></div>
        <div class="loading-text">
            {{ text ?? "Carregando..." }}
        </div>
    </div>
</template>

<script>
export default {
    name: "LoadingText",
    props: {
        text: {
            type: String,
            default: null
        }
    }
}
</script>

<style scoped>
.loading-container {
    display: flex;
    align-items: center;
    justify-content: start;
    gap: 5px;
}

.loader {
    width: 15px;
    height: 15px;
    border-radius: 100%;
    border: 4px solid #e0e0e0;
    border-top-color: #3457BF;
    animation: spin 0.9s linear infinite;
}

/* texto com fade suave */
.loading-text {
    font-size: 17px;
    font-weight: 600;
    animation: fade 1.2s ease-in-out infinite;
    color: #333;
}

/* rotação */
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}
</style>
