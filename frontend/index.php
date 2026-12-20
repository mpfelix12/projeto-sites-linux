<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cantina IFRN - Controle de Pedidos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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
        h1 {
            color: #ffffff;
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 6px;
        }
        h1 em {
            color: #ffc107;
            font-style: italic;
            font-weight: 600;
        }
        p.subtitulo {
            color: #9ca3af;
            font-size: 0.95rem;
            margin-bottom: 28px;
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
        .vazio {
            text-align: center;
            color: #9ca3af;
            padding: 24px;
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
        }
    </style>
</head>

<body>
    <header>
        <a href="/" class="logo">Cantina <span>IFRN</span></a>
        <nav>
            <a href="/" class="ativo">Início</a>
            <a href="http://cantinaifrn.backend.biz/views/produto/produtos.php">Cardápio</a>
            <a href="http://cantinaifrn.backend.biz/views/pedido/pedidos.php">Pedidos</a>
            <a href="http://cantinaifrn.backend.biz" class="btn-top">Admin</a>
        </nav>
    </header>

    <main class="container">
        <div class="eyebrow">Lanchonete do IFRN</div>
        <h1>Cantina <em>IFRN</em></h1>
        <p class="subtitulo">Acompanhe os lanches registrados no cardápio da cantina.</p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Descrição do Lanche</th>
                        <th>Item ID</th>
                        <th>Data do Pedido</th>
                        <th>Quantidade</th>
                        <th>Valor Total</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                ini_set('display_errors', 1);
                ini_set('display_startup_errors', 1);
                error_reporting(E_ALL);

                include '../backend/db.php';

                $sql = "SELECT * FROM Pedido";
                $result = mysqli_query($connect, $sql);

                if (!$result) {
                    die("Erro na query: " . mysqli_error($connect));
                }

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['id'] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row['nome'] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row['produto_id'] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row['data_pedido'] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row['quantidade'] ?? '') . "</td>";
                        echo "<td>R$ " . number_format((float)($row['valor_total'] ?? 0), 2, ',', '.') . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='vazio'>Nenhum pedido encontrado.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer>
        Cantina IFRN © 2026 - Sistema de Gestão de Lanches e Pedidos
    </footer>
</body>
</html>