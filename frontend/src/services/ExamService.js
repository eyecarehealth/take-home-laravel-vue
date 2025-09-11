import axios from 'axios'
import { buildApiUrl, API_CONFIG, TIMEOUTS } from '../utils/config.js'

class ExamService {
  constructor() {
    this.cache = {
      exams: null,
      lastFetch: null,
      cacheTimeout: 30000 // 30 segundos
    }
  }

  /**
   * Carrega exames da API com cache
   * @returns {Promise<Array>} Lista de exames
   */
  async getExams() {
    const now = Date.now()
    
    // Verifica se o cache ainda é válido
    if (this.cache.exams && this.cache.lastFetch && 
        (now - this.cache.lastFetch) < this.cache.timeout) {
      return this.cache.exams
    }

    try {
      const response = await axios.get(buildApiUrl(API_CONFIG.ENDPOINTS.EXAMS_QUICK), {
        timeout: TIMEOUTS.STANDARD_REQUEST
      })
      
      if (Array.isArray(response.data)) {
        // Remove duplicatas baseado no nome
        const uniqueExams = response.data.filter((exam, index, self) =>
          index === self.findIndex(e => e.name === exam.name)
        )
        
        // Atualiza cache
        this.cache.exams = uniqueExams
        this.cache.lastFetch = now
        
        return uniqueExams
      } else {
        this.cache.exams = []
        this.cache.lastFetch = now
        return []
      }
    } catch (error) {
      console.error('Erro ao carregar exames:', error)
      return this.cache.exams || []
    }
  }

  /**
   * Adiciona um novo exame ao cache
   * @param {Object} newExam - Novo exame criado
   */
  addExamToCache(newExam) {
    if (this.cache.exams) {
      // Verifica se o exame já existe
      const exists = this.cache.exams.find(exam => exam.id === newExam.id)
      if (!exists) {
        this.cache.exams.push({
          id: newExam.id,
          name: newExam.name
        })
      }
    }
  }

  /**
   * Limpa o cache
   */
  clearCache() {
    this.cache.exams = null
    this.cache.lastFetch = null
  }

  /**
   * Força o reload dos exames
   * @returns {Promise<Array>} Lista atualizada de exames
   */
  async forceReload() {
    this.clearCache()
    return await this.getExams()
  }
}

// Exporta uma instância singleton
export default new ExamService()
