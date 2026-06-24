<?php

class CalculadoraIMC {
    // Propriedades privadas garantindo o encapsulamento
    private string $nome;
    private float $peso;
    private float $altura;

    /**
     * Construtor da classe
     * @param string $nome Nome da pessoa
     * @param float $peso Peso em quilogramas (ex: 75.5)
     * @param float $altura Altura em metros (ex: 1.75)
     */
    public function __construct(string $nome, float $peso, float $altura) {
        $this->nome = $this->validarNome($nome);
        $this->peso = $this->validarMedida($peso, "Peso");
        $this->altura = $this->validarMedida($altura, "Altura");
    }

    // --- Métodos de Validação ---

    private function validarNome(string $nome): string {
        $texto = trim($nome);
        if (empty($texto)) {
            throw new Exception("O nome não pode estar vazio.");
        }
        return $texto;
    }

    private function validarMedida(float $valor, string $campo): float {
        if ($valor <= 0) {
            throw new Exception("O valor de '{$campo}' deve ser maior que zero.");
        }
        return $valor;
    }

    // --- Métodos de Lógica de Negócio ---

    /**
     * Calcula o Índice de Massa Corporal
     * Fórmula: IMC = peso / altura²
     */
    public function calcularIMC(): float {
        return $this->peso / pow($this->altura, 2);
    }

    /**
     * Classifica o resultado do IMC com base na tabela da OMS
     */
    public function obterClassificacao(): string {
        $imc = $this->calcularIMC();

        if ($imc < 18.5) {
            return "Abaixo do peso";
        } elseif ($imc < 25.0) {
            return "Peso normal";
        } elseif ($imc < 30.0) {
            return "Sobrepeso";
        } else {
            return "Obesidade";
        }
    }

    // --- Getters e Auxiliares ---

    public function getNome(): string { return htmlspecialchars($this->nome); }
    public function getPeso(): float { return $this->peso; }
    public function getAltura(): float { return $this->altura; }
}