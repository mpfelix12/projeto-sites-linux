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

    header("Location: /admin/views/pedido/pedidos.php?sucesso=1");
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
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cantina IFRN - Gerenciar Pedidos</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        body {
            min-height: 100vh;
            background-color: #0b0b0c;
            color: #f3f4f6;
            display: flex;
            flex-direction: column;
        }
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 60px;
            border-bottom: 1px solid #222327;
            background-color: #0b0b0c;
        }
        .logo {
            font-size: 24px;
            font-weight: 700;
            font-style: italic;
            color: #ffffff;
            text-decoration: none;
            letter-spacing: 0.5px;
        }
        .logo span {
            color: #ffc107;
        }
        nav {
            display: flex;
            align-items: center;
            gap: 28px;
        }
        nav a {
            color: #d1d5db;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: color 0.2s;
        }
        nav a:hover, nav a.ativo {
            color: #ffc107;
        }
        .btn-top {
            background: #ffc107;
            color: #111827 !important;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 700 !important;
        }
        .btn-top:hover {
            background: #ffca2c;
        }
        .container {
            max-width: 1100px;
            width: 92%;
            margin: 40px auto;
            background: #141518;
            padding: 36px;
            border-radius: 14px;
            border: 1px solid #26272c;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.45);
            flex: 1;
        }
        .eyebrow {
            color: #ffc107;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }
        h2 {
            color: #ffffff;
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 6px;
        }
        h2 em {
            color: #ffc107;
            font-style: italic;
            font-weight: 600;
        }
        p.subtitulo {
            color: #9ca3af;
            font-size: 0.95rem;
            margin-bottom: 28px;
        }
        .card-form {
            background: #1c1d22;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid #2d2f36;
            margin-bottom: 30px;
        }
        .card-form h3 {
            color: #ffc107;
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .grid-form {
            display: grid;
            grid-template-columns: 2fr 1.2fr 0.8fr 1fr auto;
            gap: 14px;
            align-items: end;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #d1d5db;
            font-size: 0.85rem;
        }
        select, input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #353740;
            border-radius: 8px;
            font-size: 0.95rem;
            background: #0f1013;
            color: #ffffff;
        }
        select:focus, input:focus {
            outline: none;
            border-color: #ffc107;
        }
        input[readonly] {
            background: #17181c;
            color: #ffc107;
            font-weight: 700;
        }
        .btn {
            padding: 11px 20px;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .btn:hover {
            transform: translateY(-1px);
        }
        .btn-primary {
            background-color: #ffc107;
            color: #111827;
        }
        .btn-primary:hover {
            background-color: #ffca2c;
        }
        .btn-edit {
            background-color: transparent;
            color: #ffc107;
            border: 1px solid #ffc107;
            padding: 6px 12px;
            font-size: 0.82rem;
            margin-right: 6px;
        }
        .btn-edit:hover {
            background-color: rgba(255, 193, 7, 0.15);
        }
        .btn-del {
            background-color: #dc3545;
            color: #ffffff;
            padding: 6px 12px;
            font-size: 0.82rem;
        }
        .btn-del:hover {
            background-color: #bb2d3b;
        }
        .table-wrap {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 14px 16px;
            border-bottom: 1px solid #26272c;
            text-align: left;
            font-size: 0.95rem;
        }
        th {
            background-color: #1c1d22;
            color: #ffc107;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
        }
        tbody tr:hover {
            background-color: #191a1f;
        }
        footer {
            border-top: 1px solid #222327;
            color: #6b7280;
            text-align: center;
            padding: 18px;
            font-size: 0.85rem;
            margin-top: auto;
        }
        @media (max-width: 768px) {
            header {
                padding: 20px 24px;
                flex-wrap: wrap;
                gap: 16px;
            }
            .container {
                padding: 24px;
            }
            .grid-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <a href="/" class="logo">Cantina <span>IFRN</span></a>
        <nav>
            <a href="/">Início</a>
            <a href="/admin/views/produto/produtos.php">Cardápio</a>
            <a href="/admin/views/pedido/pedidos.php" class="ativo">Pedidos</a>
            <a href="/admin/" class="btn-top">Gerenciar</a>
        </nav>
    </header>

    <div class="container">
        <div class="eyebrow">Painel Administrativo</div>
        <h2>Gerenciar <em>Pedidos</em></h2>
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

        <div class="table-wrap">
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
                                <a href="/admin/views/pedido/editar-pedido.php?id=<?= $row['id'] ?>" class="btn btn-edit">Editar</a>
                                <a href="/admin/views/pedido/excluir-pedido.php?id=<?= $row['id'] ?>" class="btn btn-del" onclick="return confirm('Excluir este pedido?')">Excluir</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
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