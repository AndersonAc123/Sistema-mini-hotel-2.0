<?php
session_start();
if (!isset($_SESSION['id_usuario'])) { header("Location: login.html"); exit; }
$tituloPagina = 'Clientes';
$paginaAtual = 'clientes';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php include '_head.php'; ?>
</head>
<body>
    <?php include '_menu.php'; ?>

    <div class="area-trabalho">
        <main class="mx-auto max-w-[1180px] px-6 py-8 lg:px-10">

            <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
                <div>
                    <h1 class="font-placa text-4xl font-bold text-[#172033] leading-none">Clientes</h1>
                    <p class="mt-1.5 text-[#5b647a]"><span id="totalClientes" class="num font-semibold">0</span> hóspedes cadastrados. O cadastro pode ser feito aqui ou direto no check-in.</p>
                </div>
                <button type="button" onclick="abrirCliente()" class="botao botao-principal">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    Novo cliente
                </button>
            </div>

            <div class="mb-4 max-w-md">
                <label for="filtroClientes" class="sr-only">Buscar cliente</label>
                <input type="search" id="filtroClientes" class="campo" placeholder="Buscar por nome, CPF ou telefone">
            </div>

            <div class="overflow-x-auto rounded-2xl bg-white shadow-[0_1px_2px_rgba(23,32,51,.06),0_8px_20px_-14px_rgba(23,32,51,.3)]">
                <table class="w-full min-w-[760px] text-left">
                    <thead>
                        <tr class="text-sm text-[#5b647a] border-b-2 border-[#e3e7ee]">
                            <th class="px-5 py-3 font-bold">Nome</th>
                            <th class="px-4 py-3 font-bold">CPF</th>
                            <th class="px-4 py-3 font-bold">Telefone</th>
                            <th class="px-4 py-3 font-bold">Nascimento</th>
                            <th class="px-4 py-3 font-bold text-right">Hospedagens</th>
                            <th class="px-4 py-3 font-bold">Situação</th>
                            <th class="px-5 py-3"><span class="sr-only">Ações</span></th>
                        </tr>
                    </thead>
                    <tbody id="tabelaClientes"></tbody>
                </table>
                <p id="semClientes" class="hidden px-5 py-10 text-center text-[#5b647a]">Nenhum cliente encontrado para essa busca.</p>
            </div>
        </main>
    </div>

    <!-- ================= JANELA: CLIENTE ================= -->
    <div id="modalCliente" role="dialog" aria-modal="true" aria-labelledby="tituloCliente" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 fundo-janela">
        <div class="janela bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="flex items-center justify-between px-6 pt-5 pb-4 border-b border-[#e3e7ee]">
                <h2 id="tituloCliente" class="font-placa text-2xl font-bold text-[#172033]">Novo cliente</h2>
                <button type="button" onclick="fecharCliente()" aria-label="Fechar" class="p-1.5 -m-1 rounded-lg text-[#6b7489] hover:text-[#172033] hover:bg-[#eef0f4]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="formCliente" class="px-6 py-5 space-y-4" autocomplete="off">
                <input type="hidden" id="idCliente">
                <div>
                    <label for="cliNome" class="rotulo">Nome completo *</label>
                    <input type="text" id="cliNome" required class="campo">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="cliCpf" class="rotulo">CPF *</label>
                        <input type="text" id="cliCpf" placeholder="000.000.000-00" maxlength="14" required class="campo num">
                    </div>
                    <div>
                        <label for="cliTelefone" class="rotulo">Telefone *</label>
                        <input type="text" id="cliTelefone" placeholder="(00) 00000-0000" maxlength="15" required class="campo num">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="cliNascimento" class="rotulo">Nascimento *</label>
                        <input type="text" id="cliNascimento" placeholder="DD/MM/AAAA" maxlength="10" required class="campo num">
                    </div>
                    <div>
                        <label for="cliPlaca" class="rotulo">Placa da última hospedagem</label>
                        <input type="text" id="cliPlaca" readonly class="campo" placeholder="Sem veículo registrado">
                    </div>
                </div>
                <p class="text-sm text-[#5b647a]">A placa é registrada a cada check-in, porque o hóspede pode chegar com outro veículo.</p>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="fecharCliente()" class="botao botao-secundario flex-1">Cancelar</button>
                    <button type="submit" class="botao botao-principal flex-1">Salvar cliente</button>
                </div>
                <div id="mensagemCliente" class="text-center font-semibold hidden" role="alert"></div>
            </form>
        </div>
    </div>

    <!-- aviso rápido no rodapé -->
    <div id="aviso" class="hidden fixed bottom-6 left-1/2 -translate-x-1/2 z-50 rounded-xl px-5 py-3 font-semibold text-white shadow-lg" role="status"></div>

    <script src="clientes.js?v=5"></script>
</body>
</html>
