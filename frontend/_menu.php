<?php
// Essa parte desenha a barra lateral comum, marcando a tela atual em $paginaAtual
$podePainel = in_array($_SESSION['nivel'] ?? '', ['admin', 'gerente']);
$itensMenu = [
    ['recepcao', 'recepcao.php', 'Quartos', 'M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M9 21v-4h6v4M9 8h.01M15 8h.01M9 12h.01M15 12h.01'],
    ['clientes', 'clientes.php', 'Clientes', 'M16 19v-1a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v1M9 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM22 19v-1a4 4 0 0 0-3-3.87M16 4.13a3 3 0 0 1 0 5.74'],
];
if ($podePainel) {
    $itensMenu[] = ['painel', 'painel.php', 'Painel gerencial', 'M3 3v18h18M7 15l4-4 3 3 5-6'];
}
$nomeNivel = ['admin' => 'Administrador', 'gerente' => 'Gerente', 'recepcao' => 'Recepção'][$_SESSION['nivel'] ?? ''] ?? '';
?>
<aside class="menu-lateral">
    <a href="recepcao.php" class="flex items-center gap-3 px-5 pt-6 pb-7">
        <span class="placa-mini" aria-hidden="true">H</span>
        <span class="leading-tight">
            <span class="block font-placa text-2xl font-bold tracking-wide text-white">Hostel</span>
            <span class="block text-xs text-violet-200">Gestão de Quartos</span>
        </span>
    </a>

    <nav class="flex-1 px-3 space-y-1" aria-label="Menu principal">
        <?php foreach ($itensMenu as [$id, $link, $rotulo, $icone]): ?>
            <a href="<?= $link ?>" class="item-menu <?= $paginaAtual === $id ? 'ativo' : '' ?>" <?= $paginaAtual === $id ? 'aria-current="page"' : '' ?>>
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?= $icone ?>"/></svg>
                <?= $rotulo ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="mx-3 mb-5 mt-6 rounded-xl bg-violet-900/60 px-4 py-3">
        <p class="text-sm font-semibold text-white truncate"><?= htmlspecialchars($_SESSION['nome'] ?? '') ?></p>
        <p class="text-xs text-violet-200"><?= $nomeNivel ?></p>
        <a href="logout.php" class="mt-2 inline-flex items-center gap-1.5 text-sm font-medium text-violet-100 hover:text-white">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
            Sair
        </a>
    </div>
</aside>
