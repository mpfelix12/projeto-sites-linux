<?php
include '../../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produto_id  = $_POST['produto_id'];
    $data_pedido = $_POST['data_pedido'];
    $quantidade  = $_POST['quantidade'];
    $valor_total = $_POST['valor_total'];

    $stmt = $connect->prepare("
        INSERT INTO Pedido (produto_id, data_pedido, quantidade, valor_total)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("isid", $produto_id, $data_pedido, $quantidade, $valor_total);
    $stmt->execute();

    header("Location: pedidos.php?sucesso=1");
    exit;
}

$produtos = $connect->query("SELECT * FROM Produto ORDER BY nome ASC");
$pedidos  = $connect->query("
    SELECT Pedido.*, Produto.nome AS produto_nome
    FROM Pedido
    LEFT JOIN Produto ON Pedido.produto_id = Produto.id
    ORDER BY Pedido.id DESC
");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cantina IFRN - Gerenciar Pedidos</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #eef0f8; color: #333; display: flex; flex-direction: column; min-height: 100vh; }
        header {
            background-color: #9b72f2; color: #fff; padding: 16px 10%;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        header .logo { font-size: 1.4rem; font-weight: bold; display: flex; align-items: center; gap: 8px; }
        header nav a { color: #fff; text-decoration: none; margin-left: 20px; font-size: 0.95rem; opacity: 0.9; }
        header nav a:hover, header nav a.ativo { opacity: 1; font-weight: bold; text-decoration: underline; }
        .container {
            max-width: 1000px; width: 92%; margin: 45px auto; background: #fff;
            padding: 36px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); flex: 1;
        }
        h2 { color: #9b72f2; font-size: 1.8rem; margin-bottom: 6px; }
        p.subtitulo { color: #666; font-size: 0.95rem; margin-bottom: 24px; }
        .card-form { background: #f8f9fc; padding: 22px; border-radius: 12px; border: 1px solid #e4e7f2; margin-bottom: 28px; }
        .card-form h3 { color: #7c52d8; font-size: 1.15rem; margin-bottom: 16px; }
        .grid-form { display: grid; grid-template-columns: 2fr 1.2fr 0.8fr 1fr auto; gap: 12px; align-items: end; }
        label { display: block; font-weight: 600; margin-bottom: 6px; color: #444; font-size: 0.88rem; }
        select, input {
            width: 100%; padding: 10px 12px; border: 1px solid #d5d9e8;
            border-radius: 8px; font-size: 0.95rem; background: #fff;
        }
        select:focus, input:focus { outline: none; border-color: #9b72f2; }
        .btn {
            padding: 10px 18px; border: none; border-radius: 8px; font-size: 0.9rem;
            font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block;
        }
        .btn-primary { background-color: #9b72f2; color: #fff; }
        .btn-primary:hover { background-color: #8458e4; }
        .btn-edit { background-color: #f4b400; color: #222; padding: 6px 12px; font-size: 0.85rem; }
        .btn-del { background-color: #e04f5f; color: #fff; padding: 6px 12px; font-size: 0.85rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 14px; border: 1px solid #e4e7f2; text-align: left; font-size: 0.95rem; }
        th { background-color: #f8f9fc; color: #333; font-weight: 700; }
        tr:hover { background-color: #fafafe; }
        footer {
            background-color: #9b72f2; color: #fff; text-align: center;
            padding: 14px; font-size: 0.88rem; margin-top: auto;
        }
        @media (max-width: 768px) { .grid-form { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header>
        <div class="logo">🥪 Cantina IFRN</div>
       <nav>
            <a href="/cantinaifrn.com/site-frontend/index.php">Início</a>
            <a href="/cantinaifrn.com/site-backend/views/produto/produtos.php">Cardápio</a>
            <a href="/cantinaifrn.com/site-backend/views/pedido/pedidos.php">Pedidos</a>
        </nav>
    </header>

    <div class="container">
        <h2>Gerenciar Pedidos</h2>
        <p class="subtitulo">Registe novos pedidos ou acompanhe os lanches solicitados na cantina.</p>

        <div class="card-form">
            <h3>Novo Pedido</h3>
            <form method="post" class="grid-form">
                <div>
                    <label for="produto_id">Produto</label>
                    <select id="produto_id" name="produto_id" required onchange="calcularTotal()">
                        <option value="" data-preco="0">Selecione um lanche...</option>
                        <?php while ($p = $produtos->fetch_assoc()): ?>
                            <option value="<?= $p['id'] ?>" data-preco="<?= $p['valor_produto'] ?>">
                                <?= htmlspecialchars($p['nome']) ?> (R$ <?= number_format($p['valor_produto'], 2, ',', '.') ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label for="data_pedido">Data</label>
                    <input type="date" id="data_pedido" name="data_pedido" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div>
                    <label for="quantidade">Qtd.</label>
                    <input type="number" id="quantidade" name="quantidade" min="1" value="1" required oninput="calcularTotal()">
                </div>
                <div>
                    <label for="valor_total">Total (R$)</label>
                    <input type="number" step="0.01" id="valor_total" name="valor_total" required readonly>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Produto</th>
                    <th>Data do Pedido</th>
                    <th>Quantidade</th>
                    <th>Valor Total</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $pedidos->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['produto_nome'] ?? 'Item #' . $row['produto_id']) ?></td>
                        <td><?= htmlspecialchars($row['data_pedido']) ?></td>
                        <td><?= $row['quantidade'] ?></td>
                        <td>R$ <?= number_format($row['valor_total'], 2, ',', '.') ?></td>
                        <td>
                            <a href="editar_pedido.php?id=<?= $row['id'] ?>" class="btn btn-edit">Editar</a>
                            <a href="excluir_pedido.php?id=<?= $row['id'] ?>" class="btn btn-del" onclick="return confirm('Excluir este pedido?')">Excluir</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <footer>Cantina IFRN © 2026 - Sistema de Gestão de Lanches e Pedidos</footer>

    <script>
        function calcularTotal() {
            const select = document.getElementById('produto_id');
            const preco = parseFloat(select.options[select.selectedIndex].getAttribute('data-preco')) || 0;
            const qtd = parseInt(document.getElementById('quantidade').value) || 0;
            document.getElementById('valor_total').value = (preco * qtd).toFixed(2);
        }
    </script>
</body>
</html>