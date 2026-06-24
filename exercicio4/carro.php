<?php

class Veiculo {
    // Propriedades privadas
    private string $modelo;
    private string $combustivel;
    private float $tanqueLitros;
    private float $consumoKml;
    private float $kmAtual;

    // Constantes de mercado (Preço médio por litro - simulação)
    private const PRECO_GASOLINA = 5.80;
    private const PRECO_ETANOL = 3.90;
    
    // Intervalo padrão de revisão mecânica (km)
    private const INTERVALO_REVISAO = 10000;

    /**
     * Construtor da classe
     */
    public function __construct(string $modelo, string $combustivel, float $tanqueLitros, float $consumoKml, float $kmAtual) {
        $this->modelo = $this->validarTexto($modelo, "Modelo");
        $this->combustivel = $this->validarCombustivel($combustivel);
        $this->tanqueLitros = $this->validarNumeroPositivo($tanqueLitros, "Capacidade do Tanque");
        $this->consumoKml = $this->validarNumeroPositivo($consumoKml, "Consumo");
        $this->kmAtual = $this->validarKm($kmAtual);
    }

    // --- Métodos Auxiliares de Validação ---

    private function validarTexto(string $texto, string $campo): string {
        $limpo = trim($texto);
        if (empty($limpo)) {
            throw new Exception("O campo '{$campo}' deve ser preenchido.");
        }
        return $limpo;
    }

    private function validarCombustivel(string $combustivel): string {
        $tipo = strtolower(trim($combustivel));
        if ($tipo !== 'gasolina' && $tipo !== 'etanol') {
            throw new Exception("Tipo de combustível inválido. Selecione Gasolina ou Etanol.");
        }
        return $tipo;
    }

    private function validarNumeroPositivo(float $valor, string $campo): float {
        if ($valor <= 0) {
            throw new Exception("O valor de '{$campo}' deve ser maior que zero.");
        }
        return $valor;
    }

    private function validarKm(float $km): float {
        if ($km < 0) {
            throw new Exception("A quilometragem atual não pode ser negativa.");
        }
        return $km;
    }

    // --- Métodos de Reutilização de Lógica e Cálculos ---

    /**
     * Retorna o preço do litro baseado no combustível escolhido
     */
    public function obterPrecoCombustivel(): float {
        return $this->combustivel === 'gasolina' ? self::PRECO_GASOLINA : self::PRECO_ETANOL;
    }

    /**
     * Calcula a Autonomia máxima com o tanque cheio (Litros x Consumo)
     */
    public function calcularAutonomia(): float {
        return $this->tanqueLitros * $this->consumoKml;
    }

    /**
     * Calcula o custo financeiro por cada quilômetro rodado
     * Reutiliza a lógica do método obterPrecoCombustivel()
     */
    public function calcularCustoPorKm(): float {
        if ($this->consumoKml == 0) return 0;
        return $this->obterPrecoCombustivel() / $this->consumoKml;
    }

    /**
     * Verifica se o carro passou ou está no período de revisão (Múltiplos de 10.000 km)
     * Tolera uma janela de aproximação de 500km antes do prazo
     */
    public function verificarRevisao(): string {
        $resto = fmod($this->kmAtual, self::INTERVALO_REVISAO);
        
        // Se faltar 500km ou menos para a próxima revisão, ou passou até 200km do prazo
        if ($resto >= (self::INTERVALO_REVISAO - 500) || $resto <= 200 && $this->kmAtual > 0) {
            return "⚠️ Urgente! Hora de realizar a revisão preventiva.";
        }
        
        return "✅ Sistemas OK. Fora do período de revisão.";
    }

    // --- Getters ---
    public function getModelo(): string { return htmlspecialchars($this->modelo); }
    public function getCombustivel(): string { return ucfirst($this->combustivel); }
    public function getTanqueLitros(): float { return $this->tanqueLitros; }
    public function getConsumoKml(): float { return $this->consumoKml; }
    public function getKmAtual(): float { return $this->kmAtual; }
}