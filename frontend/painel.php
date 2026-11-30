<?php
session_start();
$tituloPagina = 'Painel gerencial';
$paginaAtual = 'painel';
$ehAdmin = ($_SESSION['nivel'] ?? '') === 'admin';
if (!isset($_SESSION['id_usuario']) || !in_array($_SESSION['nivel'], ['admin', 'gerente'])) {
    header("Location: recepcao.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php include '_head.php'; ?>
</head>
<body>
    <?php include '_menu.php'; ?>

    <div class="area-trabalho">
    <div class="mx-auto max-w-[1180px] px-6 pt-8 lg:px-10 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-placa text-4xl font-bold text-[#172033] leading-none">Painel gerencial</h1>
            <p class="mt-1.5 text-[#5b647a]">Caixa do turno, preços por categoria, quartos e relatórios.</p>
        </div>
        <button onclick="abrirModalHistorico()" class="botao botao-secundario">Relatório de locações</button>
    </div>

    <!-- CONTEÚDO -->
    <main class="mx-auto max-w-[1180px] px-6 py-6 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- COLUNA ESQUERDA: Faturamento + Categorias -->
            <div class="flex flex-col gap-6">

                <!-- Card Faturamento -->
                <div class="bg-white rounded-2xl shadow-sm border border-violet-100 p-6">
                    <h3 class="font-placa text-2xl font-bold text-[#172033] mb-1">Faturamento do turno</h3>
                    <p id="valorFaturamento" class="num font-placa text-5xl font-bold text-cobalto mb-5">R$ 0,00</p>
                    <div class="flex flex-col gap-2">
                        <button onclick="abrirModalCaixa()"
                            class="w-full text-white font-semibold py-2.5 rounded-xl transition text-sm bg-violet-600 hover:bg-violet-700">
                            Fechar faturamento do dia
                        </button>
                        <button onclick="abrirModalHistoricoCaixa()"
                            class="w-full font-semibold py-2.5 rounded-xl transition text-sm text-stone-700 bg-stone-100 hover:bg-stone-200">
                            Ver fechamentos diários
                        </button>
                        <button onclick="abrirModalHistoricoMes()"
                            class="w-full text-stone-700 font-semibold py-2.5 rounded-xl transition text-sm bg-stone-100 hover:bg-stone-200">
                            Fechamento mensal
                        </button>
                    </div>
                </div>

                <!-- Card Categorias -->
                <div class="bg-white rounded-2xl shadow-sm border border-violet-100 p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-placa text-2xl font-bold text-[#172033]">Categorias</h3>
                        <?php if ($ehAdmin): ?>
                        <button onclick="abrirCategoria()" class="botao botao-principal py-2 px-3 text-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            Nova
                        </button>
                        <?php endif; ?>
                    </div>
                    <?php if (!$ehAdmin): ?><p class="mb-3 text-sm text-[#5b647a]">Somente o administrador altera as categorias e os preços.</p><?php endif; ?>
                    <div id="mensagemPrecos" class="text-center text-sm font-medium mb-2 hidden"></div>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-stone-100">
                                <th class="text-left py-2 text-sm text-[#5b647a] font-bold">Categoria</th>
                                <th class="text-right py-2 text-sm text-[#5b647a] font-bold">R$/h</th>
                                <?php if ($ehAdmin): ?><th class="py-2"><span class="sr-only">Ações</span></th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody id="tabelaCategorias"></tbody>
                    </table>
                </div>
            </div>

            <!-- COLUNA DIREITA: Quartos -->
            <div class="lg:col-span-2 flex flex-col gap-6">

                <!-- Card Quartos Ativos -->
                <div class="bg-white rounded-2xl shadow-sm border border-violet-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-placa text-2xl font-bold text-[#172033]">Quartos</h3>
                        <?php if ($ehAdmin): ?><button onclick="abrirModalNovoQuarto()"
                            class="botao botao-principal py-2 px-3.5 text-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            Novo quarto
                        </button><?php endif; ?>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-stone-100">
                                    <th class="text-left py-2 px-3 text-sm text-[#5b647a] font-bold">Nº</th>
                                    <th class="hidden sm:table-cell text-left py-2 px-3 text-sm text-[#5b647a] font-bold">Categoria</th>
                                    <th class="text-left py-2 px-3 text-sm text-[#5b647a] font-bold">Status</th>
                                    <th class="text-left py-2 px-3 text-sm text-[#5b647a] font-bold">Ações</th>
                                </tr>
                            </thead>
                            <tbody id="tabelaQuartos"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Card Quartos Inativos -->
                <div id="cardInativos" class="hidden bg-white rounded-2xl shadow-sm border border-violet-100 p-6">
                    <h3 class="font-placa text-2xl font-bold text-[#172033] mb-3">Quartos desativados</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-stone-100">
                                    <th class="text-left py-2 px-3 text-sm text-[#5b647a] font-bold">Nº</th>
                                    <th class="text-left py-2 px-3 text-sm text-[#5b647a] font-bold">Categoria</th>
                                    <th class="text-center py-2 px-3 text-sm text-[#5b647a] font-bold">Ação</th>
                                </tr>
                            </thead>
                            <tbody id="tabelaInativos"></tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>
    </div>

    <!-- ============================================ -->
    <!-- MODAL: FECHAR CAIXA                          -->
    <!-- ============================================ -->
    <div id="modalFecharCaixa" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 fundo-janela" >
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm text-center p-8">
            <div class="w-14 h-14 bg-violet-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-violet-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
            </div>
            <h2 class="font-placa text-2xl font-bold text-[#172033] mb-2">Fechar Faturamento</h2>
            <p class="text-stone-500 text-sm mb-6">Tem certeza que deseja encerrar o turno atual?</p>
            <button onclick="confirmarFechamentoCaixa()"
                class="w-full text-white font-semibold py-3 rounded-xl transition mb-2 bg-violet-600 hover:bg-violet-700">
                Sim, Encerrar Turno
            </button>
            <button onclick="fecharModalCaixa()" class="w-full text-stone-500 hover:text-stone-700 text-sm py-2 transition">Cancelar</button>
            <div id="mensagemCaixa" class="mt-3 text-sm font-medium hidden"></div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- MODAL: HISTÓRICO DIÁRIO                      -->
    <!-- ============================================ -->
    <div id="modalHistoricoCaixa" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 fundo-janela" >
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="flex items-center justify-between px-6 pt-5 pb-4 border-b border-stone-100">
                <h2 class="font-placa text-2xl font-bold text-[#172033]">Fechamentos Diários</h2>
                <button onclick="fecharModalHistoricoCaixa()" aria-label="Fechar" class="p-1 -m-1 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 max-h-96 overflow-y-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-stone-100">
                            <th class="text-left py-2 text-sm text-[#5b647a] font-bold">Data</th>
                            <th class="text-center py-2 text-sm text-[#5b647a] font-bold">Locações</th>
                            <th class="text-right py-2 text-sm text-[#5b647a] font-bold">Total</th>
                        </tr>
                    </thead>
                    <tbody id="tabelaHistoricoCaixaBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- MODAL: HISTÓRICO MENSAL                      -->
    <!-- ============================================ -->
    <div id="modalHistoricoMes" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 fundo-janela" >
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="flex items-center justify-between px-6 pt-5 pb-4 border-b border-stone-100">
                <h2 class="font-placa text-2xl font-bold text-[#172033]">Fechamento mensal</h2>
                <button onclick="fecharModalHistoricoMes()" aria-label="Fechar" class="p-1 -m-1 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 max-h-96 overflow-y-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-stone-100">
                            <th class="text-left py-2 text-sm text-[#5b647a] font-bold">Mês/Ano</th>
                            <th class="text-center py-2 text-sm text-[#5b647a] font-bold">Locações</th>
                            <th class="text-right py-2 text-sm text-[#5b647a] font-bold">Faturamento</th>
                        </tr>
                    </thead>
                    <tbody id="tabelaHistoricoMesBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- MODAL: HISTÓRICO DE LOCAÇÕES                 -->
    <!-- ============================================ -->
    <div id="modalHistorico" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 fundo-janela" >
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl">
            <div class="flex items-center justify-between px-6 pt-5 pb-4 border-b border-stone-100">
                <h2 class="font-placa text-2xl font-bold text-[#172033]">Histórico de Locações</h2>
                <button onclick="fecharModalHistorico()" aria-label="Fechar" class="p-1 -m-1 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 max-h-96 overflow-y-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-stone-100">
                            <th class="text-left py-2 text-sm text-[#5b647a] font-bold">Cliente</th>
                            <th class="text-center py-2 text-sm text-[#5b647a] font-bold">Quarto</th>
                            <th class="text-left py-2 text-sm text-[#5b647a] font-bold">Entrada</th>
                            <th class="text-left py-2 text-sm text-[#5b647a] font-bold">Saída</th>
                            <th class="text-right py-2 text-sm text-[#5b647a] font-bold">Total</th>
                        </tr>
                    </thead>
                    <tbody id="tabelaHistoricoBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- MODAL: NOVO QUARTO                           -->
    <!-- ============================================ -->
    <div id="modalNovoQuarto" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 fundo-janela" >
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="flex items-center justify-between px-6 pt-5 pb-4 border-b border-stone-100">
                <h2 class="font-placa text-2xl font-bold text-[#172033]">Adicionar Quarto</h2>
                <button onclick="fecharModalNovoQuarto()" aria-label="Fechar" class="p-1 -m-1 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div>
                    <label for="novo_numero_quarto" class="rotulo">Número do Quarto *</label>
                    <input type="number" id="novo_numero_quarto"
                        class="campo">
                </div>
                <div>
                    <label for="nova_categoria_quarto" class="rotulo">Categoria *</label>
                    <select id="nova_categoria_quarto"
                        class="campo"></select>
                </div>
                <button onclick="salvarNovoQuarto()"
                    class="w-full text-white font-semibold py-3 rounded-xl transition bg-violet-600 hover:bg-violet-700">
                    Cadastrar Quarto
                </button>
                <div id="mensagemNovoQuarto" class="text-center text-sm font-medium hidden"></div>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- MODAL: EDITAR QUARTO                         -->
    <!-- ============================================ -->
    <div id="modalEditarQuarto" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 fundo-janela" >
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="flex items-center justify-between px-6 pt-5 pb-4 border-b border-stone-100">
                <h2 class="font-placa text-2xl font-bold text-[#172033]">Alterar Categoria — Quarto <span id="tituloEdicaoQuarto"></span></h2>
                <button onclick="fecharModalEditarQuarto()" aria-label="Fechar" class="p-1 -m-1 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <input type="hidden" id="edit_numero_quarto">
                <div>
                    <label for="edit_categoria_quarto" class="rotulo">Nova Categoria *</label>
                    <select id="edit_categoria_quarto"
                        class="campo"></select>
                </div>
                <button onclick="salvarEdicaoQuarto()"
                    class="w-full font-semibold py-3 rounded-xl transition text-white bg-violet-600 hover:bg-violet-700">
                    Atualizar Categoria
                </button>
                <div id="mensagemEditarQuarto" class="text-center text-sm font-medium hidden"></div>
            </div>
        </div>
    </div>

    <!-- JANELA: CATEGORIA -->
    <div id="modalCategoria" role="dialog" aria-modal="true" aria-labelledby="tituloCategoria" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 fundo-janela">
        <div class="janela bg-white rounded-2xl shadow-2xl w-full max-w-md">
            <div class="flex items-center justify-between px-6 pt-5 pb-4 border-b border-[#e3e7ee]">
                <h2 id="tituloCategoria" class="font-placa text-2xl font-bold text-[#172033]">Nova categoria</h2>
                <button type="button" onclick="fecharCategoria()" aria-label="Fechar" class="p-1.5 -m-1 rounded-lg text-[#6b7489] hover:text-[#172033] hover:bg-[#eef0f4]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <input type="hidden" id="catCodigo">
                <div>
                    <label for="catNome" class="rotulo">Nome da categoria *</label>
                    <input type="text" id="catNome" class="campo" maxlength="50">
                </div>
                <div class="max-w-[50%]">
                    <label for="catPreco" class="rotulo">Preço da hora (R$) *</label>
                    <input type="text" id="catPreco" class="campo num" inputmode="decimal" placeholder="0,00">
                </div>
                <div class="flex gap-3 pt-1">
                    <button type="button" onclick="fecharCategoria()" class="botao botao-secundario flex-1">Cancelar</button>
                    <button type="button" onclick="salvarCategoria()" class="botao botao-principal flex-1">Salvar categoria</button>
                </div>
                <div id="mensagemCategoria" class="text-center font-semibold hidden" role="alert"></div>
            </div>
        </div>
    </div>

    <script>
        // Só o administrador vê os controles de preço e de criar, desativar ou reativar quarto
        const EH_ADMIN = <?= $ehAdmin ? 'true' : 'false' ?>;
        // Esc fecha o modal que estiver aberto
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') document.querySelectorAll('[role="dialog"]:not(.hidden)').forEach(m => m.classList.add('hidden'));
        });

        // ---- FUNÇÕES DO PAINEL ----
        function mostrarMsg(id, texto, ok) {
            const el = document.getElementById(id);
            el.classList.remove('hidden');
            el.style.color = ok ? 'var(--livre)' : 'var(--ocupado)';
            el.innerText = texto;
        }

        function carregarPainel() {
            fetch('../backend/api.php?acao=dados_painel').then(r => r.json()).then(dados => {
                if (!dados.sucesso) return;
                document.getElementById('valorFaturamento').innerText =
                    parseFloat(dados.faturamento).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });

                const tbodyCat    = document.getElementById('tabelaCategorias');
                const selNovo     = document.getElementById('nova_categoria_quarto');
                const selEdit     = document.getElementById('edit_categoria_quarto');
                tbodyCat.innerHTML = '';
                selNovo.innerHTML  = '<option value="">Selecione...</option>';
                selEdit.innerHTML  = '<option value="">Selecione...</option>';

                categoriasCache = dados.categorias;
                dados.categorias.forEach(cat => {
                    const emUso = Number(cat.qtd_quartos) > 0;
                    tbodyCat.innerHTML += `
                        <tr class="border-b border-[#eef0f4] last:border-0">
                            <td class="py-2.5 font-semibold text-[#172033]">${cat.nome_categoria}<span class="block text-xs font-normal text-[#5b647a]">${cat.qtd_quartos} quarto(s)</span></td>
                            <td class="py-2.5 text-right num font-semibold">${parseFloat(cat.valor_hora).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })}</td>
                            ${EH_ADMIN ? `<td class="py-2.5 pl-3 text-right whitespace-nowrap">
                                <button onclick="abrirCategoria(${cat.codigo_categoria})" class="botao botao-secundario py-1 px-2.5 text-sm">Editar</button>
                                ${emUso ? '<span class="inline-block pl-2 text-xs text-[#6b7489]">Em uso</span>'
                                        : `<button onclick="excluirCategoria(${cat.codigo_categoria})" class="botao py-1 px-2.5 text-sm text-[#46506a] hover:bg-[#eef0f4]">Excluir</button>`}
                            </td>` : ''}
                        </tr>`;
                    const opt = `<option value="${cat.codigo_categoria}">${cat.nome_categoria}</option>`;
                    selNovo.innerHTML += opt;
                    selEdit.innerHTML += opt;
                });
            });
        }

        let categoriasCache = [];

        // Essa função abre a janela de categoria, vazia para criar ou preenchida para editar
        function abrirCategoria(codigo) {
            const cat = categoriasCache.find(c => c.codigo_categoria == codigo);
            document.getElementById('tituloCategoria').innerText = cat ? 'Editar categoria' : 'Nova categoria';
            document.getElementById('catCodigo').value = cat ? cat.codigo_categoria : '';
            document.getElementById('catNome').value = cat ? cat.nome_categoria : '';
            document.getElementById('catPreco').value = cat ? cat.valor_hora : '';
            document.getElementById('mensagemCategoria').classList.add('hidden');
            document.getElementById('modalCategoria').classList.remove('hidden');
            setTimeout(() => document.getElementById('catNome').focus(), 0);
        }
        function fecharCategoria() { document.getElementById('modalCategoria').classList.add('hidden'); }

        // Essa função grava a categoria nova ou editada
        function salvarCategoria() {
            fetch('../backend/api.php?acao=salvar_categoria', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    codigo: document.getElementById('catCodigo').value || null,
                    nome: document.getElementById('catNome').value,
                    valor_hora: document.getElementById('catPreco').value.replace(',', '.')
                })
            }).then(r => r.json()).then(dados => {
                if (dados.sucesso) { fecharCategoria(); mostrarMsg('mensagemPrecos', dados.mensagem, true); carregarPainel(); carregarListaQuartos(); setTimeout(() => document.getElementById('mensagemPrecos').classList.add('hidden'), 3000); }
                else mostrarMsg('mensagemCategoria', dados.mensagem, false);
            });
        }

        // Essa função exclui uma categoria sem quartos, depois de confirmar
        function excluirCategoria(codigo) {
            const cat = categoriasCache.find(c => c.codigo_categoria == codigo);
            if (!cat || !confirm(`Excluir a categoria ${cat.nome_categoria}?`)) return;
            fetch('../backend/api.php?acao=excluir_categoria', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ codigo })
            }).then(r => r.json()).then(dados => {
                mostrarMsg('mensagemPrecos', dados.mensagem, dados.sucesso);
                if (dados.sucesso) carregarPainel();
                setTimeout(() => document.getElementById('mensagemPrecos').classList.add('hidden'), 3000);
            });
        }

        function carregarListaQuartos() {
            fetch('../backend/api.php?acao=buscar_quartos').then(r => r.json()).then(dados => {
                const tbody = document.getElementById('tabelaQuartos');
                tbody.innerHTML = '';
                if (!dados.sucesso) return;
                dados.quartos.forEach(q => {
                    const tarja = q.status_quarto === 'Livre' ? 'tarja-livre' : q.status_quarto === 'Ocupado' ? 'tarja-ocupado' : 'tarja-limpeza';
                    tbody.innerHTML += `
                        <tr class="border-b border-[#eef0f4] last:border-0">
                            <td class="py-2.5 px-3"><span class="mini-placa num">${q.numero_quarto}</span></td>
                            <td class="hidden sm:table-cell py-2.5 px-3 text-[#46506a]">${q.nome_categoria}</td>
                            <td class="py-2.5 px-3"><span class="tarja-mini ${tarja}">${q.status_quarto}</span></td>
                            <td class="py-2.5 px-3 text-left whitespace-nowrap">
                                <button onclick="abrirModalEditarQuarto(${q.numero_quarto})" class="botao botao-secundario py-1.5 px-3 text-sm">Alterar categoria</button>
                                ${EH_ADMIN && q.status_quarto === 'Livre' ? `<button onclick="confirmarDesativar(${q.numero_quarto})" class="botao py-1.5 px-3 text-sm text-[#46506a] hover:bg-[#eef0f4]">Desativar</button>` : ''}
                            </td>
                        </tr>`;
                });
            });
        }

        function abrirModalEditarQuarto(num) {
            document.getElementById('modalEditarQuarto').classList.remove('hidden');
            document.getElementById('tituloEdicaoQuarto').innerText = num;
            document.getElementById('edit_numero_quarto').value = num;
            document.getElementById('mensagemEditarQuarto').classList.add('hidden');
        }
        function fecharModalEditarQuarto() { document.getElementById('modalEditarQuarto').classList.add('hidden'); }
        function salvarEdicaoQuarto() {
            const num = document.getElementById('edit_numero_quarto').value;
            const cat = document.getElementById('edit_categoria_quarto').value;
            fetch('../backend/api.php?acao=editar_quarto', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ numero: num, nova_categoria: cat })
            }).then(r => r.json()).then(dados => {
                mostrarMsg('mensagemEditarQuarto', dados.mensagem, dados.sucesso);
                if (dados.sucesso) setTimeout(() => { fecharModalEditarQuarto(); carregarListaQuartos(); }, 1400);
            });
        }

        function abrirModalNovoQuarto() {
            document.getElementById('modalNovoQuarto').classList.remove('hidden');
            document.getElementById('mensagemNovoQuarto').classList.add('hidden');
        }
        function fecharModalNovoQuarto() {
            document.getElementById('modalNovoQuarto').classList.add('hidden');
            document.getElementById('novo_numero_quarto').value = '';
        }
        function salvarNovoQuarto() {
            const num = document.getElementById('novo_numero_quarto').value;
            const cat = document.getElementById('nova_categoria_quarto').value;
            fetch('../backend/api.php?acao=adicionar_quarto', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ numero: num, categoria: cat })
            }).then(r => r.json()).then(dados => {
                mostrarMsg('mensagemNovoQuarto', dados.mensagem, dados.sucesso);
                if (dados.sucesso) setTimeout(() => { fecharModalNovoQuarto(); carregarListaQuartos(); }, 1400);
            });
        }

        function abrirModalCaixa() {
            document.getElementById('modalFecharCaixa').classList.remove('hidden');
            document.getElementById('mensagemCaixa').classList.add('hidden');
        }
        function fecharModalCaixa() { document.getElementById('modalFecharCaixa').classList.add('hidden'); }
        function confirmarFechamentoCaixa() {
            fetch('../backend/api.php?acao=fechar_caixa', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({})
            }).then(r => r.json()).then(dados => {
                mostrarMsg('mensagemCaixa', dados.mensagem, dados.sucesso);
                if (dados.sucesso) setTimeout(() => { fecharModalCaixa(); carregarPainel(); }, 1400);
            });
        }

        function abrirModalHistoricoCaixa() {
            document.getElementById('modalHistoricoCaixa').classList.remove('hidden');
            fetch('../backend/api.php?acao=buscar_historico_caixa').then(r => r.json()).then(dados => {
                const tbody = document.getElementById('tabelaHistoricoCaixaBody');
                tbody.innerHTML = '';
                if (dados.sucesso && dados.historico.length > 0) {
                    dados.historico.forEach(dia => {
                        const v = parseFloat(dia.total_dia).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                        tbody.innerHTML += `<tr class="border-b border-stone-50">
                            <td class="py-2.5 font-medium text-stone-800">${dia.data_formatada}</td>
                            <td class="py-2.5 text-center text-stone-500">${dia.qtd_locacoes}</td>
                            <td class="py-2.5 text-right font-bold text-stone-900 num">${v}</td>
                        </tr>`;
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="3" class="py-6 text-center text-stone-400">Nenhum fechamento encontrado.</td></tr>';
                }
            });
        }
        function fecharModalHistoricoCaixa() { document.getElementById('modalHistoricoCaixa').classList.add('hidden'); }

        function abrirModalHistoricoMes() {
            document.getElementById('modalHistoricoMes').classList.remove('hidden');
            fetch('../backend/api.php?acao=buscar_historico_mes').then(r => r.json()).then(dados => {
                const tbody = document.getElementById('tabelaHistoricoMesBody');
                tbody.innerHTML = '';
                if (dados.sucesso && dados.historico.length > 0) {
                    dados.historico.forEach(mes => {
                        const v = parseFloat(mes.total_mes).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                        tbody.innerHTML += `<tr class="border-b border-stone-50">
                            <td class="py-2.5 font-medium text-stone-800">${mes.mes_ano}</td>
                            <td class="py-2.5 text-center text-stone-500">${mes.qtd_locacoes}</td>
                            <td class="py-2.5 text-right font-bold text-stone-900 num">${v}</td>
                        </tr>`;
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="3" class="py-6 text-center text-stone-400">Nenhum fechamento registrado.</td></tr>';
                }
            });
        }
        function fecharModalHistoricoMes() { document.getElementById('modalHistoricoMes').classList.add('hidden'); }

        function abrirModalHistorico() {
            document.getElementById('modalHistorico').classList.remove('hidden');
            fetch('../backend/api.php?acao=buscar_historico').then(r => r.json()).then(dados => {
                const tbody = document.getElementById('tabelaHistoricoBody');
                tbody.innerHTML = '';
                if (dados.sucesso && dados.historico.length > 0) {
                    dados.historico.forEach(loc => {
                        const v     = loc.valor_total
                            ? parseFloat(loc.valor_total).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })
                            : null;
                        const saida = loc.saida
                            ? `<span class="text-stone-500">${loc.saida}</span>`
                            : `<span class="text-amber-600 font-semibold">Em andamento</span>`;
                        const valor = v
                            ? `<span class="num text-stone-900">${v}</span>`
                            : `<span class="text-stone-300">—</span>`;
                        tbody.innerHTML += `<tr class="border-b border-stone-50 hover:bg-stone-50">
                            <td class="py-2.5 text-stone-700">${loc.nome}</td>
                            <td class="py-2.5 text-center font-bold text-stone-800">${loc.numero_quarto}</td>
                            <td class="py-2.5 text-xs">${loc.entrada}</td>
                            <td class="py-2.5 text-xs">${saida}</td>
                            <td class="py-2.5 text-right font-bold text-sm">${valor}</td>
                        </tr>`;
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="5" class="py-6 text-center text-stone-400">Nenhuma locação encontrada.</td></tr>';
                }
            });
        }
        function fecharModalHistorico() { document.getElementById('modalHistorico').classList.add('hidden'); }

        function carregarQuartosInativos() {
            fetch('../backend/api.php?acao=buscar_quartos_inativos').then(r => r.json()).then(dados => {
                const card  = document.getElementById('cardInativos');
                const tbody = document.getElementById('tabelaInativos');
                tbody.innerHTML = '';
                if (dados.sucesso && dados.quartos.length > 0) {
                    card.classList.remove('hidden');
                    dados.quartos.forEach(q => {
                        tbody.innerHTML += `<tr class="border-b border-stone-50">
                            <td class="py-2.5 px-3"><span class="mini-placa num">${q.numero_quarto}</span></td>
                            <td class="py-2.5 px-3 text-[#46506a]">${q.nome_categoria}</td>
                            <td class="py-2.5 px-3 text-center">
                                ${EH_ADMIN ? `<button onclick="reativarQuarto(${q.numero_quarto})"
                                    class="botao botao-secundario py-1.5 px-3 text-sm">Reativar</button>` : '<span class="text-sm text-[#6b7489]">Só o admin reativa</span>'}
                            </td>
                        </tr>`;
                    });
                } else {
                    card.classList.add('hidden');
                }
            });
        }

        function mostrarToast(msg, sucesso) {
            const t = document.getElementById('toastPainel');
            t.innerText = msg;
            t.style.background = sucesso ? '#16a34a' : '#dc2626';
            t.classList.remove('hidden');
            clearTimeout(t._timer);
            t._timer = setTimeout(() => t.classList.add('hidden'), 2800);
        }

        function reativarQuarto(num) {
            fetch('../backend/api.php?acao=reativar_quarto', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ numero: num })
            }).then(r => r.json()).then(dados => {
                mostrarToast(dados.mensagem, dados.sucesso);
                if (dados.sucesso) { carregarListaQuartos(); carregarQuartosInativos(); }
            });
        }

        function confirmarDesativar(num) {
            document.getElementById('numQuartoConfirm').innerText = num;
            document.getElementById('modalConfirmDesativar').classList.remove('hidden');
            document.getElementById('btnConfirmDesativar').onclick = function() {
                document.getElementById('modalConfirmDesativar').classList.add('hidden');
                fetch('../backend/api.php?acao=desativar_quarto', {
                    method: 'POST', headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ numero: num })
                }).then(r => r.json()).then(dados => {
                    mostrarToast(dados.mensagem, dados.sucesso);
                    if (dados.sucesso) { carregarListaQuartos(); carregarQuartosInativos(); }
                });
            };
        }

        carregarPainel();
        carregarListaQuartos();
        carregarQuartosInativos();
    </script>

    <!-- TOAST -->
    <div id="toastPainel" class="hidden fixed bottom-5 left-1/2 -translate-x-1/2 z-50 text-white text-sm font-semibold px-5 py-3 rounded-xl shadow-lg" style="min-width:220px;text-align:center;"></div>

    <!-- MODAL: CONFIRMAR DESATIVAÇÃO -->
    <div id="modalConfirmDesativar" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 fundo-janela" >
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm text-center px-6 py-7">
            <p class="text-stone-800 font-bold text-lg mb-1">Desativar Quarto <span id="numQuartoConfirm"></span>?</p>
            <p class="text-stone-500 text-sm mb-6">O histórico de locações será preservado.</p>
            <div class="flex gap-3">
                <button onclick="document.getElementById('modalConfirmDesativar').classList.add('hidden')"
                    class="flex-1 py-2.5 rounded-xl border border-stone-200 text-stone-600 font-semibold text-sm hover:bg-stone-50 transition">
                    Cancelar
                </button>
                <button id="btnConfirmDesativar"
                    class="flex-1 py-2.5 rounded-xl text-white font-semibold text-sm transition bg-red-600 hover:bg-red-700">
                    Desativar
                </button>
            </div>
        </div>
    </div>
</body>
</html>
