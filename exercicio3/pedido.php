<?php

class Faturamento {
    // Propriedades privadas garantindo o encapsulamento
    private string $produto;
    private int $quantidade;
    private float $precoUnitario;
    private string $tipoCliente;

    // Constantes para regras de negócio (evita "números mágicos" no código)
    private const TAXA_IMPOSTO = 0.08; // 8%
    private const DESCONTO_PREMIUM = 0.10; // 10%

    /**
     * Construtor da classe
     */
    public function __construct(string $produto, int $quantidade, float $precoUnitario, string $tipoCliente) {
        $this->produto = $this->validarProduto($produto);
        $this->quantidade = $this->validarQuantidade($quantidade);
        $this->precoUnitario = $this->validarPreco($precoUnitario);
        $this->tipoCliente = $this->validarTipoCliente($tipoCliente);
    }

    // --- Métodos de Validação ---

    private function validarProduto(string $produto): string {
        $texto = trim($produto);
        if (empty($texto)) {
            throw new Exception("O nome do produto não pode estar vazio.");
        }
        return $texto;
    }

    private function validarQuantidade(int $quantidade): int {
        if ($quantidade <= 0) {
            throw new Exception("A quantidade deve ser um número inteiro maior que zero.");
        }
        return $quantidade;
    }

    private function validarPreco(float $preco): float {
        if ($preco <= 0) {
            throw new Exception("O preço unitário deve ser maior que zero.");
        }
        return $preco;
    }

    private function validarTipoCliente(string $tipo): string {
        $tipo = strtolower(trim($tipo));
        if ($tipo !== 'normal' && $tipo !== 'premium') {
            throw new Exception("Tipo de cliente inválido. Escolha 'normal' ou 'premium'.");
        }
        return $tipo;
    }

    // --- Métodos de Cálculo ---

    /**
     * Calcula o valor bruto (Quantidade x Preço Unitário)
     */
    public function calcularTotalBruto(): float {
        return $this->quantidade * $this->precoUnitario;
    }

    /**
     * Calcula o desconto. Clientes Premium recebem 10% sobre o valor bruto.
     */
    public function calcularDesconto(): float {
        if ($this->tipoCliente === 'premium') {
            return $this->calcularTotalBruto() * self::DESCONTO_PREMIUM;
        }
        return 0.0;
    }

    /**
     * Calcula o imposto de 8% aplicado sobre o valor após o desconto
     */
    public function calcularImposto(): float {
        $valorComDesconto = $this->calcularTotalBruto() - $this->calcularDesconto();
        return $valorComDesconto * self::TAXA_IMPOSTO;
    }

    /**
     * Calcula o total líquido final (Bruto - Desconto + Imposto)
     */
    public function calcularTotalFinal(): float {
        $valorComDesconto = $this->calcularTotalBruto() - $this->calcularDesconto();
        return $valorComDesconto + $this->calcularImposto();
    }

    // --- Métodos de Formatação e Getters ---

    public function getProduto(): string { return htmlspecialchars($this->produto); }
    public function getQuantidade(): int { return $this->quantidade; }
    public function getTipoCliente(): string { return ucfirst($this->tipoCliente); }

    public function formatarMoeda(float $valor): string {
        return 'R$ ' . number_format($valor, 2, ',', '.');
    }
}