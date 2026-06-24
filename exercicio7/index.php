<?php
require_once 'Classe.php';

$resultado = null;
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $origem = $_POST['origem'] ?? '';
        $destino = $_POST['destino'] ?? '';
        $distancia = isset($_POST['distancia']) ? (float)$_POST['distancia'] : 0.0;
        $tempo = isset($_POST['tempo']) ? (float)$_POST['tempo'] : 0.0;
        $consumo = isset($_POST['consumo']) ? (float)$_POST['consumo'] : 0.0;
        $preco = isset($_POST['preco']) ? (float)$_POST['preco'] : 0.0;

        // Instanciação e execução dos cálculos da classe
        $viagem = new PlanejadorViagem($origem, $destino, $distancia, $tempo, $consumo, $preco);

        $resultado = [
            'rota'             => $viagem->getOrigem() . ' ➡️ ' . $viagem->getDestino(),
            'distancia'        => number_format($viagem->getDistanciaKm(), 1, ',', '.') . ' km',
            'tempo'            => number_format($viagem->getTempoHoras(), 1, ',', '.') . ' h',
            'velocidade_media' => number_format($viagem->calcularVelocidadeMedia(), 1, ',', '.') . ' km/h',
            'consumo_litros'   => number_format($viagem->calcularConsumoEstimado(), 2, ',', '.') . ' L',
            'custo_total'      => 'R$ ' . number_format($viagem->calcularCustoTotal(), 2, ',', '.')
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
    <title>Calculadora de Roteiro de Viagem</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f3f4f6; margin: 40px; color: #1f2937; }
        .container { max-width: 600px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #1e3a8a; border-bottom: 2px solid #3b82f6; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        .row-inputs { display: flex; gap: 15px; }
        .row-inputs .form-group { flex: 1; }
        label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #d1d5db; border-radius: 6px; font-size: 15px; }
        input:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.2); }
        button { background-color: #2563eb; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; transition: background 0.2s; }
        button:hover { background-color: #1d4ed8; }
        .error { color: #991b1b; background-color: #fee2e2; padding: 12px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #fca5a5; }
        .resumo-box { background-color: #f8fafc; padding: 20px; border-radius: 6px; margin-top: 25px; border: 1px solid #e2e8f0; }
        .resumo-box h3 { margin-top: 0; color: #1e3a8a; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px; }
        .linha { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 15px; }
        .linha span:first-child { font-weight: 500; color: #4b5563; }
        .linha span:last-child { font-weight: 600; color: #0f172a; }
        .destaque-custo { background-color: #f0fdf4; border: 1px solid #bbf7d0; padding: 12px; border-radius: 6px; display: flex; justify-content: space-between; font-size: 18px; font-weight: bold; color: #166534; margin-top: 15px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Simulador e Planejador de Viagens</h2>

    <?php if ($erro): ?>
        <div class="error"><strong>Erro de Entrada:</strong> <?= $erro ?></div>
    <?php endif; ?>

    <form action="index.php" method="POST">
        <div class="row-inputs">
            <div class="form-group">
                <label for="origem">Cidade de Origem:</label>
                <input type="text" id="origem" name="origem" value="<?= htmlspecialchars($_POST['origem'] ?? '') ?>" placeholder="Ex: São Paulo" required>
            </div>
            <div class="form-group">
                <label for="destino">Cidade de Destino:</label>
                <input type="text" id="destino" name="destino" value="<?= htmlspecialchars($_POST['destino'] ?? '') ?>" placeholder="Ex: Rio de Janeiro" required>
            </div>
        </div>

        <div class="row-inputs">
            <div class="form-group">
                <label for="distancia">Distância (KM):</label>
                <input type="number" id="distancia" name="distancia" step="0.1" min="0.1" value="<?= htmlspecialchars($_POST['distancia'] ?? '') ?>" placeholder="0.0" required>
            </div>
            <div class="form-group">
                <label for="tempo">Tempo Estimado (Horas):</label>
                <input type="number" id="tempo" name="tempo" step="0.1" min="0.1" value="<?= htmlspecialchars($_POST['tempo'] ?? '') ?>" placeholder="0.0" required>
            </div>
        </div>

        <div class="row-inputs">
            <div class="form-group">
                <label for="consumo">Consumo do Carro (KM/L):</label>
                <input type="number" id="consumo" name="consumo" step="0.1" min="0.1" value="<?= htmlspecialchars($_POST['consumo'] ?? '') ?>" placeholder="Ex: 12.5" required>
            </div>
            <div class="form-group">
                <label for="preco">Preço do Combustível (R$/L):</label>
                <input type="number" id="preco" name="preco" step="0.01" min="0.01" value="<?= htmlspecialchars($_POST['preco'] ?? '') ?>" placeholder="Ex: 5.79" required>
            </div>
        </div>

        <button type="submit">Calcular Resumo da Viagem</button>
    </form>

    <?php if ($resultado): ?>
        <div class="resumo-box">
            <h3>📈 Relatório do Trajeto</h3>
            <div class="linha"><span>Roteiro definido:</span> <span><?= $resultado['rota'] ?></span></div>
            <div class="linha"><span>Distância total:</span> <span><?= $resultado['distancia'] ?></span></div>
            <div class="linha"><span>Tempo de trânsito:</span> <span><?= $resultado['tempo'] ?></span></div>
            <div class="linha"><span>Velocidade média calculada:</span> <span><?= $resultado['velocidade_media'] ?></span></div>
            <div class="linha"><span>Combustível estimado:</span> <span><?= $resultado['consumo_litros'] ?></span></div>
            
            <div class="destaque-custo