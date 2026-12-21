<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cantina IFRN - Início</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
        body { background-color: #0b0d0e; color: #f5f5f5; }
        header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 60px; background: rgba(11, 13, 14, 0.9);
            position: fixed; width: 100%; top: 0; z-index: 10;
            border-bottom: 1px solid #1f2224;
        }
        .logo { font-size: 1.6rem; font-weight: 800; font-style: italic; color: #fff; text-decoration: none; }
        .logo span { color: #ffc107; }
        nav { display: flex; align-items: center; gap: 28px; }
        nav a { color: #d0d0d0; text-decoration: none; font-weight: 500; transition: 0.2s; }
        nav a:hover, nav a.active { color: #ffc107; }
        .btn-admin {
            background: #ffc107; color: #0b0d0e !important; font-weight: 700 !important;
            padding: 10px 22px; border-radius: 6px;
        }
        .btn-admin:hover { background: #e0a800; }
        .hero {
            min-height: 100vh;
            display: flex; align-items: center;
            padding: 100px 60px 60px;
            background: linear-gradient(to right, rgba(11,13,14,0.92) 35%, rgba(11,13,14,0.35)),
                        url('img/fundo-cantina.jpg') center/cover no-repeat;
        }
        .hero-content { max-width: 560px; }
        .hero-tag { color: #ffc107; font-size: 0.85rem; letter-spacing: 2px; font-weight: 700; text-transform: uppercase; margin-bottom: 12px; }
        .hero h1 { font-size: 3.2rem; line-height: 1.15; margin-bottom: 18px; }
        .hero h1 span { color: #ffc107; font-style: italic; }
        .hero p { color: #b5b5b5; font-size: 1.05rem; margin-bottom: 28px; line-height: 1.6; }
        .hero-buttons { display: flex; gap: 14px; }
        .btn-primary {
            background: #ffc107; color: #0b0d0e; font-weight: 700;
            padding: 12px 24px; border-radius: 6px; text-decoration: none;
        }
        .btn-outline {
            border: 1px solid #ffc107; color: #fff; font-weight: 600;
            padding: 12px 24px; border-radius: 6px; text-decoration: none;
        }
        .btn-outline:hover { background: rgba(255, 193, 7, 0.15); }
    </style>
</head>
<body>
    <header>
        <a href="/" class="logo">Cantina <span>IFRN</span></a>
        <nav>
            <a href="/" class="active">Início</a>
            <a href="/cardapio">Cardápio</a>
            <a href="/pedidos">Pedidos</a>
            <a href="/admin" class="btn-admin">Admin</a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <div class="hero-tag">Lanchonete do IFRN</div>
            <h1>Bem-vindo à <span>Cantina IFRN</span></h1>
            <p>Confira os lanches disponíveis no nosso cardápio e acompanhe os pedidos registrados.</p>
            <div class="hero-buttons">
                <a href="/cardapio" class="btn-primary">Ver Cardápio</a>
                <a href="/pedidos" class="btn-outline">Ver Pedidos</a>
            </div>
        </div>
    </section>
</body>
</html>