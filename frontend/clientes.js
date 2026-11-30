// ==========================================
// TELA DE CLIENTES: LISTA, BUSCA, CADASTRO, EDIÇÃO E EXCLUSÃO
// ==========================================
let clientes = [];

// Essa função escapa texto vindo do banco antes de colocar no HTML
function seguro(texto) {
    const d = document.createElement('div');
    d.textContent = texto ?? '';
    return d.innerHTML;
}

// Essa função troca "2001-03-14" por "14/03/2001"
function dataBR(iso) {
    if (!iso) return '';
    const [a, m, d] = iso.slice(0, 10).split('-');
    return `${d}/${m}/${a}`;
}

// Essa função mostra um aviso rápido no rodapé
function avisar(ok, texto) {
    const el = document.getElementById('aviso');
    el.style.background = ok ? 'var(--livre)' : 'var(--ocupado)';
    el.innerText = texto;
    el.classList.remove('hidden');
    clearTimeout(avisar.t);
    avisar.t = setTimeout(() => el.classList.add('hidden'), 3200);
}

// Essa função busca os clientes no banco e desenha a tabela
function carregarClientes() {
    fetch('../backend/api.php?acao=listar_clientes')
        .then(r => r.json())
        .then(d => {
            if (!d.sucesso) return avisar(false, d.mensagem);
            clientes = d.clientes;
            document.getElementById('totalClientes').innerText = clientes.length;
            desenharTabela();
        });
}

// Essa função desenha as linhas da tabela, aplicando o filtro digitado
function desenharTabela() {
    const termo = document.getElementById('filtroClientes').value.trim().toLowerCase();
    const digitos = termo.replace(/\D/g, '');
    const lista = clientes.filter(c => !termo
        || c.nome.toLowerCase().includes(termo)
        || (digitos && (c.cpf.replace(/\D/g, '').includes(digitos) || c.telefone.replace(/\D/g, '').includes(digitos))));

    document.getElementById('semClientes').classList.toggle('hidden', lista.length > 0);
    document.getElementById('tabelaClientes').innerHTML = lista.map(c => {
        const hospedado = c.quarto_atual
            ? `<span class="inline-flex items-center gap-2 font-semibold">No quarto <span class="mini-placa num">${c.quarto_atual}</span></span>`
            : (c.ultima_entrada ? `<span class="num text-[#5b647a]">Última vez ${dataBR(c.ultima_entrada)}</span>` : '<span class="text-[#5b647a]">Nunca se hospedou</span>');
        const podeExcluir = Number(c.hospedagens) === 0;
        return `<tr class="border-b border-[#eef0f4] last:border-0 hover:bg-[#f6f8fc]">
            <td class="px-5 py-3 font-semibold">${seguro(c.nome)}</td>
            <td class="px-4 py-3 num">${c.cpf}</td>
            <td class="px-4 py-3 num">${seguro(c.telefone)}</td>
            <td class="px-4 py-3 num">${dataBR(c.data_nascimento)}</td>
            <td class="px-4 py-3 num text-right font-semibold">${c.hospedagens}</td>
            <td class="px-4 py-3">${hospedado}</td>
            <td class="px-5 py-3 text-right whitespace-nowrap">
                <button type="button" class="botao botao-secundario py-1.5 px-3 text-sm" onclick="abrirCliente(${c.id_cliente})">Editar</button>
                ${podeExcluir
                    ? `<button type="button" class="botao py-1.5 px-3 text-sm text-[#46506a] hover:bg-[#eef0f4]" onclick="excluirCliente(${c.id_cliente})">Excluir</button>`
                    : '<span class="inline-block pl-3 pr-1 text-sm text-[#6b7489] whitespace-nowrap">Com histórico</span>'}
            </td>
        </tr>`;
    }).join('');
}

document.getElementById('filtroClientes').addEventListener('input', desenharTabela);

// Essa função abre a janela de cadastro, vazia ou com os dados do cliente a editar
function abrirCliente(id) {
    const c = clientes.find(x => x.id_cliente == id);
    document.getElementById('tituloCliente').innerText = c ? 'Editar cliente' : 'Novo cliente';
    document.getElementById('idCliente').value = c ? c.id_cliente : '';
    document.getElementById('cliNome').value = c ? c.nome : '';
    document.getElementById('cliCpf').value = c ? c.cpf : '';
    document.getElementById('cliTelefone').value = c ? c.telefone : '';
    document.getElementById('cliNascimento').value = c ? dataBR(c.data_nascimento) : '';
    document.getElementById('cliPlaca').value = c && c.ultima_placa ? c.ultima_placa : '';
    document.getElementById('mensagemCliente').classList.add('hidden');
    document.getElementById('modalCliente').classList.remove('hidden');
    setTimeout(() => document.getElementById('cliNome').focus(), 0);
}

function fecharCliente() {
    document.getElementById('modalCliente').classList.add('hidden');
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') fecharCliente(); });

// Essa função grava o cliente (novo ou editado) no banco
document.getElementById('formCliente').addEventListener('submit', function (e) {
    e.preventDefault();
    const [d, m, a] = document.getElementById('cliNascimento').value.split('/');
    const dados = {
        id_cliente:      document.getElementById('idCliente').value || null,
        nome:            document.getElementById('cliNome').value,
        cpf:             document.getElementById('cliCpf').value,
        telefone:        document.getElementById('cliTelefone').value,
        data_nascimento: a && m && d ? `${a}-${m}-${d}` : ''
    };
    fetch('../backend/api.php?acao=salvar_cliente', {
        method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(dados)
    })
        .then(r => r.json())
        .then(r => {
            if (r.sucesso) { fecharCliente(); avisar(true, r.mensagem); carregarClientes(); }
            else {
                const el = document.getElementById('mensagemCliente');
                el.classList.remove('hidden');
                el.style.color = 'var(--ocupado)';
                el.innerText = r.mensagem;
            }
        });
});

// Essa função exclui um cliente sem hospedagens, depois de confirmar
function excluirCliente(id) {
    const c = clientes.find(x => x.id_cliente == id);
    if (!c || !confirm(`Excluir o cadastro de ${c.nome}?`)) return;
    fetch('../backend/api.php?acao=excluir_cliente', {
        method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id_cliente: id })
    })
        .then(r => r.json())
        .then(r => { avisar(r.sucesso, r.mensagem); if (r.sucesso) carregarClientes(); });
}

// Máscaras de CPF, telefone e data
document.getElementById('cliCpf').addEventListener('input', e => {
    let v = e.target.value.replace(/\D/g, '');
    v = v.replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    e.target.value = v;
});
document.getElementById('cliTelefone').addEventListener('input', e => {
    let v = e.target.value.replace(/\D/g, '');
    v = v.replace(/^(\d{2})(\d)/g, '($1) $2').replace(/(\d{5})(\d)/, '$1-$2');
    e.target.value = v;
});
document.getElementById('cliNascimento').addEventListener('input', e => {
    let v = e.target.value.replace(/\D/g, '');
    v = v.replace(/(\d{2})(\d)/, '$1/$2').replace(/(\d{2})(\d)/, '$1/$2');
    e.target.value = v;
});

carregarClientes();
