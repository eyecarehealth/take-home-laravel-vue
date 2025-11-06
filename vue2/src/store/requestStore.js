import Vue from 'vue'
import http from '../services/http'
import { toLocalDateTimeInput, toISO } from '../utils/datetime'

const state = Vue.observable({
  exams: [],
  packages: [],
  request: {
    id: null,
    patient_name: '',
    patient_document: '',
    doctor_name: '',
    doctor_document: '',
    requested_at: toLocalDateTimeInput(),
    observations: '',
    items: []
  },
  loading: {
    exams: false,
    packages: false,
    request: false,
    print: false
  },
  notifications: []
})

function pushNotification({ type = 'info', message }) {
  const entry = {
    id: Date.now() + Math.random(),
    type,
    message
  }

  state.notifications.push(entry)

  setTimeout(() => {
    dismissNotification(entry.id)
  }, 4000)

  return entry
}

function dismissNotification(id) {
  state.notifications = state.notifications.filter((note) => note.id !== id)
}

function handleError(error, fallbackMessage) {
  const message =
    error?.response?.data?.message ||
    error?.message ||
    fallbackMessage ||
    'Ocorreu um erro inesperado.'

  pushNotification({ type: 'error', message })
  console.error(message, error)
}

function setRequest(data) {
  Object.assign(state.request, {
    id: data.id ?? null,
    patient_name: data.patient_name ?? '',
    patient_document: data.patient_document ?? '',
    doctor_name: data.doctor_name ?? '',
    doctor_document: data.doctor_document ?? '',
    requested_at: data.requested_at
      ? toLocalDateTimeInput(data.requested_at)
      : toLocalDateTimeInput(),
    observations: data.observations ?? '',
    items: data.items ?? []
  })
}

async function fetchExams(query = '') {
  state.loading.exams = true
  try {
    const response = await http.get('/exams', {
      params: query ? { q: query, all: true } : { all: true }
    })
    state.exams = response.data.data ?? response.data
  } catch (error) {
    handleError(error, 'Não foi possível carregar os exames.')
  } finally {
    state.loading.exams = false
  }
}

async function fetchPackages(query = '') {
  state.loading.packages = true
  try {
    const response = await http.get('/exam-packages', {
      params: query ? { q: query, all: true } : { all: true }
    })
    state.packages = response.data.data ?? response.data
  } catch (error) {
    handleError(error, 'Não foi possível carregar os pacotes.')
  } finally {
    state.loading.packages = false
  }
}

async function loadRequest(requestId) {
  if (!requestId) return
  state.loading.request = true
  try {
    const response = await http.get(`/exam-requests/${requestId}`)
    setRequest(response.data.data ?? response.data)
  } catch (error) {
    handleError(error, 'Não foi possível carregar a solicitação.')
  } finally {
    state.loading.request = false
  }
}

function serializeItems() {
  return state.request.items.map((item) => ({
    exam_id: item.exam_id,
    exam_package_id: item.exam_package_id,
    exam_package_item_id: item.exam_package_item_id,
    name_snapshot: item.name_snapshot,
    group: item.group,
    laterality: item.laterality,
    comment: item.comment,
    package_name_snapshot: item.package_name_snapshot
  }))
}

async function saveRequest(includeItems = false) {
  state.loading.request = true
  try {
    const payload = {
      patient_name: state.request.patient_name,
      patient_document: state.request.patient_document,
      doctor_name: state.request.doctor_name,
      doctor_document: state.request.doctor_document,
      requested_at: toISO(state.request.requested_at) ?? new Date().toISOString(),
      observations: state.request.observations
    }

    if (includeItems) {
      payload.items = serializeItems()
    }

    let response
    if (state.request.id) {
      response = await http.put(`/exam-requests/${state.request.id}`, payload)
    } else {
      response = await http.post('/exam-requests', payload)
    }

    const data = response.data.data ?? response.data
    setRequest(data)
    return data
  } catch (error) {
    handleError(error, 'Não foi possível salvar a solicitação.')
    throw error
  } finally {
    state.loading.request = false
  }
}

