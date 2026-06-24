<?php

class PlanejadorViagem {
    // Propriedades privadas
    private string $origem;
    private string $destino;
    private float $distanciaKm;
    private float $tempoHoras;
    private float $consumoKml;
    private float $precoCombustivel;

    /**
     * Construtor da classe
     */
    public function __construct(
        string $origem, 
        string $destino, 
        float $distanciaKm, 
        float $tempoHoras, 
        float $consumoKml, 
        float $precoCombustivel
    ) {
        $this->origem = $this->validarTexto($origem, "Origem");
        $this->destino = $this->validarTexto($destino, "Destino");
        $this->distanciaKm = $this->validarValorPositivo($distanciaKm, "Distância");
        $this->tempoHoras = $this->validarValorPositivo($tempoHoras, "Tempo Estimado");
        $this->consumoKml = $this->validarValorPositivo($consumoKml, "Consumo do Veículo");
        $this->precoCombustivel = $this->validarValorPositivo($precoCombustivel, "Preço do Combustível");
    }

    // --- Métodos de Validação ---

    private function validarTexto(string $texto, string $campo): string {
        $limpo = trim($texto);
        if (empty($limpo)) {
            throw new Exception("O campo '{$campo}' não pode estar vazio.");
        }
        return $limpo;
    }

    private function validarValorPositivo(float $valor, string $campo): float {
        if ($valor <= 0) {
            throw new Exception("O valor de '{$campo}' deve ser maior que zero.");
        }
        return $valor;
    }

    // --- Métodos de Lógica de Negócio ---

    /**
     * Calcula a velocidade média necessária para o percurso
     */
    public function calcularVelocidadeMedia(): float {
        return $this->distanciaKm / $this->tempoHoras;
    }

    /**
     * Calcula a quantidade estimada de litros de combustível consumidos
     */
    public function calcularConsumoEstimado(): float {
        return $this->distanciaKm / $this->consumoKml;
    }

    /**
     * Calcula o custo total financeiro com combustível para a viagem
     * Reutiliza a lógica do método calcularConsumoEstimado()
     */
    public function calcularCustoTotal(): float {
        return $this->calcularConsumoEstimado() * $this->precoCombustivel;
    }

    // --- Getters ---
    public function getOrigem(): string { return htmlspecialchars($this->origem); }
    public function getDestino(): string { return htmlspecialchars($this->destino); }
    public function getDistanciaKm(): float { return $this->distanciaKm; }
    public function getTempoHoras(): float { return $this->tempoHoras; }
}