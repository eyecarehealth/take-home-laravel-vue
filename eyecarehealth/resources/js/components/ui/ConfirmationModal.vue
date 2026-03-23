<template>
    <div class="modal fade show" tabindex="-1" :style="{ display: 'block', background: 'rgba(0,0,0,0.5)', zIndex: zIndex }" role="dialog">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark">{{ title }}</h5>
                    <button type="button" class="btn-close" @click="$emit('cancel')"></button>
                </div>
                <div class="modal-body text-secondary">
                    {{ message }}
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light text-secondary fw-bold" @click="$emit('cancel')">Cancelar</button>
                    <button type="button" class="btn btn-primary fw-bold px-4" @click="$emit('confirm')">Confirmar</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ConfirmationModal',
    props: {
        title: { type: String, default: 'Confirmação' },
        message: { type: String, required: true },
        zIndex: { type: Number, default: 1055 }
    }
}
</script>