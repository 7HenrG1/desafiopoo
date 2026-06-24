# Simulador de Parcelamento com Juros Compostos

Este projeto fornece uma estrutura em PHP orientada a objetos para realizar simulações de financiamentos ou compras parceladas sob o regime de juros compostos.

## Funcionalidades

- Entrada de múltiplos parâmetros financeiros (valor presente, quantidade de períodos e taxa nominal).
- Conversão automática e segura da taxa percentual inserida para base decimal.
- Cálculo da Parcela: Determinação do valor mensal fixo aplicando a fórmula exponencial através de `pow()`.
- Diferença de Juros: Apresenta de forma transparente ao usuário a quantia extra despendida em relação ao preço original à vista.
- Formatação de Moeda: Adaptação dos retornos financeiros para a formatação monetária padrão do Brasil (R$).