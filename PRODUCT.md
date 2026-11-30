# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Professor e turma de Banco de Dados II (Unimontes), que assistem à demonstração ao vivo no projetor da sala, operada por um dos alunos. O sistema é uma demonstração acadêmica: não há recepcionista real usando no dia a dia, embora o cenário simulado seja a recepção de uma pousada que aluga quartos por hora.

## Product Purpose

Sistema web de gestão de quartos por hora para a recepção de um hostel/pousada: grade de quartos com status, check-in, check-out com cobrança por hora, liberação após limpeza, cancelamento de check-in, cadastro de clientes, preços por categoria, gestão de quartos, fechamento de caixa e relatórios. Existe para demonstrar no Seminário II um banco de dados relacional com triggers, views e índices sendo usado por uma aplicação real. Sucesso é o professor ver as regras do banco agindo pela interface (status mudando sozinho, check-in barrado, valor calculado) sem explicação extra.

## Positioning

As regras do ciclo do quarto vivem no banco (triggers), não no PHP: a interface mostra o efeito do banco agindo.

## Operating Context

Apresentado em 30/11/2026, aberto no navegador via MAMP em localhost:8888, em notebook Mac ligado ao projetor. Perfis: recepcao, gerente e admin, todos com senha abc123. Base simulada com 16 clientes, 148 locações (set-nov 2026), nove quartos em três categorias (Beliche Compartilhado R$ 30/h, Quarto Privativo R$ 45/h, Suíte Premium R$ 80/h), quarto 303 desativado.

## Capabilities and Constraints

- PHP 8 com PDO, MySQL/MariaDB, Tailwind carregado localmente (frontend/tailwind.js), sem build step.
- Telas: login.html, recepcao.php, painel.php; lógica de tela em app.js; API em backend/api.php.
- Cobrança por hora, mínimo de uma hora, fração conta como hora inteira.
- Cliente identificado por CPF único; exclusão de cliente só sem locações.
- Gerente e admin acessam o painel; recepção não.

## Brand Commitments

Nome do produto: "Hostel", subtítulo "Sistema de Gestão de Quartos". Interface em português do Brasil.

## Evidence on Hand

Dados simulados em carga/dados_simulados.sql. Nenhum cliente real, depoimento ou métrica de uso existe; não inventar.

## Product Principles

1. O efeito do banco tem que ser visível: status, bloqueios e valores aparecem na tela no momento em que acontecem.
2. Cada ação da recepção cabe em poucos cliques, sem esconder o que o banco fez.
3. Legível de longe: a demonstração é vista no projetor.
