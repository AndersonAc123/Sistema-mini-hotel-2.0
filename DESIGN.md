---
name: Hostel
description: Sistema de Gestão de Quartos, recepção de quartos por hora em placas esmaltadas.
colors:
  cobalto: "#1d3f8f"
  cobalto-hover: "#18367c"
  cobalto-escuro: "#142a57"
  cobalto-claro: "#dbe5f8"
  filete-azul: "#b9cbf0"
  gelo: "#eef0f4"
  branco: "#ffffff"
  tinta: "#172033"
  tinta-suave: "#5b647a"
  tinta-detalhe: "#46506a"
  borda-campo: "#d3d8e2"
  divisoria: "#e3e7ee"
  livre: "#2e7d5b"
  ocupado: "#b8322a"
  limpeza: "#8f5f07"
typography:
  display:
    fontFamily: "Barlow Condensed, Barlow, sans-serif"
    fontSize: "3.4rem"
    fontWeight: 700
    lineHeight: 1
    letterSpacing: "0.02em"
  headline:
    fontFamily: "Barlow Condensed, Barlow, sans-serif"
    fontSize: "2.25rem"
    fontWeight: 700
    lineHeight: 1
  title:
    fontFamily: "Barlow Condensed, Barlow, sans-serif"
    fontSize: "1.5rem"
    fontWeight: 700
    lineHeight: 1.33
  body:
    fontFamily: "Barlow, system-ui, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.5
  label:
    fontFamily: "Barlow, system-ui, sans-serif"
    fontSize: "0.82rem"
    fontWeight: 700
  inscricao:
    fontFamily: "Barlow, system-ui, sans-serif"
    fontSize: "0.78rem"
    fontWeight: 600
    lineHeight: 1.15
    letterSpacing: "0.06em"
rounded:
  mini: "0.45rem"
  tarja: "0.5rem"
  campo: "0.6rem"
  botao: "0.65rem"
  menu: "0.7rem"
  placa: "0.8rem"
  cartao: "1rem"
  selo: "999px"
spacing:
  xs: "0.6rem"
  sm: "0.75rem"
  md: "1.25rem"
  lg: "1.75rem"
  xl: "2rem"
components:
  button-primary:
    backgroundColor: "{colors.cobalto}"
    textColor: "{colors.branco}"
    rounded: "{rounded.botao}"
    padding: "0.7rem 1.1rem"
  button-primary-hover:
    backgroundColor: "{colors.cobalto-hover}"
  button-secondary:
    backgroundColor: "{colors.branco}"
    textColor: "{colors.cobalto}"
    rounded: "{rounded.botao}"
    padding: "0.7rem 1.1rem"
  button-danger:
    textColor: "{colors.ocupado}"
    rounded: "{rounded.botao}"
    padding: "0.7rem 1.1rem"
  input:
    backgroundColor: "{colors.branco}"
    textColor: "{colors.tinta}"
    rounded: "{rounded.campo}"
    padding: "0.65rem 0.8rem"
  nav-item:
    textColor: "{colors.cobalto-claro}"
    rounded: "{rounded.menu}"
    padding: "0.7rem 0.9rem"
  nav-item-active:
    backgroundColor: "{colors.branco}"
    textColor: "{colors.cobalto}"
  placa:
    backgroundColor: "{colors.cobalto}"
    textColor: "{colors.branco}"
    typography: "{typography.display}"
    rounded: "{rounded.placa}"
    padding: "0.9rem 1rem 0.85rem"
  cartao-quarto:
    backgroundColor: "{colors.branco}"
    rounded: "{rounded.cartao}"
  tarja-livre:
    backgroundColor: "{colors.livre}"
    textColor: "{colors.branco}"
    rounded: "{rounded.tarja}"
    padding: "0.4rem 0.7rem"
  tarja-ocupado:
    backgroundColor: "{colors.ocupado}"
    textColor: "{colors.branco}"
    rounded: "{rounded.tarja}"
    padding: "0.4rem 0.7rem"
  tarja-limpeza:
    backgroundColor: "{colors.limpeza}"
    textColor: "{colors.branco}"
    rounded: "{rounded.tarja}"
    padding: "0.4rem 0.7rem"
  mini-placa:
    backgroundColor: "{colors.cobalto}"
    textColor: "{colors.branco}"
    rounded: "{rounded.mini}"
    height: "2.1rem"
---

# Design System: Hostel

## Overview

**Creative North Star: "A Placa Esmaltada"**

