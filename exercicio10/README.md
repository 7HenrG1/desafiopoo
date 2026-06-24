# Sistema de Controle e Cálculo de Hospedagem

Este software foi projetado utilizando o paradigma de Orientação a Objetos em PHP para gerenciar e simular a precificação de estadias em hotéis ou pousadas com base nas noites reservadas e no modelo de quarto escolhido.

## Funcionalidades

- Registro e higienização das informações do hóspede através do backend.
- Estruturação de Tarifas: Mapeia as diárias do estabelecimento usando estruturas associativas (array), mitigando o uso de blocos extensivos de código condicional.
- Simples: R$ 120,00 por noite.
- Luxo: R$ 200,00 por noite.
- Suíte: R$ 350,00 por noite.
- Desconto por Longa Estadia: Aplica um benefício automático de 5% de abatimento sobre o total das diárias caso o hóspede reserve um período estrito superior a 5 noites.
- Mensagem de Boas-Vindas: Processamento de método string para a personalização do acolhimento inicial do hóspede.