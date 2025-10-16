<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: resultado.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Página Inicial - Mini Projeto - Quiz</title>
    </head>
    <body>
        <h1>Bem-vindo ao Quiz</h1>

        <form action="login.php" method="POST">
            <label>E-mail:</label><br>
            <input type="email" name="email" required>
            
            <br>
            <br>

            <label>Senha:</label><br>
            <input type="password" name="senha" required>

            <br>
            <br>

            <button type="submit">Entrar</button>              
        </form>

        <br>
        <a href="registro.php"><button type="button">Cadastrar</button></a>
    </body>
</html>