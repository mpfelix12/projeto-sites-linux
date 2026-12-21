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
                $result = mysqli_query($connect, "SELECT * FROM Pedidos ORDER BY id ASC");
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['descricao'] ?? $row['descricao_lanche'] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row['item_id'] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row['data_pedido'] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row['quantidade'] ?? '') . "</td>";
                        echo "<td>R$ " . number_format((float)($row['valor_total'] ?? 0), 2, ',', '.') . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>Nenhum pedido registrado.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </main>
</body>
</html>