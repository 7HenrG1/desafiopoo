# Calculadora Automática de Áreas Geométricas

Este projeto consiste em uma estrutura desenvolvida em PHP orientada a objetos capaz de calcular a área de diferentes figuras geométricas (Quadrado, Retângulo e Círculo) a partir de parâmetros dinâmicos coletados via formulário.

## Funcionalidades

- Interface interativa que exibe apenas os campos de medição necessários para a figura selecionada.
- Validação no servidor que impede a inserção de medidas geométricas nulas ou negativas.
- Estrutura Switch Centralizada: Generalização do cálculo matemático dentro de um único método flexível.
- Fórmulas de Negócio Integradas:
  - Quadrado: Área calculada como $\text{lado}^2$ utilizando `pow()`.
  - Retângulo: Área calculada pelo produto da $\text{base} \times \text{altura}$.
  - Círculo: Área obtida através do produto de $\pi \times \text{raio}^2$, consumindo a constante nativa M_PI.
- Retorno formatado estritamente com duas casas decimais.