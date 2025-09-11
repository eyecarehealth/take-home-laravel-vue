/**
 * Configurações da aplicação
 */
export const API_CONFIG = {
  BASE_URL: 'http://localhost:8000',
  ENDPOINTS: {
    EXAMS: '/api/exams',
    EXAMS_QUICK: '/api/exams-quick',
    PACKAGES: '/api/packages',
    GENERATE_PDF: '/api/generate-pdf',
    HEALTH: '/api/health'
  },
  TIMEOUT: 5000
}

/**
 * Constrói URL completa para um endpoint
 * @param {string} endpoint - Endpoint da API
 * @returns {string} URL completa
 */
export function buildApiUrl(endpoint) {
  return `${API_CONFIG.BASE_URL}${endpoint}`
}

/**
 * Configurações de timeout para diferentes operações
 */
export const TIMEOUTS = {
  QUICK_REQUEST: 3000,
  STANDARD_REQUEST: 5000,
  PDF_GENERATION: 30000
}
