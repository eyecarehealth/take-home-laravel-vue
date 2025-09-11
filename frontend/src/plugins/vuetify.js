import Vue from 'vue'
import Vuetify from 'vuetify'
import 'vuetify/dist/vuetify.min.css'

Vue.use(Vuetify)

export default new Vuetify({
  theme: {
    themes: {
      light: {
        // Eyecare Health Brand Colors
        primary: '#1e40af', // Deep Blue
        secondary: '#3b82f6', // Bright Blue
        accent: '#06b6d4', // Cyan
        success: '#059669', // Green
        warning: '#d97706', // Orange
        error: '#dc2626', // Red
        info: '#0ea5e9', // Sky Blue
        
        // Supporting Colors
        background: '#f8fafc',
        surface: '#ffffff',
        text: '#1f2937',
        textSecondary: '#6b7280',
        
        // Medical/Clinical Colors
        eyecareBlue: '#1e40af',
        eyecareCyan: '#06b6d4',
        clinicalGreen: '#059669',
        warningAmber: '#f59e0b'
      },
    },
    options: {
      customProperties: true
    }
  },
  icons: {
    iconfont: 'fa', // Fallback para ícones internos do Vuetify
  }
})