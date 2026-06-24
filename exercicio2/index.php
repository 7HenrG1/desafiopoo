<?php
require_once 'Classe.php';

$resultado = null;
$erro = null;

// Verifica se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nome = $_POST['nome'] ?? '';
        $disciplina = $_POST['disciplina'] ?? '';
        $notas = [
            $_POST['nota1'] ?? 0,
            $_POST['nota2'] ?? 0,
            $_POST['nota3'] ?? 0
        ];

        // Instancia a classe e processa os dados
        $boletim = new Boletim($nome, $disciplina, $notas);
        
        $resultado = [
            'nome' => $boletim->getNome(),
            'disciplina' => $boletim->getDisciplina(),
            'media' => $boletim->calcularMedia(),
            'situacao' => $boletim->obterSituacao()
        ];
    } catch (Exception $e) {
        // Captura erros de validação da classe
        $erro = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Notas</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 40px; }
        .container { max-width: 500px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background-color: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        button:hover { background-color: #218838; }
        .error { color: #721c24; background-color: #f8d7da; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .success { color: #155724; background-color: #d4edda; padding: 15px; border-radius: 4px; margin-top: 20px; }
        .badge { padding: 3px 8px; border-radius: 4px; font-weight: bold; color: white; }
        .Aprovado { background-color: #28a745; }
        .Recuperação { background-color: #ffc107; color: #212529; }
        .Reprovado { background-color: #dc3545; }
    </style>
</head>
<body>

<div class="container">
    <h2>Lançamento de Notas</h2>

    <?php if ($erro): ?>
        <div class="error"><?= $erro ?></div>
    <?php endif; ?>

    <form action="index.php" method="POST">
        <div class="form-group">
            <label for="nome">Nome do Aluno:</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="disciplina">Disciplina:</label>
            <input type="text" id="disciplina" name="disciplina" value="<?= htmlspecialchars($_POST['disciplina'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="nota1">Nota 1:</label>
            <input type="number" id="nota1" name="nota1" step="0.1" min="0" max="10" value="<?= htmlspecialchars($_POST['nota1'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="nota2">Nota 2:</label>
            <input type="number" id="nota2" name="nota2" step="0.1" min="0" max="10" value="<?= htmlspecialchars($_POST['nota2'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="nota3">Nota 3:</label>
            <input type="number" id="nota3" name="nota3" step="0.1" min="0" max="10" value="<?= htmlspecialchars($_POST['nota3'] ?? '') ?>" required>
        </div>

        <button type="submit">Calcular Situação</button>
    </form>

    <?php if ($resultado): ?>
        <div class="success">
            <h3>Resultado:</h3>
            <p><strong>Aluno:</strong> <?= $resultado['nome'] ?></p>
            <p><strong>Disciplina:</strong> <?= $resultado['disciplina'] ?></p>
            <p><strong>Média Final:</strong> <?= $resultado['media'] ?></p>
            <p><strong>Situação:</strong> 
                <span class="badge <?= strpos($resultado['situacao'], 'Recuperação') !== false ? 'Recuperação' : $resultado['situacao'] ?>">
                    <?= $resultado['situacao'] ?>
                </span>
            </p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>