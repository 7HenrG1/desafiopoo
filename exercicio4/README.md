# Sistema de Autonomia e Custo Veicular

Este projeto realiza cálculos de desempenho de automóveis com base na relação litros/consumo e fornece estimativas financeiras por quilômetro rodado e monitoramento do plano de manutenção.

## Funcionalidades

- Entrada multidimensional de dados (modelo, combustível, volume do tanque, consumo médio e quilometragem atual).
- Reutilização de lógica interna para capturar as oscilações de preço do mercado de combustíveis simulado.
- Métodos auxiliares de validação de dados garantindo integridade numérica.
- Autonomia: Entrega do alcance máximo em quilômetros com um único tanque cheio.
- Custo por Km: Determinação do impacto financeiro direto para cada quilômetro rodado.
- Diagnóstico de Revisão: Sistema inteligente que verifica o odômetro e avisa o motorista quando a manutenção preventiva de 10.000 em 10.000 km está próxima ou vencida.