<?php

class SimuladorFinanciamento {
    // Propriedades privadas garantindo o encapsulamento
    private float $valorCompra;
    private int $parcelas;
    private float $taxaJurosMensal;

    /**
     * Construtor da classe
     * @param float $valorCompra Valor total da compra à vista
     * @param int $parcelas Número de meses/parcelas
     * @param float $taxaJurosMensal Taxa percentual mensal (Ex: 2.5 para 2.5%)
     */
    public function __construct(float $valorCompra, int $parcelas, float $taxaJurosMensal) {
        $this->valorCompra = $this->validarValorPositivo($valorCompra, "Valor da Compra");
        $this->parcelas = $this->validarParcelas($parcelas);
        $this->taxaJurosMensal = $this->validarTaxaJuros($taxaJurosMensal);
    }

    // --- Métodos de Validação ---

    private function validarValorPositivo(float $valor, string $campo): float {
        if ($valor <= 0) {
            throw new Exception("O campo '{$campo}' deve ser maior que zero.");
        }
        return $valor;
    }

    private function validarParcelas(int $parcelas): int {
        if ($parcelas <= 0) {
            throw new Exception("O número de parcelas deve ser de pelo menos 1 mês.");
        }
        return $parcelas;
    }

    private function validarTaxaJuros(float $taxa): float {
        if ($taxa < 0) {
            throw new Exception("A taxa de juros não pode ser negativa.");
        }
        // Converte a taxa percentual (ex: 2.5) para valor decimal (0.025)
        return $taxa / 100;
    }

    // --- Métodos de Lógica Matemática ---

    /**
     * Calcula o valor de cada parcela individual utilizando Juros Compostos
     * Fórmula sugerida: parcela = valor * (1 + juro) ^ n
     * Nota: Essa fórmula calcula o montante final e divide pelo número de parcelas,
     * mantendo a fidelidade ao enunciado proposto.
     */
    public function calcularValorParcela(): float {
        if ($this->taxaJurosMensal == 0) {
            return $this->valorCompra / $this->parcelas;
        }
        
        $montanteTotal = $this->valorCompra * pow((1 + $this->taxaJurosMensal), $this->parcelas);
        return $montanteTotal / $this->parcelas;
    }

    /**
     * Calcula o total acumulado que será pago ao final do contrato
     */
    public function calcularTotalAPagar(): float {
        return $this->calcularValorParcela() * $this->parcelas;
    }

    /**
     * Calcula a diferença entre o total pago e o valor original (total de juros)
     */
    public function calcularJurosPagos(): float {
        return $this->calcularTotalAPagar() - $this->valorCompra;
    }

    // --- Formatadores e Getters ---

    public function formatarMoeda(float $valor): string {
        return 'R$ ' . number_format($valor, 2, ',', '.');
    }

    public function getValorCompra(): float { return $this->valorCompra; }
    public function getParcelas(): int { return $this->parcelas; }
    public function getTaxaJurosPercentual(): float { return $this->taxaJurosMensal * 100; }
}