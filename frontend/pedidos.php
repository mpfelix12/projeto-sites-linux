<?php include('../backend/db.php'); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cantina IFRN - Pedidos</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
        body { background-color: #0b0d0e; color: #f5f5f5; }
        header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 60px; background: #0f1113; border-bottom: 1px solid #1f2224;
        }
        .logo { font-size: 1.6rem; font-weight: 800; font-style: italic; color: #fff; text-decoration: none; }
        .logo span { color: #ffc107; }
        nav { display: flex; align-items: center; gap: 28px; }
        nav a { color: #d0d0d0; text-decoration: none; font-weight: 500; }
        nav a:hover, nav a.active { color: #ffc107; }
        .btn-admin { background: #ffc107; color: #0b0d0e !important; font-weight: 700 !important; padding: 10px 22px; border-radius: 6px; }
        .container { max-width: 1100px; margin: 40px auto; padding: 30px; background: #141618; border-radius: 12px; border: 1px solid #222528; }
        .tag { color: #ffc107; font-size: 0.8rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; }
        h1 { font-size: 2.2rem; margin: 8px 0; }
        h1 span { color: #ffc107; font-style: italic; }
        p.sub { color: #a0a0a0; margin-bottom: 24px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1c1f22; color: #ffc107; text-align: left; padding: 14px 16px; font-size: 0.85rem; text-transform: uppercase; }
        td { padding: 14px 16px; border-bottom: 1px solid #222528; color: #eaeaea; }
        tr:last-child td { border-bottom: none; }
    </style>
</head>
<body>
    <header>
        <a href="/" class="logo">Cantina <span>IFRN</span></a>
        <nav>
            <a href="/">Início</a>
            <a href="/cardapio">Cardápio</a>
            <a href="/pedidos" class="active">Pedidos</a>
            <a href="/admin" class="btn-admin">Admin</a>
        </nav>
    </header>

    <main class="container">
        <div class="tag">Lanchonete do IFRN</div>
        <h1>Cantina <span>IFRN</span></h1>
        <p class="sub">Acompanhe os lanches registrados no cardápio da cantina.</p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>DESCRIÇÃO DO LANCHE</th>
                    <th>ITEM ID</th>
                    <th>DATA DO PEDIDO</th>
                    <th>QUANTIDADE</th>
                    <th>VALOR TOTAL</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $connect->query("
                    SELECT Pedido.id, Produto.nome AS produto_nome, Pedido.produto_id,
                           Pedido.data_pedido, Pedido.quantidade, Pedido.valor_total
                    FROM Pedido
                    LEFT JOIN Produto ON Pedido.produto_id = Produto.id
                    ORDER BY Pedido.id ASC
                ");
                if ($result && $result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['produto_nome'] ?? 'Item #' . $row['produto_id']) ?></td>
                            <td><?= $row['produto_id'] ?></td>
                            <td><?= htmlspecialchars($row['data_pedido']) ?></td>
                            <td><?= $row['quantidade'] ?></td>
                            <td>R$ <?= number_format((float)$row['valor_total'], 2, ',', '.') ?></td>
                        </tr>
                <?php
                    endwhile;
                else:
                ?>
                    <tr><td colspan="6">Nenhum pedido registrado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</body>
</html>