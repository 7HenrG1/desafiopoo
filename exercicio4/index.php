<?php
require_once 'Classe.php';

$resultado = null;
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $modelo = $_POST['modelo'] ?? '';
        $combustivel = $_POST['combustivel'] ?? 'gasolina';
        $tanque = isset($_POST['tanque']) ? (float)$_POST['tanque'] : 0.0;
        $consumo = isset($_POST['consumo']) ? (float)$_POST['consumo'] : 0.0;
        $km_atual = isset($_POST['km_atual']) ? (float)$_POST['km_atual'] : 0.0;

        $veiculo = new Veiculo($modelo, $combustivel, $tanque, $consumo, $km_atual);

        $resultado = [
            'modelo'       => $veiculo->getModelo(),
            'combustivel'  => $veiculo->getCombustivel(),
            'preco_litro'  => number_format($veiculo->obterPrecoCombustivel(), 2, ',', '.'),
            'autonomia'    => number_format($veiculo->calcularAutonomia(), 1, ',', '.'),
            'custo_km'     => number_format($veiculo->calcularCustoPorKm(), 2, ',', '.'),
            'revisao'      => $veiculo->verificarRevisao()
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
    <title>Calculadora de Autonomia e Consumo</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #eef2f3; margin: 40px; color: #333; }
        .container { max-width: 600px; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h2 { border-bottom: 2px solid #007bff; padding-bottom: 10px; color: #007bff; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px; }
        input[type="text"], input[type="number"], select { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px; font-size: 15px; }
        button { background-color: #007bff; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; }
        button:hover { background-color: #0056b3; }
        .error { color: #842029; background-color: #f8d7da; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c2c7; }
        .relatorio { background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin-top: 30px; border-left: 5px solid #007bff; }
        .relatorio h3 { margin-top: 0; color: #212529; }
        .grid-info { display: grid; grid-template-columns: 1fr; gap: 10px; margin-top: 15px; }
        .info-item { background: #fff; padding: 12px; border-radius: 5px; border: 1px solid #e3e6e8; display: flex; justify-content: space-between; }
        .info-item span:first-child { font-weight: bold; color: #555; }
        .status-alerta { font-weight: bold; color: #000; background: #fff3cd; border: 1px solid #ffe69c; padding: 12px; border-radius: 5px; margin-top: 15px; text-align: center;}
    </style>
</head>
<body>

<div class="container">
    <h2>Simulador de Desempenho Veicular</h2>

    <?php if ($erro): ?>
        <div class="error"><?= $erro ?></div>
    <?php endif; ?>

    <form action="index.php" method="POST">
        <div class="form-group">
            <label for="modelo">Modelo do Veículo:</label>
            <input type="text" id="modelo" name="modelo" value="<?= htmlspecialchars($_POST['modelo'] ?? '') ?>" placeholder="Ex: Corolla 2.0" required>
        </div>

        <div class="form-group">
            <label for="combustivel">Combustível Atual:</label>
            <select id="combustivel" name="combustivel">
                <option value="gasolina" <?= (($_POST['combustivel'] ?? '') === 'gasolina') ? 'selected' : '' ?>>Gasolina</option>
                <option value="etanol" <?= (($_POST['combustivel'] ?? '') === 'etanol') ? 'selected' : '' ?>>Etanol</option>
            </select>
        </div>

        <div class="form-group">
            <label for="tanque">Capacidade Total do Tanque (Litros):</label>
            <input type="number" id="tanque" name="tanque" step="0.1" min="1" value="<?= htmlspecialchars($_POST['tanque'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="consumo">Consumo Médio (Km/L):</label>
            <input type="number" id="consumo" name="consumo" step="0.1" min="0.1" value="<?= htmlspecialchars($_POST['consumo'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="km_atual">Odômetro / Km Atual do Veículo:</label>
            <input type="number" id="km_atual" name="km_atual" step="1" min="0" value="<?= htmlspecialchars($_POST['km_atual'] ?? '') ?>" required>
        </div>

        <button type="submit">Analisar Desempenho</button>
    </form>

    <?php if ($resultado): ?>
        <div class="relatorio">
            <h3>Relatório Técnico: <?= $resultado['modelo'] ?></h3>
            <div class="grid-info">
                <div class="info-item"><span>Combustível Definido:</span> <span><?= $resultado['combustivel'] ?></span></div>
                <div class="info-item"><span>Preço de Referência /L:</span> <span>R$ <?= $resultado['preco_litro'] ?></span></div>
                <div class="info-item"><span>Autonomia Estimada (Tanque Cheio):</span> <span><?= $resultado['autonomia'] ?> Km</span></div>
                <div class="info-item"><span>Custo Estimado por Km Rodado:</span> <span>R$ <?= $resultado['custo_km'] ?></span></div>
            </div>
            <div class="status-alerta">
                <?= $resultado['revisao'] ?>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>