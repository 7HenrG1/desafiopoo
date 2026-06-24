<?php

class CalculadoraGeometrica {
    // Propriedades privadas garantindo o encapsulamento
    private string $tipoFigura;
    private array $medidas = [];

    // Figuras suportadas pelo sistema
    private const FIGURAS_PERMITIDAS = ['quadrado', 'retangulo', 'circulo'];

    /**
     * Construtor da classe
     * @param string $tipoFigura Tipo da forma (quadrado, retangulo, circulo)
     * @param array $medidas Array contendo as medidas necessárias (lado, base, altura ou raio)
     */
    public function __construct(string $tipoFigura, array $medidas) {
        $this->tipoFigura = $this->validarTipoFigura($tipoFigura);
        $this->medidas = $this->validarMedidas($medidas);
    }

    // --- Métodos de Validação ---

    private function validarTipoFigura(string $tipo): string {
        $tipoLimpo = strtolower(trim($tipo));
        if (!in_array($tipoLimpo, self::FIGURAS_PERMITIDAS)) {
            throw new Exception("Tipo de figura geométrica não suportada.");
        }
        return $tipoLimpo;
    }

    private function validarMedidas(array $medidas): array {
        if (empty($medidas)) {
            throw new Exception("As medidas da figura não foram informadas.");
        }

        foreach ($medidas as $chave => $valor) {
            $valorFloat = filter_var($valor, FILTER_VALIDATE_FLOAT);
            if ($valorFloat === false || $valorFloat <= 0) {
                throw new Exception("A medida '{$chave}' deve ser um número válido e maior que zero.");
            }
            $medidas[$chave] = $valorFloat;
        }

        return $medidas;
    }

    // --- Métodos de Lógica de Negócio ---

    /**
     * Calcula a área com base no tipo da figura utilizando estrutura switch
     */
    public function calcularArea(): float {
        switch ($this->tipoFigura) {
            case 'quadrado':
                // Área = lado²
                if (!isset($this->medidas['lado'])) {
                    throw new Exception("Medida 'lado' está faltando para o quadrado.");
                }
                return pow($this->medidas['lado'], 2);

            case 'retangulo':
                // Área = base × altura
                if (!isset($this->medidas['base']) || !isset($this->medidas['altura'])) {
                    throw new Exception("Medidas de 'base' ou 'altura' estão faltando para o retângulo.");
                }
                return $this->medidas['base'] * $this->medidas['altura'];

            case 'circulo':
                // Área = π × raio²
                if (!isset($this->medidas['raio'])) {
                    throw new Exception("Medida 'raio' está faltando para o círculo.");
                }
                return M_PI * pow($this->medidas['raio'], 2);

            default:
                throw new Exception("Erro interno no cálculo da figura.");
        }
    }

    // --- Getters e Formatadores ---

    public function getTipoFigura(): string { 
        return ucfirst($this->tipoFigura); 
    }

    public function formatarArea(): string {
        return number_format($this->calcularArea(), 2, ',', '.');
    }
}