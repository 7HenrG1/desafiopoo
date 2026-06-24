<?php
require_once 'Classe.php';

$resultado = null;
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $valorCompra = isset($_POST['valor_compra']) ? (float)$_POST['valor_compra'] : 0.0;
        $parcelas = isset($_POST['parcelas']) ? (int)$_POST['parcelas'] : 0;
        $taxaJuros = isset($_POST['taxa_juros']) ? (float)$_POST['taxa_juros'] : 0.0;

        // Instanciação e execução dos métodos da classe
        $financiamento = new SimuladorFinanciamento($valorCompra, $parcelas, $taxaJuros);

        $resultado = [
            'original' => $financiamento->formatarMoeda($financiamento->getValorCompra()),
            'parcelas' => $financiamento->getParcelas() . 'x',
            'taxa'     => number_format($financiamento->getTaxaJurosPercentual(), 2, ',', '.') . '% a.m.',
            'valor_parc'=> $financiamento->formatarMoeda($financiamento->calcularValorParcela()),
            'juros'    => $financiamento->formatarMoeda($financiamento->calcularJurosPagos()),
            'total'    => $financiamento->formatarMoeda($financiamento->calcularTotalAPagar())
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
    <title>Simulador de Financiamento</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 40px; color: #333; }
        .container { max-width: 500px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #2b3e50; border-bottom: 2px solid #17a2b8; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        input[type="number"] { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ced4da; border-radius: 5px; font-size: 15px; }
        input:focus { outline: none; border-color: #17a2b8; box-shadow: 0 0 0 3px rgba(23,162,184,0.2); }
        button { background-color: #17a2b8; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; transition: background 0.2s; }
        button:hover { background-color: #138496; }
        .error { color: #721c24; background-color: #f8d7da; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c2c7; }
        .extrato-box { background-color: #f8f9fa; padding: 20px; border-radius: 6px; margin-top: 25px; border-top: 4px solid #17a2b8; }
        .extrato-box h3 { margin-top: 0; color: #2b3e50; border-bottom: 1px solid #dee2e6; padding-bottom: 8px; }
        .linha { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 15px; }
        .linha span:first-child { font-weight: 500; color: #6c757d; }
        .linha span:last-child { font-weight: 600; color: #212529; }
        .destaque-total { font-size: 18px; font-weight: bold; color: #bd2130; border-top: 2px dashed #ced4da; padding-top: 10px; margin-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Simulador de Juros Compostos</h2>

    <?php if ($erro): ?>
        <div class="error"><strong>Erro encontrado:</strong> <?= $erro ?></div>
    <?php endif; ?>

    <form action="index.php" method="POST">
        <div class="form-group">
            <label for="valor_compra">Valor da Compra à Vista (R$):</label>
            <input type="number" id="valor_compra" name="valor_compra" step="0.01" min="0.01" value="<?= htmlspecialchars($_POST['valor_compra'] ?? '') ?>" placeholder="0,00" required>
        </div>

        <div class="form-group">
            <label for="parcelas">Número de Parcelas (Meses):</label>
            <input type="number" id="parcelas" name="parcelas" min="1" step="1" value="<?= htmlspecialchars($_POST['parcelas'] ?? '') ?>" placeholder="Ex: 12" required>
        </div>

        <div class="form-group">
            <label for="taxa_juros">Taxa de Juros Mensal (% a.m.):</label>
            <input type="number" id="taxa_juros" name="taxa_juros" step="0.01" min="0" value="<?= htmlspecialchars($_POST['taxa_juros'] ?? '') ?>" placeholder="Ex: 2,5" required>
        </div>

        <button type="submit">Calcular Parcelamento</button>
    </form>

    <?php if ($resultado): ?>
        <div class="extrato-box">
            <h3>📊 Resumo do Financiamento</h3>
            <div class="linha"><span>Valor à Vista original:</span> <span><?= $resultado['original'] ?></span></div>
            <div class="linha"><span>Quantidade de Parcelas:</span> <span><?= $resultado['parcelas'] ?></span></div>
            <div class="linha"><span>Taxa de Juros Aplicada:</span> <span><?= $resultado['taxa'] ?></span></div>
            <div class="linha" style="color: #004085;"><span>Valor da Parcela Mensal:</span> <span><?= $resultado['valor_parc'] ?></span></div>
            <div class="linha" style="color: #856404;"><span>Total Pago em Juros:</span> <span>+ <?= $resultado['juros'] ?></span></div>
            
            <div class="linha destaque-total">
                <span>Total a Pagar (Montante):</span>
                <span><?= $resultado['total'] ?></span>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>