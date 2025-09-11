<template>
  <i :class="iconClass" :style="iconStyle"></i>
</template>

<script>
export default {
  name: 'PrimeIcon',
  props: {
    icon: {
      type: String,
      required: true
    },
    size: {
      type: [String, Number],
      default: '1rem'
    },
    color: {
      type: String,
      default: 'inherit'
    }
  },
  computed: {
    iconClass() {
      return `pi ${this.icon}`
    },
    iconStyle() {
      return {
        fontSize: typeof this.size === 'number' ? `${this.size}px` : this.size,
        color: this.color
      }
    }
  }
}
</script>

<style scoped>
.pi {
  display: inline-block;
  line-height: 1;
}
</style>
