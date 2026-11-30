// ==========================================
// CARREGAMENTO DOS QUARTOS (GRADE DE PLACAS)
// ==========================================
// Classe da tarja e ação de cada status, usadas na placa do quarto
const STATUS_QUARTO = {
    'Livre':      { tarja: 'tarja-livre',   acao: 'Fazer check-in' },
    'Ocupado':    { tarja: 'tarja-ocupado', acao: 'Fazer check-out' },
    'Em Limpeza': { tarja: 'tarja-limpeza', acao: 'Liberar quarto' }
};

// Último status visto de cada quarto, para destacar o que o banco mudou
let statusAnterior = null;

// Essa função formata um valor em reais no padrão brasileiro
function emReais(valor) {
    return parseFloat(valor).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

// Essa função escapa texto vindo do banco antes de colocar no HTML
function seguro(texto) {
    const d = document.createElement('div');
    d.textContent = texto ?? '';
    return d.innerHTML;
}

// Essa função diz há quanto tempo o hóspede entrou, como "2h10"
function tempoDesde(isoEntrada) {
    const min = Math.max(0, Math.floor((Date.now() - new Date(isoEntrada.replace(' ', 'T'))) / 60000));
    const h = Math.floor(min / 60), m = min % 60;
    if (h >= 24) return `${Math.floor(h / 24)}d ${h % 24}h`;
    return h > 0 ? `${h}h${String(m).padStart(2, '0')}` : `${m} min`;
}

// Essa função busca os quartos ativos e monta a grade de placas da recepção
function carregarQuartos() {
    fetch('../backend/api.php?acao=buscar_quartos')
    .then(r => r.json())
    .then(dados => {
        if (!dados.sucesso) return;
        const grid = document.getElementById('listaQuartos');
        grid.innerHTML = '';
        const contagem = { 'Livre': 0, 'Ocupado': 0, 'Em Limpeza': 0 };
        const statusAtual = {};

        dados.quartos.forEach(q => {
            const st = STATUS_QUARTO[q.status_quarto] || STATUS_QUARTO['Em Limpeza'];
            if (q.status_quarto in contagem) contagem[q.status_quarto]++;
            statusAtual[q.numero_quarto] = q.status_quarto;
            const mudou = statusAnterior && statusAnterior[q.numero_quarto] && statusAnterior[q.numero_quarto] !== q.status_quarto;

            let detalhe;
            if (q.status_quarto === 'Ocupado' && q.hospede) {
                detalhe = `<strong class="block truncate">${seguro(q.hospede)}</strong>
                           <span class="num block">Entrou ${isoParaTexto(q.entrada).slice(0, 5)} às ${isoParaTexto(q.entrada).slice(11)}</span>
                           <span class="num block">Há ${tempoDesde(q.entrada)}</span>`;
            } else if (q.status_quarto === 'Livre') {
                detalhe = `<span class="num block">${emReais(q.valor_hora)} por hora</span>`;
            } else {
                detalhe = `<span class="block">Aguardando a limpeza</span>`;
            }

            const card = document.createElement('button');
            card.type = 'button';
            card.className = 'cartao-quarto' + (mudou ? ' mudou' : '');
            card.setAttribute('aria-label', `Quarto ${q.numero_quarto}, ${q.status_quarto}. ${st.acao}`);
            card.innerHTML = `
                ${mudou ? '<span class="selo-mudou">Mudou agora</span>' : ''}
                <span class="placa">
                    <span class="placa-num num">${q.numero_quarto}</span>
                    <span class="placa-cat">${seguro(q.nome_categoria)}</span>
                </span>
                <span class="tarja ${st.tarja}">${q.status_quarto}</span>
                <span class="detalhe-quarto">${detalhe}<span class="acao-quarto">${st.acao}<svg class="seta" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></span>
            `;

            card.addEventListener('click', () => {
                if (q.status_quarto === 'Livre')        abrirModal(q.numero_quarto);
                else if (q.status_quarto === 'Ocupado') abrirModalCheckout(q.numero_quarto);
                else                                     perguntarLiberacaoLimpeza(q.numero_quarto);
            });

            grid.appendChild(card);
        });

        statusAnterior = statusAtual;
        document.getElementById('contLivre').innerText    = contagem['Livre'];
        document.getElementById('contOcupado').innerText  = contagem['Ocupado'];
        document.getElementById('contLimpeza').innerText  = contagem['Em Limpeza'];
    })
    .catch(e => console.error('Erro ao buscar quartos:', e));
}

// O destaque "Mudou agora" some no próximo clique em qualquer lugar da tela
document.addEventListener('pointerdown', () => {
    document.querySelectorAll('.cartao-quarto.mudou').forEach(c => {
        c.classList.remove('mudou');
        c.querySelector('.selo-mudou')?.remove();
    });
}, true);

// Relógio do topo da recepção
function atualizarRelogio() {
    const d = new Date();
    document.getElementById('relogioData').innerText = d.toLocaleDateString('pt-BR', { weekday: 'long', day: '2-digit', month: 'long' });
    document.getElementById('relogioHora').innerText = d.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });
}
atualizarRelogio();
setInterval(atualizarRelogio, 15000);

