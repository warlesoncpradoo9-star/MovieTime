<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastrar Usuário</title>
</head>

<body>

    <h2>Cadastrar Administrador</h2>

    <form action="../controller/usuarioController.php" method="POST">

        <input type="text" name="nome" placeholder="Nome" required>

        <br><br>

        <input type="email" name="email" placeholder="Email" required>

        <br><br>

        <input type="password" name="senha" placeholder="Senha" required>

        <br><br>

        <button type="submit">
            Cadastrar
        </button>

    </form>

</body>

</html>