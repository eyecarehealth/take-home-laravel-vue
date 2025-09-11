import { shallowMount } from '@vue/test-utils'
import ExamRequestComponent from '@/components/ExamRequestComponent.vue'

// Mock the child components to avoid dependency issues
jest.mock('@/components/ExamSelectionModal.vue', () => ({
  name: 'ExamSelectionModal',
  template: '<div></div>'
}))

jest.mock('@/components/PackageSelectionModal.vue', () => ({
  name: 'PackageSelectionModal', 
  template: '<div></div>'
}))

jest.mock('@/components/PackageCreateModal.vue', () => ({
  name: 'PackageCreateModal',
  template: '<div></div>'
}))

describe('ExamRequestComponent', () => {
  let wrapper

  beforeEach(() => {
    wrapper = shallowMount(ExamRequestComponent, {
      stubs: {
        'ExamSelectionModal': { template: '<div></div>' },
        'PackageSelectionModal': { template: '<div></div>' },
        'PackageCreateModal': { template: '<div></div>' }
      }
    })
  })

  afterEach(() => {
    if (wrapper) {
      wrapper.destroy()
    }
  })

  it('renders correctly', () => {
    expect(wrapper.exists()).toBe(true)
    expect(wrapper.find('h1').text()).toBe('Solicitação de Exames')
  })

  it('displays patient information', () => {
    const patientInfo = wrapper.find('.patient-info')
    expect(patientInfo.exists()).toBe(true)
    expect(patientInfo.text()).toContain('João Silva')
    expect(patientInfo.text()).toContain('Dr. Maria Santos')
    expect(patientInfo.text()).toContain('12345-SP')
  })

  it('shows empty state when no items selected', () => {
    expect(wrapper.vm.selectedItems).toEqual([])
    const emptyState = wrapper.find('.empty-state')
    expect(emptyState.exists()).toBe(true)
    expect(emptyState.text()).toContain('Nenhum exame selecionado')
  })

  it('has all action buttons', () => {
    const buttons = wrapper.findAll('.action-buttons .btn')
    expect(buttons).toHaveLength(4)
    
    const buttonTexts = buttons.wrappers.map(btn => btn.text())
    expect(buttonTexts).toContain('Selecionar Exames')
    expect(buttonTexts).toContain('Pacote de Exames')
    expect(buttonTexts).toContain('Novo Pacote de Exames')
    expect(buttonTexts).toContain('Imprimir PDF')
  })

  it('disables PDF button when no items selected', () => {
    const pdfButton = wrapper.findAll('.btn').wrappers.find(btn => 
      btn.text().includes('Imprimir PDF')
    )
    expect(pdfButton.attributes('disabled')).toBeDefined()
  })

  it('opens exam modal when button clicked', async () => {
    const examButton = wrapper.findAll('.btn').wrappers.find(btn =>
      btn.text().includes('Selecionar Exames')
    )
    
    await examButton.trigger('click')
    
    expect(wrapper.vm.showExamModal).toBe(true)
  })

  it('opens package modal when button clicked', async () => {
    const packageButton = wrapper.findAll('.btn').wrappers.find(btn =>
      btn.text().includes('Pacote de Exames')
    )
    
    await packageButton.trigger('click')
    
    expect(wrapper.vm.showPackageModal).toBe(true)
  })

  it('opens create package modal when button clicked', async () => {
    const createButton = wrapper.findAll('.btn').wrappers.find(btn =>
      btn.text().includes('Novo Pacote de Exames')
    )
    
    await createButton.trigger('click')
    
    expect(wrapper.vm.showCreatePackageModal).toBe(true)
  })

  it('adds selected exams to list', () => {
    const mockExams = [
      {
        id: 1,
        name: 'Fundoscopia',
        laterality: 'AO',
        comment: 'Teste',
        group: 'Individual'
      }
    ]

    wrapper.vm.addSelectedExams(mockExams)

    expect(wrapper.vm.selectedItems).toHaveLength(1)
    expect(wrapper.vm.selectedItems[0].type).toBe('exam')
    expect(wrapper.vm.selectedItems[0].name).toBe('Fundoscopia')
  })

  it('adds selected packages to list', () => {
    const mockPackages = [
      {
        id: 1,
        name: 'Pacote Teste',
        observations: 'Teste',
        exams: []
      }
    ]

    wrapper.vm.addSelectedPackages(mockPackages)

    expect(wrapper.vm.selectedItems).toHaveLength(1)
    expect(wrapper.vm.selectedItems[0].type).toBe('package')
    expect(wrapper.vm.selectedItems[0].name).toBe('Pacote Teste')
  })

  it('removes item from list', () => {
    const mockItem = {
      id: 1,
      type: 'exam',
      name: 'Test Exam'
    }

    wrapper.vm.selectedItems.push(mockItem)
    expect(wrapper.vm.selectedItems).toHaveLength(1)

    wrapper.vm.removeItem(mockItem)
    expect(wrapper.vm.selectedItems).toHaveLength(0)
  })

  it('prevents duplicate exam selection', () => {
    const mockExam = {
      id: 1,
      name: 'Fundoscopia',
      laterality: 'AO',
      comment: 'Teste',
      group: 'Individual'
    }

    wrapper.vm.addSelectedExams([mockExam])
    wrapper.vm.addSelectedExams([mockExam]) // Try to add same exam again

    expect(wrapper.vm.selectedItems).toHaveLength(1)
  })

  it('prevents duplicate package selection', () => {
    const mockPackage = {
      id: 1,
      name: 'Pacote Teste',
      observations: 'Teste',
      exams: []
    }

    wrapper.vm.addSelectedPackages([mockPackage])
    wrapper.vm.addSelectedPackages([mockPackage]) // Try to add same package again

    expect(wrapper.vm.selectedItems).toHaveLength(1)
  })
})