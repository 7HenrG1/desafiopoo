<?php

class ReservaHotel {
    // Propriedades privadas
    private string $hospede;
    private int $noites;
    private string $tipoQuarto;

    // Tabela de preços utilizando array associativo para facilitar manutenção
    private const TARIFAS = [
        'simples' => 120.00,
        'luxo'    => 200.00,
        'suite'   => 350.00
    ];

    // Regras de negócio para desconto
    private const LIMITE_NOITES_DESCONTO = 5;
    private const PERCENTUAL_DESCONTO = 0.05; // 5% de desconto para longas estadias

    /**
     * Construtor da classe
     */
    public function __construct(string $hospede, int $noites, string $tipoQuarto) {
        $this->hospede = $this->validarNome($hospede);
        $this->noites = $this->validarNoites($noites);
        $this->tipoQuarto = $this->validarTipoQuarto($tipoQuarto);
    }

    // --- Métodos Auxiliares de Validação ---

    private function validarNome(string $nome): string {
        $limpo = trim($nome);
        if (empty($limpo)) {
            throw new Exception("O nome do hóspede deve ser preenchido.");
        }
        return $limpo;
    }

    private function validarNoites(int $noites): int {
        if ($noites <= 0) {
            throw new Exception("O número de noites deve ser maior que zero.");
        }
        return $noites;
    }

    private function validarTipoQuarto(string $tipo): string {
        $tipoLimpo = strtolower(trim($tipo));
        if (!array_key_exists($tipoLimpo, self::TARIFAS)) {
            throw new Exception("Tipo de quarto inválido selecionado.");
        }
        return $tipoLimpo;
    }

    // --- Métodos de Lógica de Negócio ---

    /**
     * Retorna o preço da diária baseado no tipo do quarto selecionado
     */
    public function obterPrecoDiaria(): float {
        return self::TARIFAS[$this->tipoQuarto];
    }

    /**
     * Calcula o valor bruto das diárias (sem descontos)
     */
    public function calcularValorBruto(): float {
        return $this->noites * $this->obterPrecoDiaria();
    }

    /**
     * Calcula o valor do desconto se o hóspede ficar mais de 5 noites
     */
    public function calcularDesconto(): float {
        if ($this->noites > self::LIMITE_NOITES_DESCONTO) {
            return $this->calcularValorBruto() * self::PERCENTUAL_DESCONTO;
        }
        return 0.0;
    }

    /**
     * Calcula o valor líquido final a ser pago pelo hóspede
     */
    public function calcularValorFinal(): float {
        return $this->calcularValorBruto() - $this->calcularDesconto();
    }

    /**
     * Método sem retorno (void) que gera uma string de recepção personalizada
     */
    public function gerarMensagemBoasVindas(): string {
        return "Olá, {$this->getHospede()}! Seja muito bem-vindo ao nosso hotel. Sua reserva para a acomodação tipo '" . $this->getTipoQuarto() . "' foi processada com sucesso.";
    }

    // --- Getters e Formatadores ---

    public function getHospede(): string { return htmlspecialchars($this->hospede); }
    public function getNoites(): int { return $this->noites; }
    public function getTipoQuarto(): string { return ucfirst($this->tipoQuarto); }

    public function formatarMoeda(float $valor): string {
        return 'R$ ' . number_format($valor, 2, ',', '.');
    }
}