<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de EPIs</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="login-container">
    <h2>Sistema de EPIs</h2>

    <form action="login.php" method="POST" class="login-form">
        <div class="input-group">
            <label>Usuário</label>
            <input placeholder="Usuário" type="text" name="usuario"  required>
        </div>

        <div class="input-group">
            <label>Senha</label>
            <input placeholder="Senha" type="password" name="senha" required>
        </div>

        <button type="submit" class="btn">Entrar</button>
    </form>
</div>

</body>
</html>
