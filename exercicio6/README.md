# Sistema de Simulação e Conversão Cambial

Este módulo desenvolvido em PHP adota princípios de Orientação a Objetos para emular o comportamento de uma calculadora de câmbio internacional, permitindo que o usuário informe cotações manuais para simular cenários econômicos em tempo real.

## Funcionalidades

- Entrada manual de dados econômicos (Montante em Reais, Moeda Destino e Taxa de Câmbio).
- Suporte inicial a rotas cambiais para:
- USD: Dólar Americano.
- EUR: Euro.
- Validação estrita de entradas numéricas (impede cotações nulas ou negativas).
- Formatação Internacional: Lógica condicional (switch) configurada para aplicar as regras exatas de pontuação de milhar e decimal conforme a cultura monetária do país de destino (padrão norte-americano ou padrão europeu).