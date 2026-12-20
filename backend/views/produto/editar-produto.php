<?php
include '../../db.php';

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    die("ID inválido");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $valor = $_POST['valor_produto'];

    $sql = "UPDATE Produto SET nome=?, valor_produto=? WHERE id=?";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param("sdi", $nome, $valor, $id);
    $stmt->execute();

    header("Location: /views/produto/produtos.php");
    exit;
}

$stmt = $connect->prepare("SELECT * FROM Produto WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produto = $stmt->get_result()->fetch_assoc();

if (!$produto) {
    die("Produto não encontrado");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cantina IFRN - Editar Produto</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #eef0f8;
            color: #333;
        }
        header {
            background-color: #9b72f2;
            color: #fff;
            padding: 16px 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        header .logo {
            font-size: 1.4rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        header nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 20px;
            font-size: 0.95rem;
            opacity: 0.9;
        }
        header nav a:hover {
            opacity: 1;
            text-decoration: underline;
        }
        .container {
            max-width: 650px;
            margin: 60px auto;
            background: #fff;
            padding: 36px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        h2 {
            color: #9b72f2;
            font-size: 1.8rem;
            margin-bottom: 6px;
        }
        p.subtitulo {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 24px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #444;
            font-size: 0.95rem;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #d5d9e8;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.2s;
        }
        input:focus {
            outline: none;
            border-color: #9b72f2;
        }
        .acoes {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }
        .btn {
            padding: 11px 22px;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: background-color 0.2s;
        }
        .btn-primary {
            background-color: #9b72f2;
            color: #fff;
        }
        .btn-primary:hover {
            background-color: #8458e4;
        }
        .btn-secondary {
            background-color: #e4e7f2;
            color: #444;
        }
        .btn-secondary:hover {
            background-color: #d4d8e8;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">🥪 Cantina IFRN</div>
        <nav>
            <a href="/">Início</a>
            <a href="/views/produto/produtos.php">Cardápio</a>
            <a href="/views/pedido/pedidos.php">Pedidos</a>
        </nav>
    </header>

    <div class="container">
        <h2>Editar Produto</h2>
        <p class="subtitulo">Atualize o nome ou o preço do lanche no cardápio da cantina.</p>

        <form method="post">
            <div class="form-group">
                <label for="nome">Nome do Produto</label>
                <input type="text" id="nome" name="nome"
                       value="<?= htmlspecialchars($produto['nome']) ?>" required>
            </div>

            <div class="form-group">
                <label for="valor_produto">Valor (R$)</label>
                <input type="number" step="0.01" id="valor_produto" name="valor_produto"
                       value="<?= htmlspecialchars($produto['valor_produto']) ?>" required>
            </div>

            <div class="acoes">
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                <a href="/views/produto/produtos.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>