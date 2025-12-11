<template>
  <div class="modal-backdrop" v-if="isOpen">
    <div class="modal-content" :style="{ width }">
      <header class="modal-header">
        <slot name="header">Título padrão</slot>

        <button class="btn-close" @click="close">×</button>
      </header>
      
      <section v-if="$slots.section" class="modal-section">
        <slot name="section"></slot>
      </section>

      <footer v-if="$slots.footer" class="modal-footer">
        <slot name="footer"></slot>
      </footer>
    </div>
  </div>
</template>

<script>
export default {
  name: "ModalComponent",
  props: {
    isOpen: Boolean,
    width: { type: String, default: "420px" } 
  },
  methods: {
    close() {
      this.$emit("close");
    },
  },
};
</script>

<style>
.modal-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.4);
  display: flex;
  justify-content: center;
  align-items: center;

  animation: fadeIn 0.25s ease;
}

.modal-content {
  background: #fff;
  border-radius: 10px;
  overflow: hidden;
  animation: slideIn 0.25s ease;
  box-shadow: 0 10px 30px rgba(0,0,0,0.25);
}


.modal-body {
  padding: 20px;
  font-size: 15px;
}

.modal-header {
  padding: 5px 20px;
  border-bottom: 1px solid #eee;
  color: #444;
  font-weight: bold;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.modal-footer {
  padding: 15px;
  border-top: 1px solid #eee;
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}


.modal-section {
  padding: 20px;
}

.btn-close {
  background: transparent;
  border: none;
  font-size: 22px;
  font-weight: bold;
  cursor: pointer;
  color: #888;
  transition: 0.2s;
}

.btn-close:hover {
  color: #333;
}

</style>
