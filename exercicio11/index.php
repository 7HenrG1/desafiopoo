<?php
require_once 'Classe.php';

$resultado = null;
$erro = null;

// Mantém a aba da figura ativa após o envio do formulário
$figura_selecionada = $_POST['figura'] ?? 'quadrado';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $medidas = [];

        // Coleta condicional das medidas com base na figura submetida
        if ($figura_selecionada === 'quadrado') {
            $medidas['lado'] = $_POST['lado'] ?? 0;
        } elseif ($figura_selecionada === 'retangulo') {
            $medidas['base'] = $_POST['base'] ?? 0;
            $medidas['altura'] = $_POST['altura'] ?? 0;
        } elseif ($figura_selecionada === 'circulo') {
            $medidas['raio'] = $_POST['raio'] ?? 0;
        }

        // Instanciação da classe e execução do cálculo
        $calc = new CalculadoraGeometrica($figura_selecionada, $medidas);

        $resultado = [
            'figura' => $calc->getTipoFigura(),
            'area'   => $calc->formatarArea()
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
    <title>Calculadora Geométrica</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f3f4f6; margin: 40px; color: #1f2937; }
        .container { max-width: 500px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #4f46e5; border-bottom: 2px solid #818cf8; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        input[type="number"], select { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #d1d5db; border-radius: 6px; font-size: 15px; }
        input:focus, select:focus { outline: none; border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79,70,229,0.2); }
        button { background-color: #4f46e5; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; transition: background 0.2s; }
        button:hover { background-color: #4338ca; }
        .error { color: #991b1b; background-color: #fee2e2; padding: 12px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #fca5a5; }
        .resultado-box { background-color: #e0e7ff; padding: 20px; border-radius: 6px; margin-top: 25px; border-left: 5px solid #4f46e5; }
        .resultado-box h3 { margin-top: 0; color: #3730a3; }
        .linha { display: flex; justify-content: space-between; font-size: 16px; font-weight: 500; }
        .medidas-dinamicas { background: #f9fafb; padding: 15px; border-radius: 6px; border: 1px solid #e5e7eb; margin-bottom: 15px; }
    </style>
    <script>
        // Função Javascript simples para alternar os inputs visíveis conforme a figura escolhida
        function alternarCampos() {
            var figura = document.getElementById('figura').value;
            document.getElementById('grupo-quadrado').style.display = (figura === 'quadrado') ? 'block' : 'none';
            document.getElementById('grupo-retangulo').style.display = (figura === 'retangulo') ? 'block' : 'none';
            document.getElementById('grupo-circulo').style.display = (figura === 'circulo') ? 'block' : 'none';
        }
    </script>
</head>
<body onload="alternarCampos()">

<div class="container">
    <h2>Cálculo de Área Geométrica</h2>

    <?php if ($erro): ?>
        <div class="error"><strong>Erro:</strong> <?= $erro ?></div>
    <?php endif; ?>

    <form action="index.php" method="POST">
        <div class="form-group">
            <label for="figura">Selecione a Figura:</label>
            <select id="figura" name="figura" onchange="alternarCampos()" required>
                <option value="quadrado" <?= ($figura_selecionada === 'quadrado') ? 'selected' : '' ?>>Quadrado</option>
                <option value="retangulo" <?= ($figura_selecionada === 'retangulo') ? 'selected' : '' ?>>Retângulo</option>
                <option value="circulo" <?= ($figura_selecionada === 'circulo') ? 'selected' : '' ?>>Círculo</option>
            </select>
        </div>

        <div class="medidas-dinamicas">
            <div id="grupo-quadrado" class="form-group" style="display:none;">
                <label for="lado">Medida do Lado (cm):</label>
                <input type="number" id="lado" name="lado" step="0.01" min="0.01" value="<?= htmlspecialchars($_POST['lado'] ?? '') ?>">
            </div>

            <div id="grupo-retangulo" style="display:none;">
                <div class="form-group">
                    <label for="base">Medida da Base (cm):</label>
                    <input type="number" id="base" name="base" step="0.01" min="0.01" value="<?= htmlspecialchars($_POST['base'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="altura">Medida da Altura (cm):</label>
                    <input type="number" id="altura" name="altura" step="0.01" min="0.01" value="<?= htmlspecialchars($_POST['altura'] ?? '') ?>">
                </div>
            </div>

            <div id="grupo-circulo" class="form-group" style="display:none;">
                <label for="raio">Medida do Raio (cm):</label>
                <input type="number" id="raio" name="raio" step="0.01" min="0.01" value="<?= htmlspecialchars($_POST['raio'] ?? '') ?>">
            </div>
        </div>

        <button type="submit">Calcular Área</button>
    </form>

    <?php if ($resultado): ?>
        <div class="resultado-box">
            <h3>📐 Resultado Geométrico</h3>
            <div class="linha"><span>Forma Analisada:</span> <span><?= $resultado['figura'] ?></span></div>
            <div class="linha" style="margin-top: 8px; font-size: 18px; color: #3730a3;">
                <span>Área Total Calculada:</span> <span><?= $resultado['area'] ?> cm²</span>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>