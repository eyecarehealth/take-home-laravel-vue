import axios from 'axios'
import { buildApiUrl, API_CONFIG, TIMEOUTS } from '../utils/config.js'

class PDFService {
  /**
   * Gera PDF de solicitação de exames
   * @param {Object} data - Dados para geração do PDF
   * @returns {Promise<void>}
   */
  async generateExamReports(data) {
    try {
      const response = await axios.post(buildApiUrl(API_CONFIG.ENDPOINTS.GENERATE_PDF), data, {
        responseType: 'json',
        timeout: TIMEOUTS.PDF_GENERATION
      })
      
      if (response.data.multiple_pdfs) {
        // Múltiplos PDFs
        response.data.pdfs.forEach((pdfData) => {
          this.downloadPDF(pdfData.pdf, `solicitacao-exames-${pdfData.group}.pdf`)
        })
      } else {
        // PDF único
        const pdfResponse = await axios.post(buildApiUrl(API_CONFIG.ENDPOINTS.GENERATE_PDF), data, {
          responseType: 'blob',
          timeout: TIMEOUTS.PDF_GENERATION
        })
        
        this.downloadBlob(pdfResponse.data, 'solicitacao-exames.pdf')
      }
    } catch (error) {
      console.error('Erro ao gerar PDF:', error)
      throw new Error('Erro ao gerar o PDF. Verifique o console para mais detalhes.')
    }
  }

  /**
   * Faz download de um PDF em base64
   * @param {string} base64Data - Dados do PDF em base64
   * @param {string} filename - Nome do arquivo
   */
  downloadPDF(base64Data, filename) {
    try {
      const byteCharacters = atob(base64Data)
      const byteNumbers = new Array(byteCharacters.length)
      
      for (let i = 0; i < byteCharacters.length; i++) {
        byteNumbers[i] = byteCharacters.charCodeAt(i)
      }
      
      const byteArray = new Uint8Array(byteNumbers)
      const blob = new Blob([byteArray], { type: 'application/pdf' })
      
      this.downloadBlob(blob, filename)
    } catch (error) {
      console.error('Erro ao processar PDF:', error)
      throw new Error('Erro ao processar o PDF.')
    }
  }

  /**
   * Faz download de um blob
   * @param {Blob} blob - Blob do arquivo
   * @param {string} filename - Nome do arquivo
   */
  downloadBlob(blob, filename) {
    const url = window.URL.createObjectURL(blob)
    const link = document.createElement('a')
    link.href = url
    link.download = filename
    
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    
    window.URL.revokeObjectURL(url)
  }
}

// Exporta uma instância singleton
export default new PDFService()