Cada quarto é a placa de ferro esmaltado da porta: número grande e branco sobre azul-cobalto chapado, com um filete branco correndo por dentro da borda, e logo abaixo uma tarja colorida que diz o status. O sistema inteiro sai desse objeto. A barra lateral é a mesma chapa cobalto com o mesmo filete, a marca é uma plaquinha com H, e nas tabelas o número do quarto vira uma miniplaca e o status vira uma tarja pequena.

A tela é feita para ser lida de longe, no projetor. Por isso os números e títulos usam Barlow Condensed em peso 700, grandes e com entrelinha 1, e o status é uma cor sólida com texto branco em vez de um selo discreto. O fundo é um cinza-gelo frio que deixa as placas brancas e cobalto saltarem sem precisar de moldura extra. A densidade é média: a grade de quartos cabe inteira no primeiro viewport, em duas a cinco colunas.

A placa é chapada: sem gradiente, sem parafusos, sem brilho simulado. A recusa confirmada é o painel administrativo genérico de cartões brancos com selo colorido no canto.

**Key Characteristics:**
- Placa cobalto chapada com filete branco interno de 2px, usada em número de quarto, marca, barra lateral e miniplacas.
- Status sempre como tarja sólida de cor com texto branco, nunca como texto colorido solto.
- Barlow Condensed 700 para números e títulos, Barlow para todo o resto.
- Fundo cinza-gelo, superfícies brancas, uma única cor de marca.
- Movimento assinatura: a tarja vira quando o banco muda o status e a placa ganha anel ocre "Mudou agora".

## Colors

Um único azul de marca sobre neutros frios, com três cores de status que só aparecem como tarja.

### Primary
- **Azul-Cobalto Esmaltado** (cobalto): a chapa. Fundo da placa do quarto, da barra lateral, da miniplaca, do botão principal, do bloco "Total a pagar" e da cor do relógio e dos valores em destaque. A escala Tailwind `violet` foi remapeada para tons deste azul, então `violet-700` é o próprio cobalto.
- **Cobalto Pressionado** (cobalto-hover): hover do botão principal.
- **Cobalto Noturno** (cobalto-escuro): seleção de texto e tom mais fundo da escala.
- **Azul de Inscrição** (cobalto-claro): texto da categoria dentro da placa e itens inativos do menu sobre cobalto.
- **Filete Azul** (filete-azul): contorno interno do botão secundário e fundo da seleção de texto.

### Neutral
- **Cinza-Gelo** (gelo): fundo de todas as telas.
- **Branco Esmalte** (branco): cartão do quarto, janelas, campos, filete interno da placa, item ativo do menu.
- **Tinta** (tinta): títulos e texto principal.
- **Tinta Suave** (tinta-suave): subtítulos, rótulos de dados, cabeçalhos de tabela, campos somente leitura.
- **Tinta de Detalhe** (tinta-detalhe): texto do hóspede e do tempo dentro do cartão do quarto.
- **Borda de Campo** (borda-campo) e **Divisória** (divisoria): contorno de campo (1.5px) e linhas entre seções de janela e tabela.

