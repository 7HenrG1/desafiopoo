<?php
require_once 'Classe.php';

$resultado = null;
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $produto = $_POST['produto'] ?? '';
        $quantidade = isset($_POST['quantidade']) ? (int)$_POST['quantidade'] : 0;
        $precoUnitario = isset($_POST['preco']) ? (float)$_POST['preco'] : 0.0;
        $tipoCliente = $_POST['tipo_cliente'] ?? 'normal';

        // Instancia a classe aplicando o encapsulamento
        $faturamento = new Faturamento($produto, $quantidade, $precoUnitario, $tipoCliente);

        $resultado = [
            'produto'    => $faturamento->getProduto(),
            'quantidade' => $faturamento->getQuantidade(),
            'tipo'       => $faturamento->getTipoCliente(),
            'bruto'      => $faturamento->formatarMoeda($faturamento->calcularTotalBruto()),
            'desconto'   => $faturamento->formatarMoeda($faturamento->calcularDesconto()),
            'imposto'    => $faturamento->formatarMoeda($faturamento->calcularImposto()),
            'final'      => $faturamento->formatarMoeda($faturamento->calcularTotalFinal())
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
    <title>Cálculo de Faturamento</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; margin: 40px; color: #333; }
        .container { max-width: 550px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input[type="text"], input[type="number"], select { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        button { background-color: #0056b3; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; }
        button:hover { background-color: #004085; }
        .error { color: #721c24; background-color: #f8d7da; padding: 12px; border-radius: 4px; margin-bottom: 15px; border-left: 5px solid #dc3545; }
        .recibo { background-color: #e9ecef; padding: 20px; border-radius: 6px; margin-top: 25px; border-top: 4px solid #28a745; }
        .recibo h3 { margin-top: 0; color: #1e7e34; border-bottom: 1px solid #ccc; padding-bottom: 8px; }
        .row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 15px; }
        .total-final { font-size: 18px; font-weight: bold; color: #212529; border-top: 2px dashed #bbb; padding-top: 10px; margin-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Cálculo de Venda e Faturamento</h2>

    <?php if ($erro): ?>
        <div class="error"><?= $erro ?></div>
    <?php endif; ?>

    <form action="index.php" method="POST">
        <div class="form-group">
            <label for="produto">Nome do Produto:</label>
            <input type="text" id="produto" name="produto" value="<?= htmlspecialchars($_POST['produto'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="quantidade">Quantidade:</label>
            <input type="number" id="quantidade" name="quantidade" min="1" value="<?= htmlspecialchars($_POST['quantidade'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="preco">Preço Unitário (R$):</label>
            <input type="number" id="preco" name="preco" step="0.01" min="0.01" value="<?= htmlspecialchars($_POST['preco'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="tipo_cliente">Tipo de Cliente:</label>
            <select id="tipo_cliente" name="tipo_cliente">
                <option value="normal" <?= (($_POST['tipo_cliente'] ?? '') === 'normal') ? 'selected' : '' ?>>Normal (Sem desconto)</option>
                <option value="premium" <?= (($_POST['tipo_cliente'] ?? '') === 'premium') ? 'selected' : '' ?>>Premium (10% de Desconto)</option>
            </select>
        </div>

        <button type="submit">Calcular Faturamento</button>
    </form>

    <?php if ($resultado): ?>
        <div class="recibo">
            <h3>Demonstrativo de Faturamento</h3>
            <div class="row"><span><strong>Produto:</strong></span> <span><?= $resultado['produto'] ?> (x<?= $resultado['quantidade'] ?>)</span></div>
            <div class="row"><span><strong>Perfil de Cliente:</strong></span> <span><?= $resultado['tipo'] ?></span></div>
            <div class="row"><span>Total Bruto:</span> <span><?= $resultado['bruto'] ?></span></div>
            <div class="row" style="color: #c82333;"><span>Desconto Aplicado:</span> <span>- <?= $resultado['desconto'] ?></span></div>
            <div class="row" style="color: #6c757d;"><span>Imposto (8%):</span> <span>+ <?= $resultado['imposto'] ?></span></div>
            <div class="row total-final"><span>Total Final:</span> <span><?= $resultado['final'] ?></span></div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>