# Sistema de Cálculo de Faturamento de Vendas

Este módulo em PHP simula o faturamento de um produto comercial, utilizando Orientação a Objetos para aplicar descontos baseados no perfil do comprador e calcular a carga tributária devida.

### Funcionalidades

- Entrada de dados comerciais (produto, quantidade, valor unitário).
- Identificação do perfil do cliente (Normal ou Premium).
- Regras de faturamento automáticas:
- Desconto: 10% concedido apenas para clientes do tipo Premium.
- Imposto: Alíquota fixa de 8% calculada de maneira justa após a dedução do desconto.
- Saída financeira com formatação de moeda padrão brasileira (R$).