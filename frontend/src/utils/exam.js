/**
 * Enum para lateralidade do exame
 * @enum {string}
 */
export const ExamLaterality = {
  OD: 'OD', // Olho Direito
  OE: 'OE', // Olho Esquerdo
  AO: 'AO'  // Ambos os Olhos
}

/**
 * Enum para grupos de impressão
 * @enum {string}
 */
export const ExamGroup = {
  INDIVIDUAL: 'Individual',
  GRUPO_1: 'Grupo 1',
  GRUPO_2: 'Grupo 2',
  GRUPO_3: 'Grupo 3',
  GRUPO_4: 'Grupo 4',
  GRUPO_5: 'Grupo 5'
}

/**
 * Tipo para representar um exame
 * @typedef {Object} Exam
 * @property {number|string} id - ID único do exame
 * @property {string} name - Nome do exame (obrigatório)
 * @property {ExamLaterality} [laterality] - Lateralidade do exame (opcional)
 * @property {string} comment - Comentário ou observação para o exame (obrigatório)
 * @property {ExamGroup} group - Grupo de impressão do exame (obrigatório)
 */

/**
 * Tipo para representar um pacote de exames
 * @typedef {Object} Package
 * @property {number|string} id - ID único do pacote
 * @property {string} name - Nome do pacote (obrigatório)
 * @property {string} [observations] - Orientações referentes ao pacote (opcional)
 * @property {Exam[]} exams - Conjunto de exames agrupados no pacote (obrigatório)
 */

/**
 * Tipo para representar um item selecionado (pode ser exame ou pacote)
 * @typedef {Object} SelectedItem
 * @property {number|string} id - ID único do item
 * @property {string} name - Nome do item
 * @property {'exam'|'package'} type - Tipo do item (exame ou pacote)
 * @property {ExamLaterality} [laterality] - Lateralidade (apenas para exames)
 * @property {string} [comment] - Comentário (apenas para exames)
 * @property {ExamGroup} [group] - Grupo (apenas para exames)
 * @property {string} [observations] - Observações (apenas para pacotes)
 * @property {Exam[]} [exams] - Lista de exames (apenas para pacotes)
 */

/**
 * Tipo para agrupamento de exames por páginas para impressão
 * @typedef {Object} PrintGroup
 * @property {string} group - Nome do grupo (Individual, Grupo 1, etc.)
 * @property {Exam[]} exams - Lista de exames do grupo
 * @property {number} count - Quantidade de exames no grupo
 */

/**
 * Validações para exame
 */
export const ExamValidation = {
  /**
   * Valida se um exame é válido
   * @param {any} exam - Objeto a ser validado
   * @returns {boolean} - True se válido
   */
  isValidExam(exam) {
    if (!exam || typeof exam !== 'object') return false
    
    // Campos obrigatórios
    if (!exam.name || typeof exam.name !== 'string' || exam.name.trim() === '') {
      return false
    }
    
    // Comment é opcional, mas se presente deve ser string
    if (exam.comment !== null && exam.comment !== undefined && typeof exam.comment !== 'string') {
      return false
    }
    
    if (!exam.group || !Object.values(ExamGroup).includes(exam.group)) {
      return false
    }
    
    // Campo opcional - laterality
    if (exam.laterality !== null && exam.laterality !== undefined) {
      if (!Object.values(ExamLaterality).includes(exam.laterality)) {
        return false
      }
    }
    
    return true
  },
  
  /**
   * Normaliza um exame garantindo que tenha a estrutura correta
   * @param {any} exam - Exame a ser normalizado
   * @returns {Exam|null} - Exame normalizado ou null se inválido
   */
  normalizeExam(exam) {
    if (!this.isValidExam(exam)) return null
    
    return {
      id: exam.id || `temp-${Date.now()}`,
      name: exam.name.trim(),
      laterality: exam.laterality || null,
      comment: exam.comment ? exam.comment.trim() : '',
      group: exam.group
    }
  }
}

