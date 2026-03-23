<template>
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1055;">
        <div class="toast show align-items-center text-white border-0 shadow-sm"
             :class="toastClass" 
             role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body fw-bold">
                    {{ message }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" @click="$emit('close')"></button>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ToastNotification',
    props: {
        message: { type: String, required: true },
        type: { type: String, default: 'success' }
    },
    computed: {
        toastClass() {
            return this.type === 'success' ? 'bg-success' : 'bg-danger';
        }
    },
    mounted() {
        setTimeout(() => {
            this.$emit('close');
        }, 3000);
    }
}
</script>