<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Administração - Cantina IFRN</title>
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
            background-image:
                linear-gradient(90deg, rgba(11, 11, 12, 0.94) 0%, rgba(11, 11, 12, 0.75) 45%, rgba(11, 11, 12, 0.15) 100%),
                url('img/fundo-cantina.jpg');
            background-size: cover;
            background-position: center right;
            background-repeat: no-repeat;
            color: #ffffff;
            display: flex;
            flex-direction: column;
        }
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 28px 60px;
        }
        .logo {
            font-size: 26px;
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
            color: #e5e7eb;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: color 0.2s;
        }
        nav a:hover {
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
        main {
            flex: 1;
            display: flex;
            align-items: center;
            padding: 40px 60px 80px;
        }
        .hero {
            max-width: 520px;
        }
        .eyebrow {
            color: #ffc107;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 16px;
        }
        h1 {
            font-size: 52px;
            line-height: 1.1;
            font-weight: 800;
            margin-bottom: 20px;
        }
        h1 em {
            color: #ffc107;
            font-style: italic;
            font-weight: 600;
        }
        p {
            font-size: 16px;
            line-height: 1.6;
            color: #d1d5db;
            margin-bottom: 34px;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }
        .btn {
            display: inline-block;
            padding: 14px 28px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .btn-primary {
            background: #ffc107;
            color: #111827;
        }
        .btn-primary:hover {
            background: #ffca2c;
            color: #111827;
        }
        .btn-outline {
            background: transparent;
            color: #ffffff;
            border: 2px solid #ffc107;
        }
        .btn-outline:hover {
            background: rgba(255, 193, 7, 0.15);
        }
        @media (max-width: 768px) {
            header {
                padding: 20px 24px;
                flex-wrap: wrap;
                gap: 16px;
            }
            main {
                padding: 40px 24px;
            }
            h1 {
                font-size: 36px;
            }
        }
    </style>
</head>
<body>
    <header>
        <a href="index.php" class="logo">Cantina <span>IFRN</span></a>
        <nav>
            <a href="index.php">Início</a>
            <a href="views/produto/produtos.php">Cardápio</a>
            <a href="views/pedido/pedidos.php">Pedidos</a>
            <a href="views/pedido/pedidos.php" class="btn-top">Gerenciar</a>
        </nav>
    </header>

    <main>
      <section class="hero">
          <div class="eyebrow">Painel Administrativo</div>
          <h1>Controle de Estoque e <em>Pedidos</em></h1>
          <p>Gerencie o cardápio, acompanhe os lanches registrados e mantenha os pedidos da Cantina IFRN sempre atualizados.</p>
          <div class="actions">
              <a href="views/pedido/pedidos.php" class="btn btn-primary">Gerenciar Pedidos</a>
              <a href="views/produto/produtos.php" class="btn btn-outline">Gerenciar Cardápio</a>
          </div>
      </section>
    </main>
</body>
</html>