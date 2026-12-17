(function () {
  'use strict'

  const phoneInput = document.getElementById('whatsapp_button_phone_number')
  const preview = document.getElementById('whatsapp_button_phone_preview')

  if (!phoneInput || !preview) {
    return
  }

  const formatPreview = (raw) => {
    const digits = String(raw || '').replace(/\D+/g, '')
    if (!digits) {
      return ''
    }

    if (digits.startsWith('48') && digits.length === 11) {
      return `+48 ${digits.slice(2, 5)} ${digits.slice(5, 8)} ${digits.slice(8, 11)}`
    }

    if (digits.startsWith('49') && digits.length === 12) {
      return `+49 ${digits.slice(2, 5)} ${digits.slice(5, 8)} ${digits.slice(8, 12)}`
    }

    return `+${digits}`
  }

  const updatePreview = () => {
    const formatted = formatPreview(phoneInput.value)
    if (!formatted) {
      preview.textContent = preview.getAttribute('data-empty-label') || ''
      preview.classList.add('is-empty')
      return
    }

    preview.textContent = formatted
    preview.classList.remove('is-empty')
  }

  phoneInput.addEventListener('input', updatePreview)
  updatePreview()
})()