/**
 * Validações para pacote
 */
export const PackageValidation = {
  /**
   * Valida se um pacote é válido
   * @param {any} pkg - Objeto a ser validado
   * @returns {boolean} - True se válido
   */
  isValidPackage(pkg) {
    if (!pkg || typeof pkg !== 'object') return false
    
    // Campos obrigatórios
    if (!pkg.name || typeof pkg.name !== 'string' || pkg.name.trim() === '') {
      return false
    }
    
    if (!Array.isArray(pkg.exams)) {
      return false
    }
    
    // Todos os exames do pacote devem ser válidos
    for (const exam of pkg.exams) {
      if (!ExamValidation.isValidExam(exam)) {
        return false
      }
    }
    
    return true
  },
  
  /**
   * Normaliza um pacote garantindo que tenha a estrutura correta
   * @param {any} pkg - Pacote a ser normalizado
   * @returns {Package|null} - Pacote normalizado ou null se inválido
   */
  normalizePackage(pkg) {
    if (!this.isValidPackage(pkg)) return null
    
    return {
      id: pkg.id || `temp-${Date.now()}`,
      name: pkg.name.trim(),
      observations: pkg.observations ? pkg.observations.trim() : null,
      exams: pkg.exams.map(exam => ExamValidation.normalizeExam(exam)).filter(Boolean)
    }
  }
}

/**
 * Utilitários para agrupamento de exames
 */
export const ExamGroupingUtils = {
  /**
   * Agrupa exames por grupo de impressão
   * @param {Exam[]} exams - Lista de exames
   * @returns {PrintGroup[]} - Grupos organizados para impressão
   */
  groupExamsForPrinting(exams) {
    if (!Array.isArray(exams)) return []
    
    const groups = {}
    
    exams.forEach(exam => {
      if (!ExamValidation.isValidExam(exam)) return
      
      const groupName = exam.group || ExamGroup.INDIVIDUAL
      
      if (!groups[groupName]) {
        groups[groupName] = {
          group: groupName,
          exams: [],
          count: 0
        }
      }
      
      groups[groupName].exams.push(exam)
      groups[groupName].count++
    })
    
    // Retorna grupos ordenados (Individual primeiro, depois por ordem numérica)
    return Object.values(groups).sort((a, b) => {
      if (a.group === ExamGroup.INDIVIDUAL) return -1
      if (b.group === ExamGroup.INDIVIDUAL) return 1
      return a.group.localeCompare(b.group)
    })
  },
  
  /**
   * Expande pacotes em exames individuais
   * @param {SelectedItem[]} selectedItems - Lista de itens selecionados
   * @returns {Exam[]} - Lista de todos os exames expandidos
   */
  expandPackagesToExams(selectedItems) {
    if (!Array.isArray(selectedItems)) return []
    
    const allExams = []
    
    selectedItems.forEach(item => {
      if (!item || typeof item !== 'object') return
      
      if (item.type === 'exam') {
        // Item é um exame individual
        const exam = ExamValidation.normalizeExam(item)
        if (exam) allExams.push(exam)
      } else if (item.type === 'package' && Array.isArray(item.exams)) {
        // Item é um pacote - expandir todos os exames
        item.exams.forEach(exam => {
          const normalizedExam = ExamValidation.normalizeExam(exam)
          if (normalizedExam) allExams.push(normalizedExam)
        })
      }
    })
    
    return allExams
  },
  
  /**
   * Cria um pacote de "Exames Avulsos" para exames selecionados individualmente
   * @param {Exam[]} individualExams - Exames selecionados individualmente
   * @returns {Package} - Pacote de exames avulsos
   */
  createIndividualExamsPackage(individualExams) {
    if (!Array.isArray(individualExams)) individualExams = []
    
    return {
      id: 'individual-exams',
      name: 'Exames Avulsos',
      observations: null,
      exams: individualExams.filter(exam => ExamValidation.isValidExam(exam))
    }
  }
}