### Status
- **Verde Livre** (livre): quarto livre.
- **Vermelho Ocupado** (ocupado): quarto ocupado.
- **Ocre Limpeza** (limpeza): quarto em limpeza. Escurecido do ocre da direção original (#c98a12) para passar de 4,5:1 com texto branco; essa é uma adaptação de acessibilidade, não um capricho de tom.

### Named Rules
**The Tarja Rule.** Verde, vermelho e ocre são status. Aparecem como tarja sólida com texto branco (no cartão, nos contadores do topo, na tarja pequena das tabelas) e como cor de mensagem de sucesso ou erro. O vermelho também marca a única ação destrutiva em texto (cancelar check-in). Nenhuma das três decora superfície, ícone ou título.

**The Ocre de Atenção Rule.** O ocre tem um segundo papel, e só esse: chamar o olho. É o anel de foco do teclado (3px) e o anel e o selo "Mudou agora" da placa que o banco acabou de alterar.

**The Uma Chapa Rule.** Só existe um azul de marca. Nenhuma segunda cor de acento entra no sistema.

## Typography

**Display Font:** Barlow Condensed (com Barlow, sans-serif), servida localmente em 600 e 700.
**Body Font:** Barlow (com system-ui, sans-serif), servida localmente em 400 a 700.

**Character:** A condensada é a letra pintada na placa, alta e econômica, legível do fundo da sala. A Barlow normal é a mesma família em largura de leitura, então as duas conversam sem atrito.

### Hierarchy
- **Display** (Barlow Condensed 700, 3.4rem, entrelinha 1, 0.02em): número do quarto na placa. Na tela de login a palavra HOSTEL usa a mesma placa em 5.5rem.
- **Headline** (Barlow Condensed 700, 2.25rem, entrelinha 1): título de cada tela (Quartos, Clientes, Painel gerencial, Entrar). Valores grandes como o relógio, o total a pagar e o faturamento usam a mesma família em 1.875rem a 3rem.
- **Title** (Barlow Condensed 700, 1.5rem): título de janela e de bloco no painel.
- **Body** (Barlow 400, 1rem): texto corrido, subtítulos, células de tabela.
- **Label** (Barlow 700, 0.82rem): rótulo de campo, sempre acima do campo.
- **Inscrição** (Barlow 600, 0.78rem, 0.06em, maiúsculas): nome da categoria gravado dentro da placa, logo abaixo do número. Uso restrito à placa.

### Named Rules
**The Número Condensado Rule.** Todo número que importa (quarto, contador, hora, valor em reais) vai em Barlow Condensed 700 com algarismos tabulares. CPF, telefone, datas e valores em tabela usam `tabular-nums` para alinhar coluna a coluna.

## Layout

Barra lateral fixa de 15rem à esquerda e área de trabalho à direita, com conteúdo centrado em largura máxima de 1180px e respiro lateral de 1.5rem (2.5rem em telas grandes). O topo de cada tela é uma faixa com título e subtítulo à esquerda e a ação ou o relógio à direita, alinhados pela base, seguida de 1.75rem de espaço.

A grade de quartos tem 2 colunas no celular, 3 a partir de 640px, 4 a partir de 1024px e 5 a partir de 1280px, com 1.25rem de vão. No painel, uma coluna lateral e duas colunas de conteúdo com 1.5rem de vão. Abaixo de 768px a barra lateral deixa de ser fixa e vira uma faixa horizontal no topo com os itens do menu em linha.

Janelas (check-in, check-out, limpeza, cliente) abrem centradas sobre um véu azul-noite translúcido (rgba(13,27,56,.55)) com desfoque de 2px, largura entre 24rem e 32rem e cabeçalho separado por divisória.

## Elevation & Depth

A placa em si é chapada. A profundidade é pouca e só no cartão que segura a placa: uma sombra curta e fria, tingida de tinta, que cresce no hover junto com uma subida de 3px. Janelas usam sombra grande para se destacar do véu. O item ativo do menu ganha uma sombra curta para parecer uma placa branca encostada na chapa cobalto.

### Shadow Vocabulary
- **Repouso do cartão** (`box-shadow: 0 1px 2px rgba(23,32,51,.06), 0 6px 16px -10px rgba(23,32,51,.25)`): cartão de quarto parado. A tabela de clientes usa uma variante quase igual.
- **Cartão erguido** (`box-shadow: 0 2px 4px rgba(23,32,51,.08), 0 14px 26px -14px rgba(23,32,51,.4)`): hover do cartão, junto com `translateY(-3px)`.
- **Anel mudou** (`box-shadow: 0 0 0 3px #8f5f07, 0 14px 26px -14px rgba(23,32,51,.4)`): placa cujo status o banco acabou de mudar.
- **Placa encostada** (`box-shadow: 0 2px 6px -2px rgba(0,0,0,.35)`): item ativo do menu e selo "Mudou agora".
- **Foco de campo** (`box-shadow: 0 0 0 3px rgba(29,63,143,.15)`): halo cobalto do campo em foco.

### Named Rules
**The Chapa Lisa Rule.** A placa não leva gradiente, brilho, textura nem parafuso. O esmalte é sugerido só pela cor chapada e pelo filete branco interno.

## Shapes

Cantos arredondados em toda parte, crescendo com o tamanho do objeto: miniplaca 0.45rem, tarja 0.5rem, campo 0.6rem, botão 0.65rem, item de menu 0.7rem, placa 0.8rem, cartão e janela 1rem. O selo "Mudou agora" é a única pílula.

A forma assinatura é o filete interno: uma borda branca recuada da borda da chapa, com raio um pouco menor que o da chapa. Na placa grande são 2px recuados 5px; na miniplaca e na plaquinha da marca são 1.5px recuados 3px; na barra lateral é uma linha vertical de 2px a 6px da borda direita. Na plaquinha da marca a cor se inverte (chapa branca, filete e letra cobalto).

## Components

### Buttons
Firmes e grandes, pensados para clique certeiro durante a demonstração.
- **Shape:** cantos suaves (0.65rem), peso 700, ícone opcional à esquerda com 0.5rem de vão.
- **Primary:** chapa cobalto com texto branco, 0.7rem por 1.1rem. Em janela vira largura total com 0.75rem de altura extra e texto 1.125rem.
- **Hover / Focus:** hover escurece para cobalto pressionado em 150ms; ao pressionar encolhe para 98%; foco de teclado é o anel ocre de 3px.
- **Secondary:** fundo branco, texto cobalto, contorno interno de 1.5px em filete azul; hover tinge o fundo de azul muito claro.
- **Danger:** só texto em vermelho ocupado sobre fundo transparente; hover ganha fundo rosado claro. Uso único: desfazer um check-in lançado por engano.
- **Disabled:** 50% de opacidade.

### Cards / Containers
- **Cartão do quarto:** branco, cantos de 1rem, sombra de repouso. Empilha placa, tarja e detalhe (hóspede, entrada, tempo) e termina com a ação do status em cobalto 700 seguida de seta; no hover a ação ganha sublinhado. O cartão inteiro é o botão.
- **Blocos do painel e tabela de clientes:** brancos, cantos de 1rem, padding de 1.5rem, título em Title.

### Inputs / Fields
- **Style:** fundo branco, contorno de 1.5px em borda de campo, cantos de 0.6rem, 0.65rem por 0.8rem, cursor cobalto, placeholder em cinza azulado.
- **Focus:** borda vira cobalto e ganha halo cobalto de 3px a 15%.
- **Somente leitura:** fundo cinza muito claro e texto em tinta suave.
- **Rótulo:** sempre acima, em Label.

### Navigation
- **Style:** barra lateral cobalto chapada com filete branco vertical. No topo, a plaquinha com H e o nome Hostel em Barlow Condensed.
- **Itens:** ícone de traço 1.8 e rótulo em Barlow 600, azul de inscrição; hover clareia para branco sobre véu branco a 8%; o item ativo vira uma placa branca com texto cobalto e sombra curta.
- **Rodapé:** cartão do usuário em cobalto noturno translúcido com nome, perfil e Sair.
- **Mobile:** faixa horizontal no topo, itens em linha.

### Placa Esmaltada (signature)
O componente que define o sistema. Chapa cobalto com cantos de 0.8rem e filete branco interno de 2px; número do quarto centrado em Display; abaixo, a categoria em Inscrição. Logo embaixo da placa, a tarja de status em cor sólida, cantos de 0.5rem, texto branco 700.

**Movimento:** quando o banco muda o status sozinho, a tarja vira em X (700ms, curva `cubic-bezier(.2,.8,.2,1)`), a placa ganha o anel ocre e o selo "Mudou agora" até o próximo clique. Com movimento reduzido, nada anima; o anel e o selo continuam.

### Contadores
Tarjas chapadas na cor do status, com o número em Barlow Condensed 1.6rem e o rótulo em Barlow 700 ao lado. Ficam no topo da tela de quartos e anunciam mudança para leitores de tela.

### Miniplaca e Tarja Pequena
Em tabelas e no painel, o número do quarto é uma miniplaca (cobalto, 2.1rem de altura, filete de 1.5px) e o status é uma tarja pequena (cor do status, 0.4rem de canto, texto branco 700). Mesmo vocabulário da placa grande, em tamanho de linha de tabela.

## Do's and Don'ts

### Do:
- **Do** mostrar todo número de quarto como placa ou miniplaca cobalto com filete branco interno.
- **Do** mostrar todo status como tarja sólida (verde livre, vermelho ocupado, ocre limpeza) com texto branco.
- **Do** usar Barlow Condensed 700 com algarismos tabulares para números, títulos e valores.
- **Do** manter o fundo cinza-gelo e as superfícies brancas, com o cobalto como única cor de marca.
- **Do** usar o ocre escurecido (limpeza) e não o ocre claro original, para manter 4,5:1 com texto branco.
- **Do** respeitar movimento reduzido: sem virada, sem subida, sem animação de janela.

### Don't:
- **Don't** usar gradiente, brilho, textura ou parafusos na placa; ela é chapada.
- **Don't** usar verde, vermelho ou ocre como decoração, cor de ícone ou fundo de superfície; fora o anel de foco e o "Mudou agora", ocre é status.
- **Don't** voltar ao painel genérico de cartões brancos com selo colorido no canto.
- **Don't** introduzir uma segunda cor de acento nem os cinzas quentes (stone) da versão antiga.
