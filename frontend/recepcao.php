<?php
session_start();
if (!isset($_SESSION['id_usuario'])) { header("Location: login.html"); exit; }
$tituloPagina = 'Quartos';
$paginaAtual = 'recepcao';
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

            <div class="flex flex-wrap items-end justify-between gap-4 mb-7">
                <div>
                    <h1 class="font-placa text-4xl font-bold text-[#172033] leading-none">Quartos</h1>
                    <p class="mt-1.5 text-[#5b647a]">Clique em um quarto para fazer check-in, check-out ou liberar depois da limpeza.</p>
                </div>
                <p class="text-right">
                    <span id="relogioData" class="block text-sm font-semibold text-[#5b647a]"></span>
                    <span id="relogioHora" class="num font-placa text-3xl font-bold text-cobalto leading-none"></span>
                </p>
            </div>

            <div class="flex flex-wrap gap-3 mb-7" role="status" aria-live="polite">
                <span class="contador" style="background:var(--livre)"><b id="contLivre" class="num">0</b> Livres</span>
                <span class="contador" style="background:var(--ocupado)"><b id="contOcupado" class="num">0</b> Ocupados</span>
                <span class="contador" style="background:var(--limpeza)"><b id="contLimpeza" class="num">0</b> Em limpeza</span>
            </div>

            <!-- Grade de placas (preenchida pelo app.js) -->
            <div id="listaQuartos" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-5" aria-live="polite"></div>
        </main>
    </div>

    <!-- ================= JANELA: CHECK-IN ================= -->
    <div id="modalCheckin" role="dialog" aria-modal="true" aria-labelledby="tituloModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 fundo-janela">
        <div class="janela bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[94vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 pt-5 pb-4 border-b border-[#e3e7ee]">
                <h2 id="tituloModal" class="font-placa text-2xl font-bold text-[#172033]">Check-in</h2>
                <button type="button" onclick="fecharModal()" aria-label="Fechar" class="p-1.5 -m-1 rounded-lg text-[#6b7489] hover:text-[#172033] hover:bg-[#eef0f4]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form id="formCheckin" class="px-6 py-5 space-y-4" autocomplete="off">
                <input type="hidden" id="quarto_selecionado">

                <!-- Hóspede: busca no cadastro ou digita um novo -->
                <div class="relative">
                    <label for="buscaCliente" class="rotulo">Hóspede cadastrado</label>
                    <input type="search" id="buscaCliente" class="campo" placeholder="Busque por nome ou CPF" aria-autocomplete="list" aria-controls="resultadosCliente">
                    <ul id="resultadosCliente" role="listbox" class="hidden absolute z-10 left-0 right-0 mt-1 max-h-56 overflow-y-auto rounded-xl bg-white shadow-xl ring-1 ring-[#d3d8e2]"></ul>
                    <p id="avisoCliente" class="mt-1.5 text-sm text-[#5b647a]">Não achou? Preencha os dados abaixo e o cliente é cadastrado no check-in.</p>
                </div>

                <div>
                    <label for="nome" class="rotulo">Nome completo *</label>
                    <input type="text" id="nome" required class="campo">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="cpf" class="rotulo">CPF *</label>
                        <input type="text" id="cpf" placeholder="000.000.000-00" maxlength="14" required class="campo num">
                    </div>
                    <div>
                        <label for="telefone" class="rotulo">Telefone *</label>
                        <input type="text" id="telefone" placeholder="(00) 00000-0000" maxlength="15" required class="campo num">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="data_nascimento" class="rotulo">Nascimento *</label>
                        <input type="text" id="data_nascimento" placeholder="DD/MM/AAAA" maxlength="10" required class="campo num">
                    </div>
                    <div>
                        <label for="placa_veiculo" class="rotulo">Placa do veículo</label>
                        <input type="text" id="placa_veiculo" placeholder="ABC-1234" class="campo">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1 border-t border-[#e3e7ee]">
                    <div class="pt-3">
                        <label for="data_hora_entrada" class="rotulo">Entrada *</label>
                        <input type="text" id="data_hora_entrada" placeholder="DD/MM/AAAA HH:MM" maxlength="16" required class="campo num">
                    </div>
                    <div class="pt-3">
                        <label for="data_hora_saida_estimada" class="rotulo">Saída prevista</label>
                        <input type="text" id="data_hora_saida_estimada" placeholder="DD/MM/AAAA HH:MM" maxlength="16" class="campo num">
                    </div>
                </div>

                <button type="submit" class="botao botao-principal w-full py-3 text-lg">Confirmar check-in</button>
                <div id="mensagemModal" class="text-center font-semibold hidden" role="alert"></div>
            </form>
        </div>
    </div>

    <!-- ================= JANELA: CHECK-OUT ================= -->
    <div id="modalCheckout" role="dialog" aria-modal="true" aria-labelledby="tituloCheckout" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 fundo-janela">
        <div class="janela bg-white rounded-2xl shadow-2xl w-full max-w-md">
            <div class="flex items-center justify-between px-6 pt-5 pb-4 border-b border-[#e3e7ee]">
                <h2 id="tituloCheckout" class="font-placa text-2xl font-bold text-[#172033]">Check-out do quarto <span id="numQuartoCheckout" class="num"></span></h2>
                <button type="button" onclick="fecharModalCheckout()" aria-label="Fechar" class="p-1.5 -m-1 rounded-lg text-[#6b7489] hover:text-[#172033] hover:bg-[#eef0f4]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="px-6 py-5">
                <dl class="space-y-2.5 mb-4">
                    <div class="flex justify-between gap-4"><dt class="text-[#5b647a]">Hóspede</dt><dd class="font-bold text-right" id="checkoutNome">–</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-[#5b647a]">Entrada</dt><dd class="num font-semibold" id="checkoutEntrada">–</dd></div>
                    <div class="flex justify-between gap-4" id="rowSaidaEstimada"><dt class="text-[#5b647a]">Saída prevista</dt><dd class="num font-semibold" id="checkoutSaidaEstimada">–</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-[#5b647a]">Horas cobradas</dt><dd class="num font-semibold" id="checkoutHoras">–</dd></div>
                </dl>

                <div class="mb-4">
                    <label for="data_hora_saida_input" class="rotulo">Data e hora de saída *</label>
                    <input type="text" id="data_hora_saida_input" placeholder="DD/MM/AAAA HH:MM" maxlength="16" class="campo num">
                </div>

                <div class="flex items-baseline justify-between rounded-xl bg-cobalto px-5 py-4 mb-4 text-white">
                    <span class="font-semibold text-violet-100">Total a pagar</span>
                    <span class="num font-placa text-4xl font-bold">R$ <span id="checkoutTotal">0,00</span></span>
                </div>

                <input type="hidden" id="id_locacao_checkout">
                <input type="hidden" id="quarto_checkout">
                <input type="hidden" id="entrada_iso_checkout">
                <input type="hidden" id="valor_hora_checkout">

                <button type="button" onclick="confirmarCheckout()" class="botao botao-principal w-full py-3 text-lg">Finalizar e enviar para limpeza</button>
                <button type="button" onclick="cancelarCheckin()" class="botao botao-perigo w-full mt-2 py-2.5">Cancelar check-in lançado por engano</button>
                <div id="mensagemCheckout" class="text-center font-semibold mt-2 hidden" role="alert"></div>
            </div>
        </div>
    </div>

    <!-- ================= JANELA: LIMPEZA ================= -->
    <div id="modalLimpeza" role="dialog" aria-modal="true" aria-labelledby="tituloLimpeza" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 fundo-janela">
        <div class="janela bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="flex items-center justify-between px-6 pt-5 pb-4 border-b border-[#e3e7ee]">
                <h2 id="tituloLimpeza" class="font-placa text-2xl font-bold text-[#172033]">Quarto <span id="numQuartoLimpeza" class="num"></span> em limpeza</h2>
                <button type="button" onclick="fecharModalLimpeza()" aria-label="Fechar" class="p-1.5 -m-1 rounded-lg text-[#6b7489] hover:text-[#172033] hover:bg-[#eef0f4]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="px-6 py-6">
                <p class="font-semibold text-lg mb-1">A limpeza deste quarto terminou?</p>
                <p class="text-[#5b647a] mb-5">Ao liberar, o quarto volta para Livre e aceita um novo check-in.</p>
                <input type="hidden" id="quarto_limpeza_id">
                <div id="mensagemLimpeza" class="font-semibold mb-3 hidden" role="alert"></div>
                <button type="button" onclick="confirmarLimpeza()" class="botao w-full py-3 text-lg text-white" style="background:var(--livre)">Liberar quarto</button>
            </div>
        </div>
    </div>

    <script src="app.js?v=5"></script>
</body>
</html>
