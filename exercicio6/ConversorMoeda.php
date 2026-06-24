<?php

class ConversorCambial {
    // Propriedades privadas
    private float $valorReais;
    private string $moedaDestino;
    private float $cotacao;

    // Moedas suportadas pelo sistema
    private const MOEDAS_PERMITIDAS = ['usd', 'eur'];

    /**
     * Construtor da classe
     */
    public function __construct(float $valorReais, string $moedaDestino, float $cotacao) {
        $this->valorReais = $this->validarValor($valorReais, "Valor em Reais");
        $this->moedaDestino = $this->validarMoeda($moedaDestino);
        $this->cotacao = $this->validarValor($cotacao, "Cotação");
    }

    // --- Métodos de Validação ---

    private function validarValor(float $valor, string $campo): float {
        if ($valor <= 0) {
            throw new Exception("O valor do campo '{$campo}' deve ser maior que zero.");
        }
        return $valor;
    }

    private function validarMoeda(string $moeda): string {
        $moedaLimpa = strtolower(trim($moeda));
        if (!in_array($moedaLimpa, self::MOEDAS_PERMITIDAS)) {
            throw new Exception("Moeda de destino não suportada pelo sistema.");
        }
        return $moedaLimpa;
    }

    // --- Métodos de Lógica de Negócio ---

    /**
     * Realiza a conversão com base na moeda selecionada e cotação informada
     */
    public function converter(): float {
        // Como o input de cotação já é direcionado à moeda destino, a operação matemática básica é a divisão
        return $this->valorReais / $this->cotacao;
    }

    /**
     * Formata o valor convertido utilizando as regras numéricas internacionais
     */
    public function formatarMoedaDestino(float $valor): string {
        switch ($this->moedaDestino) {
            case 'usd':
                // Padrão Americano: $ 1,234.56
                return '$ ' . number_format($valor, 2, '.', ',');
            case 'eur':
                // Padrão Europeu comum: € 1.234,56
                return '€ ' . number_format($valor, 2, ',', '.');
            default:
                return number_format($valor, 2, ',', '.');
        }
    }

    /**
     * Formata o valor em reais seguindo o padrão brasileiro
     */
    public function formatarReais(): string {
        return 'R$ ' . number_format($this->valorReais, 2, ',', '.');
    }

    // --- Getters ---
    public function getMoedaDestino(): string { return strtoupper($this->moedaDestino); }
    public function getCotacao(): float { return $this->cotacao; }
}