<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cantina IFRN - Controle de Pedidos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f5ff;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #b589f0;
        }

        .navbar-brand {
            font-size: 30px;
            font-weight: bold;
        }

        .container-principal {
            max-width: 1100px;
        }

        .titulo {
            color: #b589f0;
            font-weight: bold;
        }

        .card {
            border: none;
            border-radius: 20px;
        }

        .table {
            background-color: white;
        }

        .table thead {
            background-color: #b589f0;
            color: white;
        }

        footer {
            background-color: #915dd4;
            color: white;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container container-principal">
            <a class="navbar-brand" href="#">🥪 Cantina IFRN</a>

            <div class="navbar-nav ms-auto">
                <a class="nav-link active" href="/">Início</a>
                <a class="nav-link" href="http://cantinaifrn.backend.biz/views/produto/produtos.php">Cardápio</a>
                <a class="nav-link" href="http://cantinaifrn.backend.biz/views/pedido/pedidos.php">Pedidos</a>
            </div>
        </div>
    </nav>

    <main class="container container-principal my-auto py-4">
        <div class="card shadow-sm p-4">
            <h1 class="titulo mb-3">
                Cantina IFRN - Lanchonete do IFRN
            </h1>

            <p class="text-muted mb-4">
                Acompanhe os lanches registrados no cardapio da cantina.
            </p>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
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
                            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['produto_id']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['data_pedido']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['quantidade']) . "</td>";
                            echo "<td>R$ " . number_format((float)$row['valor_total'], 2, ',', '.') . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>Nenhum pedido encontrado.</td></tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer class="mt-auto">
        <p class="mb-0">
            Cantina IFRN © 2026 - Sistema de Gestão de Lanches e Pedidos
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>