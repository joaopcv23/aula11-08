<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Fale conosco</h1>

    <form method="post" action="">

        <label for="nome">Nome</label><br>
        <input type="text" name="nome" id="nome" required><br><br>

        <label for="email">Email</label><br>
        <input type="text" name="email" id="email" required><br><br>

        <label for="mensagem">Mensagem</label><br>
        <textarea name="mensagem" id="mensagem"  rows="5" required></textarea><br><br>

        <input type="submit" value="Enviar">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
//Coleta os dados do formulario
$nome = htmlspecialchars ($_POST["nome"]);
$email = htmlspecialchars($_POST["email"]);
$mensagem = htmlspecialchars($_POST["mensagem"]);

//exibe os dados (em uma aplicação real, você poderia salvar ou envgiar pro email)
echo "<h2>Dados Recebidos: </h2>";
echo "<p><strong>Nome:</strong> $nome</p>";
echo "<p><strong>Email:</strong>$email</p>";
echo "<p><strong>Mensagem:</strong>$mensagem</p>";
}
?>
</body>
</html>