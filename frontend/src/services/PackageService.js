import axios from 'axios'
import { buildApiUrl, API_CONFIG, TIMEOUTS } from '../utils/config.js'

class PackageService {
  constructor() {
    this.cache = {
      packages: null,
      lastFetch: null,
      cacheTimeout: 30000 // 30 segundos
    }
  }

  /**
   * Carrega pacotes da API com cache
   * @param {boolean} withExams - Se deve carregar exames dos pacotes
   * @returns {Promise<Array>} Lista de pacotes
   */
  async getPackages(withExams = false) {
    const now = Date.now()
    const cacheKey = `packages_${withExams ? 'with_exams' : 'basic'}`
    
    // Verifica se o cache ainda é válido
    if (this.cache[cacheKey] && this.cache.lastFetch && 
        (now - this.cache.lastFetch) < this.cache.cacheTimeout) {
      return this.cache[cacheKey]
    }

    try {
      const params = withExams ? { with_exams: true } : {}
      const response = await axios.get(buildApiUrl(API_CONFIG.ENDPOINTS.PACKAGES), {
        params,
        timeout: TIMEOUTS.STANDARD_REQUEST
      })
      
      if (Array.isArray(response.data)) {
        this.cache[cacheKey] = response.data
        this.cache.lastFetch = now
        return response.data
      } else if (response.data && response.data.data) {
        // Para respostas paginadas
        this.cache[cacheKey] = response.data.data
        this.cache.lastFetch = now
        return response.data.data
      } else {
        this.cache[cacheKey] = []
        this.cache.lastFetch = now
        return []
      }
    } catch (error) {
      console.error('Erro ao carregar pacotes:', error)
      return this.cache[cacheKey] || []
    }
  }

  /**
   * Cria um novo pacote
   * @param {Object} packageData - Dados do pacote
   * @returns {Promise<Object>} Pacote criado
   */
  async createPackage(packageData) {
    try {
      const response = await axios.post(buildApiUrl(API_CONFIG.ENDPOINTS.PACKAGES), packageData, {
        timeout: TIMEOUTS.STANDARD_REQUEST
      })
      
      // Limpa o cache para forçar reload
      this.clearCache()
      
      return response.data
    } catch (error) {
      console.error('Erro ao criar pacote:', error)
      throw error
    }
  }

  /**
   * Atualiza um pacote existente
   * @param {number} packageId - ID do pacote
   * @param {Object} packageData - Dados atualizados do pacote
   * @returns {Promise<Object>} Pacote atualizado
   */
  async updatePackage(packageId, packageData) {
    try {
      const response = await axios.put(buildApiUrl(`${API_CONFIG.ENDPOINTS.PACKAGES}/${packageId}`), packageData, {
        timeout: TIMEOUTS.STANDARD_REQUEST
      })
      
      // Limpa o cache para forçar reload
      this.clearCache()
      
      return response.data
    } catch (error) {
      console.error('Erro ao atualizar pacote:', error)
      throw error
    }
  }

  /**
   * Exclui um pacote
   * @param {number} packageId - ID do pacote
   * @returns {Promise<void>}
   */
  async deletePackage(packageId) {
    try {
      await axios.delete(buildApiUrl(`${API_CONFIG.ENDPOINTS.PACKAGES}/${packageId}`), {
        timeout: TIMEOUTS.STANDARD_REQUEST
      })
      
      // Limpa o cache para forçar reload
      this.clearCache()
    } catch (error) {
      console.error('Erro ao excluir pacote:', error)
      throw error
    }
  }

  /**
   * Busca um pacote específico
   * @param {number} packageId - ID do pacote
   * @returns {Promise<Object>} Pacote encontrado
   */
  async getPackage(packageId) {
    try {
      const response = await axios.get(buildApiUrl(`${API_CONFIG.ENDPOINTS.PACKAGES}/${packageId}`), {
        timeout: TIMEOUTS.STANDARD_REQUEST
      })
      
      return response.data
    } catch (error) {
      console.error('Erro ao buscar pacote:', error)
      throw error
    }
  }

  /**
   * Limpa o cache
   */
  clearCache() {
    this.cache.packages = null
    this.cache.packages_with_exams = null
    this.cache.lastFetch = null
  }

  /**
   * Força o reload dos pacotes
   * @param {boolean} withExams - Se deve carregar exames dos pacotes
   * @returns {Promise<Array>} Lista atualizada de pacotes
   */
  async forceReload(withExams = false) {
    this.clearCache()
    return await this.getPackages(withExams)
  }
}

// Exporta uma instância singleton
export default new PackageService()