// Mensagens de retorno das janelas, nas cores de status
function mostrarMensagem(id, ok, texto) {
    const el = document.getElementById(id);
    el.classList.remove('hidden');
    el.style.color = ok ? 'var(--livre)' : 'var(--ocupado)';
    el.innerText = texto;
}

// ==========================================
// BUSCA DE CLIENTE CADASTRADO NO CHECK-IN
// ==========================================
let clientesCache = null;

// Essa função carrega a lista de clientes uma vez e guarda para a busca
function carregarClientes() {
    if (clientesCache) return Promise.resolve(clientesCache);
    return fetch('../backend/api.php?acao=listar_clientes')
        .then(r => r.json())
        .then(d => (clientesCache = d.sucesso ? d.clientes : []));
}

// Essa função preenche o formulário de check-in com o cliente escolhido
function escolherCliente(c) {
    document.getElementById('nome').value = c.nome;
    document.getElementById('cpf').value = c.cpf;
    document.getElementById('telefone').value = c.telefone;
    document.getElementById('data_nascimento').value = isoParaTexto(c.data_nascimento + ' 00:00').slice(0, 10);
    if (c.ultima_placa) document.getElementById('placa_veiculo').value = c.ultima_placa;
    document.getElementById('buscaCliente').value = c.nome;
    document.getElementById('resultadosCliente').classList.add('hidden');
    const aviso = document.getElementById('avisoCliente');
    aviso.style.color = 'var(--livre)';
    aviso.innerText = `Cliente cadastrado, ${c.hospedagens} hospedagem(ns) anterior(es). Confira os dados abaixo.`;
}

document.getElementById('buscaCliente').addEventListener('input', function () {
    const termo = this.value.trim().toLowerCase();
    const lista = document.getElementById('resultadosCliente');
    if (termo.length < 2) { lista.classList.add('hidden'); return; }
    carregarClientes().then(clientes => {
        const digitos = termo.replace(/\D/g, '');
        const achados = clientes.filter(c =>
            c.nome.toLowerCase().includes(termo) || (digitos && c.cpf.replace(/\D/g, '').includes(digitos))
        ).slice(0, 6);
        lista.innerHTML = achados.length
            ? achados.map((c, i) => `<li role="option" data-i="${i}" class="cursor-pointer px-4 py-2.5 hover:bg-[#eef3fc] ${c.quarto_atual ? 'opacity-50' : ''}">
                    <span class="font-semibold">${seguro(c.nome)}</span>
                    <span class="num block text-sm text-[#5b647a]">${c.cpf}${c.quarto_atual ? ' · hospedado no quarto ' + c.quarto_atual : ''}</span></li>`).join('')
            : '<li class="px-4 py-3 text-[#5b647a]">Nenhum cliente encontrado. Preencha os dados abaixo.</li>';
        lista.classList.remove('hidden');
        lista.querySelectorAll('li[data-i]').forEach(li =>
            li.addEventListener('click', () => escolherCliente(achados[li.dataset.i])));
    });
});

