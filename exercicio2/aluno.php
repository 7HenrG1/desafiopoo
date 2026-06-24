<?php

class Boletim {
    // Propriedades privadas para garantir o encapsulamento
    private string $nome;
    private string $disciplina;
    private array $notas = [];

    /**
     * Construtor da classe
     * @param string $nome
     * @param string $disciplina
     * @param array $notas Array contendo as três notas
     */
    public function __construct(string $nome, string $disciplina, array $notas) {
        $this->nome = $this->validarTexto($nome, "Nome");
        $this->disciplina = $this->validarTexto($disciplina, "Disciplina");
        $this->setNotas($notas);
    }

    /**
     * Valida se os campos de texto não estão vazios
     */
    private function validarTexto(string $texto, string $campo): string {
        $textoLimpo = trim($texto);
        if (empty($textoLimpo)) {
            throw new Exception("O campo '{$campo}' não pode estar vazio.");
        }
        return $textoLimpo;
    }

    /**
     * Valida e define as notas do aluno
     */
    private function setNotas(array $notas): void {
        if (count($notas) !== 3) {
            throw new Exception("É necessário informar exatamente 3 notas.");
        }

        foreach ($notas as $nota) {
            // Conversão segura para float
            $notaFloat = filter_var($nota, FILTER_VALIDATE_FLOAT);
            
            if ($notaFloat === false || $notaFloat < 0 || $notaFloat > 10) {
                throw new Exception("As notas devem ser números válidos entre 0 e 10.");
            }
            $this->notas[] = $notaFloat;
        }
    }

    /**
     * Calcula a média aritmética simples das 3 notas
     */
    public function calcularMedia(): float {
        $soma = array_sum($this->notas);
        return round($soma / count($this->notas), 2);
    }

    /**
     * Define a situação do aluno com base na média
     * - Aprovado: Média >= 7.0
     * - Recuperação: Média entre 5.0 e 6.9
     * - Reprovado: Média < 5.0
     */
    public function obterSituacao(): string {
        $media = $this->calcularMedia();

        if ($media >= 7.0) {
            return "Aprovado";
        } elseif ($media >= 5.0) {
            return "Em Recuperação";
        } else {
            return "Reprovado";
        }
    }

    // Getters para exibição segura de dados no HTML
    public function getNome(): string { return htmlspecialchars($this->nome); }
    public function getDisciplina(): string { return htmlspecialchars($this->disciplina); }
    public function getNotas(): array { return $this->notas; }
}