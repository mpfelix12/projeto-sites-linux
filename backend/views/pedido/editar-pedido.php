<?php
include '../../db.php';

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    die("ID inválido");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produto_id  = $_POST['produto_id'];
    $data_pedido = $_POST['data_pedido'];
    $quantidade  = $_POST['quantidade'];
    $valor_total = $_POST['valor_total'];

    $stmt = $connect->prepare("
        UPDATE Pedido
        SET produto_id=?, data_pedido=?, quantidade=?, valor_total=?
        WHERE id=?
    ");
    $stmt->bind_param("isidi", $produto_id, $data_pedido, $quantidade, $valor_total, $id);
    $stmt->execute();

    header("Location: /views/pedido/pedidos.php");
    exit;
}

$stmt = $connect->prepare("SELECT * FROM Pedido WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();

if (!$pedido) {
    die("Pedido não encontrado");
}

$produtos = $connect->query("SELECT * FROM Produto");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cantina IFRN - Editar Pedido</title>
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
        select,
        input[type="date"],
        input[type="number"] {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #d5d9e8;
            border-radius: 8px;
            font-size: 1rem;
            background-color: #fff;
            transition: border-color 0.2s;
        }
        select:focus,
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
        <h2>Editar Pedido</h2>
        <p class="subtitulo">Altere o item, a data ou a quantidade do pedido selecionado.</p>

        <form method="post">
            <div class="form-group">
                <label for="produto_id">Produto</label>
                <select id="produto_id" name="produto_id" required onchange="calcularTotal()">
                    <?php while ($p = $produtos->fetch_assoc()): ?>
                        <option value="<?= $p['id'] ?>"
                                data-preco="<?= $p['valor_produto'] ?>"
                                <?= $p['id'] == $pedido['produto_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['nome']) ?> (R$ <?= number_format($p['valor_produto'], 2, ',', '.') ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="data_pedido">Data do Pedido</label>
                <input type="date" id="data_pedido" name="data_pedido"
                       value="<?= htmlspecialchars($pedido['data_pedido']) ?>" required>
            </div>

            <div class="form-group">
                <label for="quantidade">Quantidade</label>
                <input type="number" id="quantidade" name="quantidade" min="1"
                       value="<?= htmlspecialchars($pedido['quantidade']) ?>" required oninput="calcularTotal()">
            </div>

            <div class="form-group">
                <label for="valor_total">Valor Total (R$)</label>
                <input type="number" step="0.01" id="valor_total" name="valor_total"
                       value="<?= htmlspecialchars($pedido['valor_total']) ?>" required>
            </div>

            <div class="acoes">
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                <a href="/views/pedido/pedidos.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>

    <script>
        function calcularTotal() {
            const select = document.getElementById('produto_id');
            const opcao = select.options[select.selectedIndex];
            const preco = parseFloat(opcao.getAttribute('data-preco')) || 0;
            const qtd = parseInt(document.getElementById('quantidade').value) || 0;
            document.getElementById('valor_total').value = (preco * qtd).toFixed(2);
        }
    </script>
</body>
</html>