// Esc fecha o modal aberto
document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    if (!document.getElementById('modalCheckin').classList.contains('hidden'))  fecharModal();
    if (!document.getElementById('modalCheckout').classList.contains('hidden')) fecharModalCheckout();
    if (!document.getElementById('modalLimpeza').classList.contains('hidden'))  fecharModalLimpeza();
});

carregarQuartos();

// ==========================================
// HELPERS DE DATA/HORA
// ==========================================
function agoraTexto() {
    const d = new Date();
    const p = n => String(n).padStart(2, '0');
    return `${p(d.getDate())}/${p(d.getMonth()+1)}/${d.getFullYear()} ${p(d.getHours())}:${p(d.getMinutes())}`;
}

function textoParaISO(str) {
    // "DD/MM/AAAA HH:MM" → "YYYY-MM-DDTHH:MM"
    const [data, hora] = (str || '').split(' ');
    if (!data || !hora) return '';
    const [dia, mes, ano] = data.split('/');
    return `${ano}-${mes}-${dia}T${hora}`;
}

function isoParaTexto(str) {
    // "2025-06-21 14:30:00" → "21/06/2025 14:30"
    if (!str) return '';
    const [data, hora] = str.replace('T', ' ').split(' ');
    const [ano, mes, dia] = data.split('-');
    return `${dia}/${mes}/${ano} ${hora.slice(0, 5)}`;
}

function parseDataHoraTexto(str) {
    const iso = textoParaISO(str);
    return iso ? new Date(iso) : null;
}

// ==========================================
// MÁSCARAS DE ENTRADA
// ==========================================
function mascaraDataHora(e) {
    let v = e.target.value.replace(/\D/g, '');
    if (v.length > 12) v = v.slice(0, 12);
    v = v.replace(/^(\d{2})(\d)/, '$1/$2');
    v = v.replace(/^(\d{2}\/\d{2})(\d)/, '$1/$2');
    v = v.replace(/^(\d{2}\/\d{2}\/\d{4})(\d)/, '$1 $2');
    v = v.replace(/^(\d{2}\/\d{2}\/\d{4} \d{2})(\d)/, '$1:$2');
    e.target.value = v;
}

document.getElementById('data_hora_entrada').addEventListener('input', mascaraDataHora);
document.getElementById('data_hora_saida_estimada').addEventListener('input', mascaraDataHora);
document.getElementById('data_hora_saida_input').addEventListener('input', function(e) {
    mascaraDataHora(e);
    atualizarTotalCheckout();
});

document.getElementById('data_nascimento').addEventListener('input', function(e) {
    let v = e.target.value.replace(/\D/g, '');
    v = v.replace(/(\d{2})(\d)/, '$1/$2');
    v = v.replace(/(\d{2})(\d)/, '$1/$2');
    e.target.value = v;
});

document.getElementById('cpf').addEventListener('input', function(e) {
    let v = e.target.value.replace(/\D/g, '');
    v = v.replace(/(\d{3})(\d)/, '$1.$2');
    v = v.replace(/(\d{3})(\d)/, '$1.$2');
    v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    e.target.value = v;
});

document.getElementById('telefone').addEventListener('input', function(e) {
    let v = e.target.value.replace(/\D/g, '');
    v = v.replace(/^(\d{2})(\d)/g, '($1) $2');
    v = v.replace(/(\d{5})(\d)/, '$1-$2');
    e.target.value = v;
});

// ==========================================
// MODAL: CHECK-IN
// ==========================================
function abrirModal(numeroQuarto) {
    document.getElementById('modalCheckin').classList.remove('hidden');
    document.getElementById('tituloModal').innerText = `Check-in no quarto ${numeroQuarto}`;
    setTimeout(() => document.getElementById('buscaCliente').focus(), 0);
    document.getElementById('quarto_selecionado').value = numeroQuarto;
    document.getElementById('mensagemModal').classList.add('hidden');

    document.getElementById('data_hora_entrada').value = agoraTexto();
}

