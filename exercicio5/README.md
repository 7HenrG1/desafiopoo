# Sistema de Simulação e Movimentação de Estoque

Este projeto implementa uma estrutura orientada a objetos para o gerenciamento de inventário de produtos, simulando o comportamento de sistemas de ERP comerciais para fluxos de entrada e saída.

## Funcionalidades

- Registro e definição das propriedades do produto de forma segura (encapsulamento).
- Entrada no Estoque: Incrementa o saldo do item de forma cumulativa com base na movimentação simulada.
- Saída do Estoque: Reduz a quantidade guardada, contendo proteção backend que impede a ocorrência de saldos negativos ou vendas sem mercadoria disponível.
- Consulta de Valor Consolidado: Método matemático que gera dinamicamente a avaliação patrimonial total do produto (Quantidade atual x Valor Unitário).