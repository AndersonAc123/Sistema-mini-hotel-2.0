---
version: 1
slug: "frontend-recepcao-php"
primary_target: "frontend/recepcao.php"
related_targets: ["frontend/clientes.php","frontend/painel.php","frontend/login.html"]
---

Escopo: telas de operação do Hostel (login, recepção, clientes, painel). Modo Operate. Público: professor e turma no projetor; demonstração acadêmica.

## Direction contract

THESIS: Cada quarto é a placa esmaltada da porta: número grande branco em placa azul-cobalto, e o status é uma tarja colorida logo abaixo. Recusa o painel administrativo genérico de cartões brancos com selo.

OWN-WORLD: Barra lateral azul-cobalto #1d3f8f com filete branco; fundo cinza-gelo #eef0f4; placas cobalto de cantos arredondados com filete branco interno; tarjas de status verde #2e7d5b, vermelho #b8322a, ocre #c98a12, usadas só como status. Barlow Condensed para números e títulos, Barlow para o resto.

STORY: Quem olha entende em um segundo quais quartos estão livres, ocupados ou em limpeza, quem está em cada um e há quanto tempo; cadastra e encontra hóspedes sem passar pelo check-in; vê o banco mudar o status sozinho.

FIRST VIEWPORT: Barra lateral à esquerda (marca em placa, Quartos, Clientes, Painel, usuário e Sair). Topo da área principal: título Quartos, contadores em tarjas e relógio. Abaixo, grade de placas em 4 ou 5 colunas, todas visíveis sem rolagem; clicar abre a ação do status.

FORM: Placa Esmaltada, pick sobre o segundo sorteio (posição 1 da minha lista). seed:a6bb63145bb9c5a8. Movimento assinatura: quando o banco muda o status de um quarto, a tarja vira (flip) e a placa fica marcada com um anel ocre "mudou agora" até o próximo clique.

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance
