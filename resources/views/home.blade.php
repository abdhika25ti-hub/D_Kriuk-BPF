<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DKRIUK Fried Chicken</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fffaf5;
            color: #292929;
        }

        /* NAVBAR */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 8%;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #d62828;
        }

        .logo span {
            color: #292929;
        }

        .login-button {
            text-decoration: none;
            background: #d62828;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: bold;
        }

        .login-button:hover,
        .menu-button:hover {
            background: #a91d1d;
        }

        /* HERO */
        .hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 60px 8%;
            gap: 40px;
        }

        .hero-content {
            max-width: 550px;
        }

        .hero-content h1 {
            font-size: 52px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero-content h1 span {
            color: #d62828;
        }

        .hero-content p {
            font-size: 18px;
            line-height: 1.7;
            color: #666;
            margin-bottom: 30px;
        }

        .menu-button {
            display: inline-block;
            text-decoration: none;
            background: #d62828;
            color: white;
            padding: 16px 30px;
            border-radius: 8px;
            font-weight: bold;
        }

        .hero-image {
            width: 45%;
            max-width: 500px;
        }

        .hero-image img {
            width: 100%;
            border-radius: 25px;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 22px;
            color: #777;
            background: white;
        }

        @media (max-width: 768px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding-top: 50px;
            }

            .hero-content h1 {
                font-size: 38px;
            }

            .hero-image {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">
            DKRIUK <span>Fried Chicken</span>
        </div>

        <a href="#login" class="login-button">Login Pegawai</a>
    </header>

    <section class="hero">

        <div class="hero-content">
            <h1>
                Selamat Datang di
                <span>DKRIUK!</span>
            </h1>

            <p>
                Nikmati kelezatan ayam crispy dengan rasa yang
                menggugah selera. Temukan menu favoritmu dan
                pesan dengan mudah melalui website kami.
            </p>

            <a href="/menu" class="menu-button">
                Lihat Menu →
            </a>
        </div>

        <div class="hero-image">
            <img
                src="https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=900"
                alt="Menu Fried Chicken">
        </div>

    </section>


</body>
</html>
