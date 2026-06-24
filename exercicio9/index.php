<?php
require_once 'Classe.php';

$resultado = null;
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nome = $_POST['nome'] ?? '';
        $peso = isset($_POST['peso']) ? (float)$_POST['peso'] : 0.0;
        $altura = isset($_POST['altura']) ? (float)$_POST['altura'] : 0.0;

        // Instanciação e execução dos métodos da classe
        $calculadora = new CalculadoraIMC($nome, $peso, $altura);

        $resultado = [
            'nome'          => $calculadora->getNome(),
            'peso'          => number_format($calculadora->getPeso(), 1, ',', '.') . ' kg',
            'altura'        => number_format($calculadora->getAltura(), 2, ',', '.') . ' m',
            'imc'           => number_format($calculadora->calcularIMC(), 1, ',', '.'),
            'classificacao' => $calculadora->obterClassificacao()
        ];
    } catch (Exception $e) {
        $erro = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de IMC</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; margin: 40px; color: #2d3748; }
        .container { max-width: 500px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #2b6cb0; border-bottom: 2px solid #4299e1; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #cbd5e0; border-radius: 5px; font-size: 15px; }
        input:focus { outline: none; border-color: #4299e1; box-shadow: 0 0 0 3px rgba(66,153,225,0.2); }
        button { background-color: #3182ce; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; transition: background 0.2s; }
        button:hover { background-color: #2b6cb0; }
        .error { color: #9b2c2c; background-color: #fff5f5; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #fed7d7; }
        .resultado-box { background-color: #f7fafc; padding: 20px; border-radius: 6px; margin-top: 25px; border-top: 4px solid #3182ce; }
        .resultado-box h3 { margin-top: 0; color: #2b6cb0; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px; }
        .linha { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 15px; }
        .linha span:first-child { font-weight: 500; color: #718096; }
        .linha span:last-child { font-weight: 600; color: #1a202c; }
        
        /* Badges de Classificação */
        .badge { padding: 4px 10px; border-radius: 4px; font-weight: bold; color: white; display: inline-block; }
        .badge-azul { background-color: #3182ce; }
        .badge-verde { background-color: #38a169; }
        .badge-laranja { background-color: #dd6b20; }
        .badge-vermelho { background-color: #e53e3e; }
    </style>
</head>
<body>

<div class="container">
    <h2>Cálculo de IMC Corporal</h2>

    <?php if ($erro): ?>
        <div class="error"><strong>Atenção:</strong> <?= $erro ?></div>
    <?php endif; ?>

    <form action="index.php" method="POST">
        <div class="form-group">
            <label for="nome">Nome Completo:</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" placeholder="Ex: Maria Silva" required>
        </div>

        <div class="form-group">
            <label for="peso">Peso Atual (KG):</label>
            <input type="number" id="peso" name="peso" step="0.1" min="0.1" value="<?= htmlspecialchars($_POST['peso'] ?? '') ?>" placeholder="Ex: 70.5" required>
        </div>

        <div class="form-group">
            <label for="altura">Altura Atual (Metros):</label>
            <input type="number" id="altura" name="altura" step="0.01" min="0.1" value="<?= htmlspecialchars($_POST['altura'] ?? '') ?>" placeholder="Ex: 1.75" required>
        </div>

        <button type="submit">Calcular Diagnóstico</button>
    </form>

    <?php if ($resultado): ?>
        <?php 
            // Define a cor do badge dinamicamente no HTML
            $classeBadge = 'badge-verde';
            if ($resultado['classificacao'] === 'Abaixo do peso') $classeBadge = 'badge-azul';
            if ($resultado['classificacao'] === 'Sobrepeso') $classeBadge = 'badge-laranja';
            if ($resultado['classificacao'] === 'Obesidade') $classeBadge = 'badge-vermelho';
        ?>
        <div class="resultado-box">
            <h3>📋 Avaliação Nutricional</h3>
            <div class="linha"><span>Paciente:</span> <span><?= $resultado['nome'] ?></span></div>
            <div class="linha"><span>Peso informado:</span> <span><?= $resultado['peso'] ?></span></div>
            <div class="linha"><span>Altura informada:</span> <span><?= $resultado['altura'] ?></span></div>
            <div class="linha"><span>Índice IMC calculado:</span> <span><?= $resultado['imc'] ?></span></div>
            <div class="linha" style="border-top: 1px dashed #e2e8f0; padding-top: 10px; margin-top: 10px;">
                <span>Classificação Oficial:</span> 
                <span class="badge <?= $classeBadge ?>"><?= $resultado['classificacao'] ?></span>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>