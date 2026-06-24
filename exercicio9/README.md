# Calculadora e Classificadora de IMC

Este projeto implementa uma ferramenta em PHP orientada a objetos para automatizar o cálculo e a triagem do Índice de Massa Corporal (IMC) com base nos parâmetros da Organização Mundial da Saúde (OMS).

## Funcionalidades

- Entrada e validação rigorosa de dados biométricos (nome, peso e altura).
- Cálculo de Precisão: Executa a fórmula padrão $peso / altura^2$ encapsulada na classe.
- Classificação Condicional: Categorização automatizada do estado de peso do paciente:
  - Abaixo do peso: IMC menor que 18.5
  - Peso normal: IMC entre 18.5 e 24.9
  - Sobrepeso: IMC entre 25.0 e 29.9
  - Obesidade: IMC igual ou maior que 30.0
- Formatação numérica adaptada para o padrão brasileiro de medidas.