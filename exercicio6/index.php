<?php
require_once 'ConversorMoeda.php';

$resultado = null;
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $valorReais = isset($_POST['valor_reais']) ? (float)$_POST['valor_reais'] : 0.0;
        $moedaDestino = $_POST['moeda_destino'] ?? '';
        $cotacao = isset($_POST['cotacao']) ? (float)$_POST['cotacao'] : 0.0;

        // Instanciação e execução da lógica da classe
        $conversor = new ConversorCambial($valorReais, $moedaDestino, $cotacao);
        $valorConvertido = $conversor->converter();

        $resultado = [
            'origem'     => $conversor->formatarReais(),
            'destino'    => $conversor->formatarMoedaDestino($valorConvertido),
            'moeda'      => $conversor->getMoedaDestino(),
            'cotacao'    => number_format($conversor->getCotacao(), 4, ',', '.')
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
    <title>Conversor Cambial</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f0f4f8; margin: 40px; color: #333; }
        .container { max-width: 500px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #0c2340; border-bottom: 2px solid #1d70b8; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; font-size: 14px; }
        input[type="number"], select { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #bac9d8; border-radius: 4px; font-size: 15px; }
        input:focus, select:focus { outline: none; border-color: #1d70b8; box-shadow: 0 0 5px rgba(29,112,184,0.3); }
        button { background-color: #1d70b8; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; }
        button:hover { background-color: #004f93; }
        .error { color: #a94442; background-color: #f2dede; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #ebccd1; }
        .resultado-box { background-color: #e7f1fa; padding: 20px; border-radius: 6px; margin-top: 25px; border-left: 5px solid #1d70b8; }
        .resultado-box h3 { margin-top: 0; color: #004f93; }
        .linha { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 15px; border-bottom: 1px dashed #cedbe7; padding-bottom: 4px; }
        .destaque { font-size: 20px; font-weight: bold; color: #2e7d32; border-bottom: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Simulador de Câmbio Internacional</h2>

    <?php if ($erro): ?>
        <div class="error"><strong>Atenção:</strong> <?= $erro ?></div>
    <?php endif; ?>

    <form action="index.php" method="POST">
        <div class="form-group">
            <label for="valor_reais">Valor em Reais (BRL - R$):</label>
            <input type="number" id="valor_reais" name="valor_reais" step="0.01" min="0.01" value="<?= htmlspecialchars($_POST['valor_reais'] ?? '') ?>" placeholder="0,00" required>
        </div>

        <div class="form-group">
            <label for="moeda_destino">Moeda de Destino:</label>
            <select id="moeda_destino" name="moeda_destino" required>
                <option value="usd" <?= (($_POST['moeda_destino'] ?? '') === 'usd') ? 'selected' : '' ?>>Dólar Americano (USD)</option>
                <option value="eur" <?= (($_POST['moeda_destino'] ?? '') === 'eur') ? 'selected' : '' ?>>Euro (EUR)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="cotacao">Cotação Atual (Informada Manualmente):</label>
            <input type="number" id="cotacao" name="cotacao" step="0.0001" min="0.0001" value="<?= htmlspecialchars($_POST['cotacao'] ?? '') ?>" placeholder="0.0000" required>
        </div>

        <button type="submit">Calcular Conversão</button>
    </form>

    <?php if ($resultado): ?>
        <div class="resultado-box">
            <h3>Demonstrativo de Conversão</h3>
            <div class="linha"><span>Valor Original:</span> <span><?= $resultado['origem'] ?></span></div>
            <div class="linha"><span>Cotação Utilizada:</span> <span>1 <?= $resultado['moeda'] ?> = R$ <?= $resultado['cotacao'] ?></span></div>
            <div class="linha destaque"><span>Valor Convertido:</span> <span><?= $resultado['destino'] ?></span></div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>