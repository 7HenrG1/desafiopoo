<?php
require_once 'Classe.php';

$resultado = null;
$erro = null;

// Captura os valores mantidos via POST para simular o estado do produto
$nome_atual = $_POST['nome'] ?? '';
$qtd_atual = isset($_POST['qtd_estoque']) ? (int)$_POST['qtd_estoque'] : '';
$preco_atual = isset($_POST['preco_unitario']) ? (float)$_POST['preco_unitario'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // 1. Instancia o produto com o estado base informado
        $produto = new Produto($nome_atual, (int)$qtd_atual, (float)$preco_atual);

        // 2. Verifica qual operação de movimentação foi solicitada
        $acao = $_POST['acao'] ?? '';
        $qtd_movimentacao = isset($_POST['qtd_movimentacao']) ? (int)$_POST['qtd_movimentacao'] : 0;

        if ($acao === 'entrada') {
            $produto->darEntrada($qtd_movimentacao);
            // Atualiza a variável para refletir a mudança no formulário
            $qtd_atual = $produto->getQuantidadeEstoque(); 
        } elseif ($acao === 'saida') {
            $produto->darSaida($qtd_movimentacao);
            // Atualiza a variável para refletir a mudança no formulário
            $qtd_atual = $produto->getQuantidadeEstoque();
        }

        // 3. Monta o demonstrativo atualizado
        $resultado = [
            'nome'       => $produto->getNome(),
            'quantidade' => $produto->getQuantidadeEstoque(),
            'unitario'   => $produto->formatarMoeda($produto->getValorUnitario()),
            'total'      => $produto->formatarMoeda($produto->calcularValorTotalEstoque())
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
    <title>Controle de Estoque</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f8f9fa; margin: 40px; color: #212529; }
        .container { max-width: 600px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        h2, h3 { color: #343a40; margin-top: 0; border-bottom: 2px solid #6c757d; padding-bottom: 8px; }
        .form-group { margin-bottom: 15px; }
        .row-inputs { display: flex; gap: 15px; }
        .row-inputs .form-group { flex: 1; }
        label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 14px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ced4da; border-radius: 4px; }
        .movimentacao-box { background: #f1f3f5; padding: 15px; border-radius: 6px; margin: 20px 0; border: 1px solid #dee2e6; }
        .btn-container { display: flex; gap: 10px; }
        button { flex: 1; padding: 12px; border: none; border-radius: 4px; font-size: 14px; font-weight: bold; cursor: pointer; color: white; }
        .btn-entrada { background-color: #28a745; }
        .btn-entrada:hover { background-color: #218838; }
        .btn-saida { background-color: #dc3545; }
        .btn-saida:hover { background-color: #c82333; }
        .error { color: #721c24; background-color: #f8d7da; padding: 12px; border-radius: 4px; margin-bottom: 15px; border-left: 5px solid #dc3545; }
        .painel-estoque { background-color: #e8f4fd; padding: 20px; border-radius: 6px; margin-top: 20px; border-top: 4px solid #007bff; }
        .d-flex { display: flex; justify-content: space-between; margin-bottom: 8px; border-bottom: 1px dashed #dee2e6; padding-bottom: 4px; }
        .total-destaque { font-size: 18px; font-weight: bold; color: #0056b3; border-bottom: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Gerenciador de Estoque k</h2>

    <?php if ($erro): ?>
        <div class="error"><strong>Erro:</strong> <?= $erro ?></div>
    <?php endif; ?>

    <form action="index.php" method="POST">
        <h3>1. Dados do Produto</h3>
        <div class="form-group">
            <label for="nome">Nome do Item:</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($nome_atual) ?>" required>
        </div>

        <div class="row-inputs">
            <div class="form-group">
                <label for="qtd_estoque">Estoque Atual (Qtd):</label>
                <input type="number" id="qtd_estoque" name="qtd_estoque" min="0" value="<?= htmlspecialchars($qtd_atual) ?>" required>
            </div>
            <div class="form-group">
                <label for="preco_unitario">Preço Unitário (R$):</label>
                <input type="number" id="preco_unitario" name="preco_unitario" step="0.01" min="0.01" value="<?= htmlspecialchars($preco_atual) ?>" required>
            </div>
        </div>

        <div class="movimentacao-box">
            <h3>2. Simular Movimentação</h3>
            <div class="form-group">
                <label for="qtd_movimentacao">Quantidade a ser Movimentada:</label>
                <input type="number" id="qtd_movimentacao" name="qtd_movimentacao" min="1" value="1">
            </div>
            <div class="btn-container">
                <button type="submit" name="acao" value="entrada" class="btn-entrada">➕ Dar Entrada (+)</button>
                <button type="submit" name="acao" value="saida" class="btn-saida">➖ Dar Saída (-)</button>
            </div>
        </div>
    </form>

    <?php if ($resultado): ?>
        <div class="painel-estoque">
            <h3>Situação Atual do Almoxarifado</h3>
            <div class="d-flex"><span><strong>Produto:</strong></span> <span><?= $resultado['nome'] ?></span></div>
            <div class="d-flex"><span>Unidades Disponíveis:</span> <span><?= $resultado['quantidade'] ?></span></div>
            <div class="d-flex"><span>Preço Unitário:</span> <span><?= $resultado['unitario'] ?></span></div>
            <div class="d-flex total-destaque"><span>Valor Total em Estoque:</span> <span><?= $resultado['total'] ?></span></div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>