async function addExamItem(examId, overrides = {}) {
  if (!state.request.id) {
    await saveRequest()
  }

  try {
    const response = await http.post(`/exam-requests/${state.request.id}/items`, {
      exam_id: examId,
      ...overrides
    })

    const item = response.data.data ?? response.data
    state.request.items.push(item)
    pushNotification({ type: 'success', message: 'Exame adicionado à solicitação.' })
    return item
  } catch (error) {
    handleError(error, 'Não foi possível adicionar o exame.')
    throw error
  }
}

async function addPackage(packageId) {
  if (!state.request.id) {
    await saveRequest()
  }

  try {
    const response = await http.post(`/exam-requests/${state.request.id}/packages/${packageId}`)
    const items = response.data.data ?? response.data

    state.request.items.push(...items)
    pushNotification({ type: 'success', message: 'Pacote adicionado à solicitação.' })
    return items
  } catch (error) {
    handleError(error, 'Não foi possível adicionar o pacote.')
    throw error
  }
}

async function createExam(examData) {
  state.loading.exams = true
  try {
    const response = await http.post('/exams', examData)
    const exam = response.data.data ?? response.data
    state.exams.push(exam)
    pushNotification({ type: 'success', message: 'Exame cadastrado com sucesso.' })
    return exam
  } catch (error) {
    handleError(error, 'Não foi possível cadastrar o exame.')
    throw error
  } finally {
    state.loading.exams = false
  }
}

async function createPackage(packageData) {
  state.loading.packages = true
  try {
    const response = await http.post('/exam-packages', packageData)
    const examPackage = response.data.data ?? response.data
    state.packages.push(examPackage)
    pushNotification({ type: 'success', message: 'Pacote cadastrado com sucesso.' })
    return examPackage
  } catch (error) {
    handleError(error, 'Não foi possível cadastrar o pacote.')
    throw error
  } finally {
    state.loading.packages = false
  }
}

async function removeItem(itemId) {
  if (!state.request.id) return

  try {
    await http.delete(`/exam-requests/${state.request.id}/items/${itemId}`)
    state.request.items = state.request.items.filter((item) => item.id !== itemId)
    pushNotification({ type: 'info', message: 'Exame removido.' })
  } catch (error) {
    handleError(error, 'Não foi possível remover o exame.')
    throw error
  }
}

function groupedItems() {
  const groups = {}

  state.request.items.forEach((item) => {
    const groupKey = item.group || 'Sem grupo'
    const packageKey = item.package_name_snapshot || 'Exames avulsos'

    if (!groups[groupKey]) {
      groups[groupKey] = {}
    }

    if (!groups[groupKey][packageKey]) {
      groups[groupKey][packageKey] = []
    }

    groups[groupKey][packageKey].push(item)
  })

  return groups
}

async function updateItem(itemId, changes) {
  const index = state.request.items.findIndex((item) => item.id === itemId)
  if (index === -1) {
    return
  }

  state.request.items.splice(index, 1, {
    ...state.request.items[index],
    ...changes
  })

  if (state.request.id) {
    try {
      await saveRequest(true)
    } catch (error) {
      handleError(error, 'Não foi possível atualizar o exame.')
      throw error
    }
  }
}

async function downloadPdf() {
  if (!state.request.id) {
    await saveRequest()
  }

  state.loading.print = true
  try {
    const response = await http.get(`/exam-requests/${state.request.id}/pdf`, {
      responseType: 'blob'
    })

    const blob = new Blob([response.data], { type: 'application/pdf' })
    const url = window.URL.createObjectURL(blob)
    const link = document.createElement('a')
    link.href = url
    link.setAttribute(
      'download',
      `solicitacao-${state.request.patient_name || 'paciente'}.pdf`
    )
    document.body.appendChild(link)
    link.click()
    link.remove()
    window.URL.revokeObjectURL(url)
    pushNotification({ type: 'success', message: 'PDF gerado com sucesso.' })
  } catch (error) {
    handleError(error, 'Não foi possível gerar o PDF.')
    throw error
  } finally {
    state.loading.print = false
  }
}

export default {
  state,
  pushNotification,
  dismissNotification,
  fetchExams,
  fetchPackages,
  loadRequest,
  saveRequest,
  addExamItem,
  addPackage,
  createExam,
  createPackage,
  removeItem,
  updateItem,
  groupedItems,
  downloadPdf
}
