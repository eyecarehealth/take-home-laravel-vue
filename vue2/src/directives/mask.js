const maskers = {
  cpf(value = '') {
    const digits = value.replace(/\D/g, '').slice(0, 11)
    const parts = []
    if (digits.length > 0) parts.push(digits.slice(0, 3))
    if (digits.length > 3) parts.push(digits.slice(3, 6))
    if (digits.length > 6) parts.push(digits.slice(6, 9))

    let masked = ''
    if (parts.length) masked = parts[0]
    if (parts.length > 1) masked += '.' + parts[1]
    if (parts.length > 2) masked += '.' + digits.slice(6, 9)
    if (digits.length > 9) masked += '-' + digits.slice(9, 11)

    return masked
  },
  crm(value = '') {
    const clean = value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 12)
    const letters = clean.replace(/[^A-Z]/g, '')
    const digits = clean.replace(/[^0-9]/g, '').slice(0, 6)
    const prefix = letters.slice(0, 3)
    const uf = letters.slice(3, 5)

    let masked = ''
    if (prefix) masked += prefix
    if (uf) masked += '/' + uf
    if (digits) masked += (masked ? ' ' : '') + digits

    return masked || clean
  }
}

function applyMask(value, type) {
  const masker = maskers[type]
  if (!masker) {
    return value
  }
  return masker(value)
}

export default {
  bind(el, binding) {
    const type = binding.value
    const handler = (event) => {
      const { value } = event.target
      const masked = applyMask(value, type)
      if (masked !== value) {
        event.target.value = masked
        event.target.dispatchEvent(new Event('input', { bubbles: true }))
      }
    }

    el.__maskHandler__ = handler
    el.addEventListener('input', handler)

    const masked = applyMask(el.value, type)
    if (masked !== el.value) {
      el.value = masked
      el.dispatchEvent(new Event('input', { bubbles: true }))
    }
  },
  unbind(el) {
    if (el.__maskHandler__) {
      el.removeEventListener('input', el.__maskHandler__)
      delete el.__maskHandler__
    }
  }
}
