<?php

class Produto {
    // Propriedades privadas garantindo o encapsulamento
    private string $nome;
    private int $quantidadeEstoque;
    private float $valorUnitario;

    /**
     * Construtor da classe
     */
    public function __construct(string $nome, int $quantidadeEstoque, float $valorUnitario) {
        $this->nome = $this->validarNome($nome);
        $this->quantidadeEstoque = $this->validarQuantidadeInicial($quantidadeEstoque);
        $this->valorUnitario = $this->validarValorUnitario($valorUnitario);
    }

    // --- Métodos de Validação ---

    private function validarNome(string $nome): string {
        $texto = trim($nome);
        if (empty($texto)) {
            throw new Exception("O nome do produto não pode ficar vazio.");
        }
        return $texto;
    }

    private function validarQuantidadeInicial(int $qtd): int {
        if ($qtd < 0) {
            throw new Exception("A quantidade inicial em estoque não pode ser negativa.");
        }
        return $qtd;
    }

    private function validarValorUnitario(float $valor): float {
        if ($valor <= 0) {
            throw new Exception("O valor unitário deve ser maior que zero.");
        }
        return $valor;
    }

    // --- Métodos de Manipulação de Estado Interno ---

    /**
     * Realiza a entrada de mercadorias incrementando o estoque
     */
    public function darEntrada(int $quantidade): void {
        if ($quantidade <= 0) {
            throw new Exception("A quantidade de entrada deve ser maior que zero.");
        }
        $this->quantidadeEstoque += $quantidade;
    }

    /**
     * Realiza a saída de mercadorias decrementando o estoque se houver saldo suficiente
     */
    public function darSaida(int $quantidade): void {
        if ($quantidade <= 0) {
            throw new Exception("A quantidade de saída deve ser maior que zero.");
        }
        if ($quantidade > $this->quantidadeEstoque) {
            throw new Exception("Saldo insuficiente em estoque. Saldo disponível: {$this->quantidadeEstoque} unidades.");
        }
        $this->quantidadeEstoque -= $quantidade;
    }

    /**
     * Consulta o valor total investido no estoque desse produto
     */
    public function calcularValorTotalEstoque(): float {
        return $this->quantidadeEstoque * $this->valorUnitario;
    }

    // --- Getters e Formatadores ---

    public function getNome(): string { return htmlspecialchars($this->nome); }
    public function getQuantidadeEstoque(): int { return $this->quantidadeEstoque; }
    public function getValorUnitario(): float { return $this->valorUnitario; }

    public function formatarMoeda(float $valor): string {
        return 'R$ ' . number_format($valor, 2, ',', '.');
    }
}