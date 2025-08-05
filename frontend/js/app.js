    
        new Vue({
            el: '#app',
            data: {
                examesDisponiveis: [],
                pacotesDisponiveis: [],
                examesAvulsos: [],
                pacotesSelecionados: [],
                exameEmEdicao: null,
                editingContext: null,
                showCriarPacoteModal: false,
                showPDFPreview: false,
                searchTerm: '',
                pacoteSelecionado: '',
                novoPacote: {
                    name: '',
                    observations: '',
                    exams: []
                },
                novoPacoteExames: [],
                dataAtual: new Date().toLocaleDateString('pt-BR', { 
                    day: '2-digit', 
                    month: 'long', 
                    year: 'numeric' 
                }),
                loadingExams: false,
                loadingPacotes: false,
                paciente: {
                    id: 1,
                    nome: 'Maria Silva Santos',
                    idade: 45
                },
                medico: {
                    id: 1,
                    nome: 'Dr. Carlos Mendes',
                    crm: 'CRM/SP 123456'
                }
            },
            computed: {
                filteredExames() {
                    if (!this.searchTerm) return this.examesDisponiveis;
                    const term = this.searchTerm.toLowerCase();
                    return this.examesDisponiveis.filter(e => 
                        e.name.toLowerCase().includes(term) || 
                        (e.code && e.code.toLowerCase().includes(term))
                    );
                },
                examesAgrupados() {
                    const todosExames = [];
                    
                    // Adiciona exames avulsos
                    this.examesAvulsos.forEach(exame => {
                        todosExames.push({
                            ...exame,
                            origem: 'Avulso'
                        });
                    });
                    
                    // Adiciona exames de pacotes
                    this.pacotesSelecionados.forEach(pacote => {
                        pacote.exames.forEach(exame => {
                            todosExames.push({
                                ...exame,
                                origem: pacote.name
                            });
                        });
                    });
                    
                    // Agrupar por grupo
                    const grupos = {};
                    todosExames.forEach(exame => {
                        const grupo = exame.group || 'Individual';
                        if (!grupos[grupo]) {
                            grupos[grupo] = [];
                        }
                        grupos[grupo].push(exame);
                    });
                    
                    return grupos;
                }
            },
            mounted() {
                this.carregarExames();
                this.carregarPacotes();
            },
            methods: {
                carregarExames() {
                    this.loadingExams = true;
                    axios.get('http://localhost:8000/api/exams')
                        .then(response => {
                            this.examesDisponiveis = response.data.data;
                        })
                        .catch(error => {
                            console.error('Erro ao carregar exames:', error);
                            alert('Erro ao carregar exames. Verifique o console para mais detalhes.');
                        })
                        .finally(() => {
                            this.loadingExams = false;
                        });
                },
                
                carregarPacotes() {
                    this.loadingPacotes = true;
                    axios.get('http://localhost:8000/api/packages')
                        .then(response => {
                            this.pacotesDisponiveis = response.data.data;
                        })
                        .catch(error => {
                            console.error('Erro ao carregar pacotes:', error);
                            alert('Erro ao carregar pacotes. Verifique o console para mais detalhes.');
                        })
                        .finally(() => {
                            this.loadingPacotes = false;
                        });
                },
                
                searchExams() {
                    // Implementar busca na API se necessário
                },
                
                toggleExameSelecionado(exame) {
                    const index = this.examesAvulsos.findIndex(e => e.id === exame.id);
                    
                    if (index === -1) {
                        // Adiciona o exame com configurações padrão
                        this.examesAvulsos.push({
                            ...exame,
                            laterality: 'AO',
                            comment: '',
                            group: 'Grupo 1'
                        });
                    } else {
                        // Remove o exame
                        this.examesAvulsos.splice(index, 1);
                    }
                },
                
                exameSelecionado(id) {
                    return this.examesAvulsos.some(e => e.id === id);
                },
                
                removerExameAvulso(index) {
                    this.examesAvulsos.splice(index, 1);
                    if (this.exameEmEdicao && this.exameEmEdicao.id === this.examesAvulsos[index]?.id) {
                        this.exameEmEdicao = null;
                    }
                },
                
                adicionarPacoteSelecionado() {
                    if (!this.pacoteSelecionado) return;
                    
                    // Encontrar o pacote selecionado
                    const pacote = this.pacotesDisponiveis.find(p => p.id == this.pacoteSelecionado);
                    if (!pacote) return;
                    
                    // Transforma o pacote da API para o formato local
                    const novoPacote = {
                        id: pacote.id,
                        name: pacote.name,
                        observations: pacote.observations,
                        exames: pacote.exams.map(exame => ({
                            id: exame.id,
                            name: exame.name,
                            code: exame.code,
                            laterality: 'AO',
                            comment: '',
                            group: 'Grupo 1'
                        }))
                    };
                    
                    this.pacotesSelecionados.push(novoPacote);
                    this.pacoteSelecionado = ''; // Resetar o select
                },
                
                removerPacote(index) {
                    this.pacotesSelecionados.splice(index, 1);
                },
                
                configurarExame(exame, tipo, pIndex = null, eIndex = null) {
                    this.exameEmEdicao = { ...exame };
                    if (tipo === 'pacote') {
                        this.editingContext = { tipo, pIndex, eIndex };
                    } else {
                        // Procura no avulso
                        const indexAvulso = this.examesAvulsos.findIndex(e => e.id === exame.id);
                        if (indexAvulso !== -1) {
                            this.editingContext = { tipo: 'avulso', index: indexAvulso };
                        }
                    }
                },
                
                salvarConfiguracao() {
                    if (!this.exameEmEdicao || !this.editingContext) return;
                    
                    if (this.editingContext.tipo === 'avulso') {
                        this.examesAvulsos.splice(this.editingContext.index, 1, this.exameEmEdicao);
                    } else if (this.editingContext.tipo === 'pacote') {
                        const { pIndex, eIndex } = this.editingContext;
                        this.pacotesSelecionados[pIndex].exames.splice(eIndex, 1, this.exameEmEdicao);
                    }
                    
                    this.cancelarEdicao();
                    this.showPDFPreview = true;
                },
                
                cancelarEdicao() {
                    this.exameEmEdicao = null;
                    this.editingContext = null;
                },
                
                enviarSolicitacao() {
                    // Preparar os dados para a API
                    const hoje = new Date();
                    const dataISO = hoje.toISOString().split('T')[0]; // Formato YYYY-MM-DD
                    
                    const solicitacao = {
                        patient_id: this.paciente.id,
                        doctor_id: this.medico.id,
                        request_date: dataISO,
                        items: []
                    };
                    
                    // Adicionar exames avulsos
                    this.examesAvulsos.forEach(exame => {
                        solicitacao.items.push({
                            exam_id: exame.id,
                            laterality: exame.laterality,
                            comment: exame.comment,
                            group: exame.group
                        });
                    });
                    
                    // Adicionar exames de pacotes
                    this.pacotesSelecionados.forEach(pacote => {
                        pacote.exames.forEach(exame => {
                            solicitacao.items.push({
                                exam_id: exame.id,
                                package_id: pacote.id,
                                laterality: exame.laterality,
                                comment: exame.comment,
                                group: exame.group
                            });
                        });
                    });
                    
                    if (solicitacao.items.length === 0) {
                        alert('Adicione pelo menos um exame antes de enviar a solicitação.');
                        return;
                    }
                    
                    // Enviar para a API
                    axios.post('http://localhost:8000/api/requests', solicitacao)
                        .then(response => {
                            const solicitacaoId = response.data.id;
                            alert('Solicitação enviada com sucesso! ID: ' + solicitacaoId);
                            
                            // Gerar PDF
                            window.open(`http://localhost:8000/api/requests/${solicitacaoId}/pdf`, '_blank');
                            
                            // Resetar dados
                            this.examesAvulsos = [];
                            this.pacotesSelecionados = [];
                            this.showPDFPreview = false;
                        })
                        .catch(error => {
                            console.error('Erro ao enviar solicitação:', error);
                            alert('Erro ao enviar solicitação. Verifique o console para mais detalhes.');
                        });
                },
                
                formatLateralidade(lat) {
                    const map = {
                        'AO': 'Ambos os olhos',
                        'OD': 'Olho direito',
                        'OE': 'Olho esquerdo'
                    };
                    return map[lat] || lat;
                },
                
                toggleExameNovoPacote(exame) {
                    const index = this.novoPacoteExames.indexOf(exame.id);
                    if (index === -1) {
                        this.novoPacoteExames.push(exame.id);
                    } else {
                        this.novoPacoteExames.splice(index, 1);
                    }
                },
                
                salvarNovoPacote() {
                    if (!this.novoPacote.name || this.novoPacoteExames.length === 0) {
                        alert('Por favor, preencha o nome do pacote e selecione pelo menos um exame.');
                        return;
                    }
                    
                    const data = {
                        name: this.novoPacote.name,
                        observations: this.novoPacote.observations,
                        exams: this.novoPacoteExames
                    };
                    
                    axios.post('http://localhost:8000/api/packages', data)
                        .then(response => {
                            const novoPacote = response.data.data;
                            
                            // Atualiza a lista local de pacotes
                            this.pacotesDisponiveis.push({
                                id: novoPacote.id,
                                name: novoPacote.name,
                                observations: novoPacote.observations,
                                exams: novoPacote.exams
                            });
                            
                            // Reset form
                            this.novoPacote = {
                                name: '',
                                observations: '',
                                exams: []
                            };
                            this.novoPacoteExames = [];
                            
                            alert('Pacote criado com sucesso!');
                            this.showCriarPacoteModal = false;
                        })
                        .catch(error => {
                            console.error('Erro ao salvar pacote:', error);
                            alert('Erro ao salvar pacote. Verifique o console para mais detalhes.');
                        });
                }
            }
        });