function fecharModal() {
    document.getElementById('modalCheckin').classList.add('hidden');
    document.getElementById('formCheckin').reset();
    document.getElementById('mensagemModal').classList.add('hidden');
    document.getElementById('resultadosCliente').classList.add('hidden');
    const aviso = document.getElementById('avisoCliente');
    aviso.style.color = '';
    aviso.innerText = 'Não achou? Preencha os dados abaixo e o cliente é cadastrado no check-in.';
    clientesCache = null;
    document.getElementById('data_hora_saida_estimada').value = '';
}

document.getElementById('formCheckin').addEventListener('submit', function(e) {
    e.preventDefault();

    const dataDigitada = document.getElementById('data_nascimento').value;
    const partes = dataDigitada.split('/');
    let dataParaBanco = '';
    if (partes.length === 3) dataParaBanco = `${partes[2]}-${partes[1]}-${partes[0]}`;

    const dados = {
        quarto:           document.getElementById('quarto_selecionado').value,
        nome:             document.getElementById('nome').value,
        cpf:              document.getElementById('cpf').value,
        telefone:         document.getElementById('telefone').value,
        data_nascimento:  dataParaBanco,
        placa_veiculo:    document.getElementById('placa_veiculo').value,
        data_hora_entrada:         textoParaISO(document.getElementById('data_hora_entrada').value),
        data_hora_saida_estimada:  textoParaISO(document.getElementById('data_hora_saida_estimada').value) || null
    };

    fetch('../backend/api.php?acao=fazer_checkin', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify(dados)
    })
    .then(r => r.json())
    .then(resp => {
        const el = document.getElementById('mensagemModal');
        el.classList.remove('hidden');
        if (resp.sucesso) {
            el.style.color = 'var(--livre)';
            el.innerText = resp.mensagem;
            setTimeout(() => { fecharModal(); carregarQuartos(); }, 1400);
        } else {
            el.style.color = 'var(--ocupado)';
            el.innerText = resp.mensagem;
        }
    });
});

// ==========================================
// MODAL: CHECK-OUT
// ==========================================
function abrirModalCheckout(numeroQuarto) {
    document.getElementById('modalCheckout').classList.remove('hidden');
    document.getElementById('numQuartoCheckout').innerText = numeroQuarto;
    document.getElementById('quarto_checkout').value = numeroQuarto;
    document.getElementById('mensagemCheckout').classList.add('hidden');

    ['checkoutNome','checkoutEntrada','checkoutHoras','checkoutTotal']
        .forEach(id => document.getElementById(id).innerText = '...');

    document.getElementById('data_hora_saida_input').value = agoraTexto();

    fetch(`../backend/api.php?acao=obter_detalhes_checkout&quarto=${numeroQuarto}`)
    .then(r => r.json())
    .then(dados => {
        if (dados.sucesso) {
            document.getElementById('checkoutNome').innerText    = dados.nome;
            document.getElementById('checkoutEntrada').innerText = dados.entrada;
            document.getElementById('id_locacao_checkout').value = dados.id_locacao;
            document.getElementById('entrada_iso_checkout').value = dados.data_hora_entrada_iso;
            document.getElementById('valor_hora_checkout').value  = dados.valor_hora;

            const estimada = dados.saida_estimada_formatada;
            document.getElementById('checkoutSaidaEstimada').innerText = estimada || '—';
            document.getElementById('rowSaidaEstimada').style.display = estimada ? '' : 'none';

            if (dados.data_hora_saida_estimada) {
                document.getElementById('data_hora_saida_input').value =
                    isoParaTexto(dados.data_hora_saida_estimada);
            } else {
                document.getElementById('data_hora_saida_input').value = agoraTexto();
            }
            atualizarTotalCheckout();
        } else {
            const el = document.getElementById('mensagemCheckout');
            el.classList.remove('hidden');
            el.style.color = 'var(--ocupado)';
            el.innerText = dados.mensagem;
        }
    });
}

