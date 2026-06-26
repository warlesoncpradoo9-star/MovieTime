<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MovieTime</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="login-container">

        <div class="login-box">

            <div class="logo-cinema">
                🎬
            </div>

            <h1>MovieTime</h1>

            <p>Painel Administrativo</p>

            <form action="../controller/AuthController.php" method="POST">

                <input type="email" name="email" placeholder="Digite seu email" required>

                <input type="password" name="senha" placeholder="Digite sua senha" required>

                <button type="submit">
                    Entrar
                </button>

            </form>

        </div>

    </div>

</body>

</html>