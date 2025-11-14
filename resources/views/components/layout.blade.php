<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Usuário</title>
</head>
<body>

<header>
    <h1>Bem-vindo ao seu Dashboard!</h1>
</header>

{{$slot}}

    <footer>
    &copy; <?= date('Y') ?> MeuDashboard | Desenvolvido em PHP + HTML
</footer>

</body>
</html>