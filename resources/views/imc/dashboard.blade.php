


    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background: #f5f6fa;
            margin: 0;
        }
        header {
            background: #0078ff;
            color: white;
            padding: 15px 30px;
        }
        header h1 {
            margin: 0;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .user-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #0078ff;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 32px;
            font-weight: bold;
        }
        .user-details p {
            margin: 5px 0;
            color: #333;
        }
        .card {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        .card h2 {
            margin-top: 0;
        }
        .status {
            font-weight: bold;
            color: white;
            background-color: <?= $cor ?>;
            padding: 5px 10px;
            border-radius: 6px;
        }
        footer {
            text-align: center;
            padding: 20px;
            color: #777;
            margin-top: 40px;
        }
    </style>


<div class="container">
    <div class="user-info">
        <div class="user-avatar"><?= strtoupper($usuario['nome'][0]) ?></div>
        <div class="user-details">
            <p><strong>Nome:</strong> <?= $usuario['nome'] ?></p>
            <p><strong>Email:</strong> <?= $usuario['email'] ?></p>
        </div>
    </div>

    <div class="card">
        <h2>Informações Físicas</h2>
        <p><strong>Peso:</strong> <?= $usuario['peso'] ?> kg</p>
        <p><strong>Altura:</strong> <?= $usuario['altura'] ?> m</p>
        <p><strong>IMC:</strong> <?= $imc_formatado ?> <span class="status"><?= $status ?></span></p>
    </div>
</div>