function atualizarTotalCheckout() {
    const entradaISO = document.getElementById('entrada_iso_checkout').value;
    const saidaVal   = document.getElementById('data_hora_saida_input').value;
    const valorHora  = parseFloat(document.getElementById('valor_hora_checkout').value || '0');

    if (!entradaISO || !saidaVal) return;

    const entrada = new Date(entradaISO.replace(' ', 'T'));
    const saida   = parseDataHoraTexto(saidaVal);
    const minutos = (saida - entrada) / (1000 * 60);

    if (minutos <= 0) {
        document.getElementById('checkoutHoras').innerText = '—';
        document.getElementById('checkoutTotal').innerText = '0,00';
        return;
    }

    const horas = Math.max(1, Math.ceil(minutos / 60));
    const total = (horas * valorHora).toFixed(2).replace('.', ',');
    document.getElementById('checkoutHoras').innerText = `${horas}h`;
    document.getElementById('checkoutTotal').innerText = total;
}

function fecharModalCheckout() {
    document.getElementById('modalCheckout').classList.add('hidden');
    document.getElementById('mensagemCheckout').classList.add('hidden');
}

function confirmarCheckout() {
    const saidaVal = document.getElementById('data_hora_saida_input').value;
    const saidaISO = textoParaISO(saidaVal);

    if (!saidaISO) {
        const el = document.getElementById('mensagemCheckout');
        el.classList.remove('hidden');
        el.style.color = 'var(--ocupado)';
        el.innerText = 'Informe a data e hora de saída no formato DD/MM/AAAA HH:MM.';
        return;
    }

    const dadosCheckout = {
        id_locacao:      document.getElementById('id_locacao_checkout').value,
        quarto:          document.getElementById('quarto_checkout').value,
        data_hora_saida: saidaISO
    };

    fetch('../backend/api.php?acao=fazer_checkout', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify(dadosCheckout)
    })
    .then(r => r.json())
    .then(dados => {
        const el = document.getElementById('mensagemCheckout');
        el.classList.remove('hidden');
        if (dados.sucesso) {
            el.style.color = 'var(--livre)';
            el.innerText = dados.mensagem;
            setTimeout(() => { fecharModalCheckout(); carregarQuartos(); }, 1400);
        } else {
            el.style.color = 'var(--ocupado)';
            el.innerText = dados.mensagem;
        }
    });
}

// Essa função cancela um check-in lançado por engano, excluindo a locação em aberto
function cancelarCheckin() {
    if (!confirm('Excluir esta locação e liberar o quarto?')) return;

    fetch('../backend/api.php?acao=cancelar_checkin', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify({ id_locacao: document.getElementById('id_locacao_checkout').value })
    })
    .then(r => r.json())
    .then(dados => {
        const el = document.getElementById('mensagemCheckout');
        el.classList.remove('hidden');
        el.style.color = dados.sucesso ? 'var(--livre)' : 'var(--ocupado)';
        el.innerText = dados.mensagem;
        if (dados.sucesso) setTimeout(() => { fecharModalCheckout(); carregarQuartos(); }, 1400);
    });
}

// ==========================================
// MODAL: LIMPEZA
// ==========================================
function perguntarLiberacaoLimpeza(numeroQuarto) {
    document.getElementById('modalLimpeza').classList.remove('hidden');
    document.getElementById('numQuartoLimpeza').innerText = numeroQuarto;
    document.getElementById('quarto_limpeza_id').value = numeroQuarto;
}

function fecharModalLimpeza() {
    document.getElementById('modalLimpeza').classList.add('hidden');
    const msg = document.getElementById('mensagemLimpeza');
    msg.classList.add('hidden');
    msg.innerText = '';
}

function confirmarLimpeza() {
    const num = document.getElementById('quarto_limpeza_id').value;
    fetch('../backend/api.php?acao=finalizar_limpeza', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify({ quarto: num })
    })
    .then(r => r.json())
    .then(dados => {
        if (dados.sucesso) {
            fecharModalLimpeza();
            carregarQuartos();
        } else {
            const el = document.getElementById('mensagemLimpeza');
            el.classList.remove('hidden');
            el.style.color = 'var(--ocupado)';
            el.innerText = dados.mensagem;
        }
    });
}
