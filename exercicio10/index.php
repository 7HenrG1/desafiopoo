<?php
require_once 'Classe.php';

$resultado = null;
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $hospede = $_POST['hospede'] ?? '';
        $noites = isset($_POST['noites']) ? (int)$_POST['noites'] : 0;
        $tipoQuarto = $_POST['tipo_quarto'] ?? '';

        // Instanciação e execução da classe
        $reserva = new ReservaHotel($hospede, $noites, $tipoQuarto);

        $resultado = [
            'boas_vindas'  => $reserva->gerarMensagemBoasVindas(),
            'quarto'       => $reserva->getTipoQuarto(),
            'noites'       => $reserva->getNoites() . ' noites',
            'diaria'       => $reserva->formatarMoeda($reserva->obterPrecoDiaria()),
            'bruto'        => $reserva->formatarMoeda($reserva->calcularValorBruto()),
            'desconto'     => $reserva->formatarMoeda($reserva->calcularDesconto()),
            'final'        => $reserva->formatarMoeda($reserva->calcularValorFinal())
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
    <title>Sistema de Reservas - Hotel</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f0f4f8; margin: 40px; color: #333; }
        .container { max-width: 550px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #1a365d; border-bottom: 2px solid #2b6cb0; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; font-size: 14px; }
        input[type="text"], input[type="number"], select { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #cbd5e0; border-radius: 5px; font-size: 15px; }
        input:focus, select:focus { outline: none; border-color: #2b6cb0; box-shadow: 0 0 0 3px rgba(43,108,176,0.2); }
        button { background-color: #2b6cb0; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; }
        button:hover { background-color: #2c5282; }
        .error { color: #9b2c2c; background-color: #fff5f5; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #fed7d7; }
        .card-boas-vindas { background-color: #f7fafc; padding: 20px; border-radius: 6px; margin-top: 25px; border: 1px solid #e2e8f0; }
        .mensagem-topo { font-style: italic; color: #2c5282; margin-bottom: 15px; font-weight: 500; line-height: 1.4; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;}
        .linha { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 15px; }
        .linha span:first-child { font-weight: 500; color: #4a5568; }
        .linha span:last-child { font-weight: 600; color: #1a202c; }
        .total-checkout { font-size: 18px; font-weight: bold; color: #2f855a; border-top: 2px dashed #cbd5e0; padding-top: 10px; margin-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Check-in & Reserva de Hospedagem</h2>

    <?php if ($erro): ?>
        <div class="error"><strong>Aviso:</strong> <?= $erro ?></div>
    <?php endif; ?>

    <form action="index.php" method="POST">
        <div class="form-group">
            <label for="hospede">Nome do Hóspede:</label>
            <input type="text" id="hospede" name="hospede" value="<?= htmlspecialchars($_POST['hospede'] ?? '') ?>" placeholder="Ex: Carlos Augusto" required>
        </div>

        <div class="form-group">
            <label for="noites">Número de Noites:</label>
            <input type="number" id="noites" name="noites" min="1" step="1" value="<?= htmlspecialchars($_POST['noites'] ?? '') ?>" placeholder="Quantidade de diárias" required>
        </div>

        <div class="form-group">
            <label for="tipo_quarto">Categoria do Quarto:</label>
            <select id="tipo_quarto" name="tipo_quarto" required>
                <option value="simples" <?= (($_POST['tipo_quarto'] ?? '') === 'simples') ? 'selected' : '' ?>>Quarto Simples - R$ 120,00</option>
                <option value="luxo" <?= (($_POST['tipo_quarto'] ?? '') === 'luxo') ? 'selected' : '' ?>>Quarto de Luxo - R$ 200,00</option>
                <option value="suite" <?= (($_POST['tipo_quarto'] ?? '') === 'suite') ? 'selected' : '' ?>>Suíte Presidencial - R$ 350,00</option>
            </select>
        </div>

        <button type="submit">Confirmar e Calcular Estadia</button>
    </form>

    <?php if ($resultado): ?>
        <div class="card-boas-vindas">
            <div class="mensagem-topo">
                <?= $resultado['boas_vindas'] ?>
            </div>
            <h3>📋 Extrato da Conta</h3>
            <div class="linha"><span>Categoria Reservada:</span> <span><?= $resultado['quarto'] ?></span></div>
            <div class="linha"><span>Período Selecionado:</span> <span><?= $resultado['noites'] ?></span></div>
            <div class="linha"><span>Valor da Diária Base:</span> <span><?= $resultado['diaria'] ?></span></div>
            <div class="linha"><span>Subtotal das Diárias:</span> <span><?= $resultado['bruto'] ?></span></div>
            <div class="linha" style="color: #c53030;"><span>Desconto Fidelidade (>5 noites):</span> <span>- <?= $resultado['desconto'] ?></span></div>
            
            <div class="linha total-checkout">
                <span>Valor Final da Hospedagem:</span>
                <span><?= $resultado['final'] ?></span>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>