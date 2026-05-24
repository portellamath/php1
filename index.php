<?php
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema PHP</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f4f4;
            padding:40px;
        }

        .container{
            max-width:900px;
            margin:auto;
            background:#fff;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        h1{
            margin-bottom:20px;
            color:#333;
        }

        p{
            margin-bottom:30px;
            color:#666;
        }

        .links{
            display:flex;
            gap:20px;
            flex-wrap:wrap;
        }

        .card{
            flex:1;
            min-width:250px;
            background:#f8f8f8;
            border:1px solid #ddd;
            border-radius:8px;
            padding:20px;
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        .card h2{
            margin-bottom:10px;
            color:#222;
        }

        .card p{
            margin-bottom:20px;
        }

        .card a{
            text-decoration:none;
            background:#007bff;
            color:white;
            padding:10px 15px;
            border-radius:5px;
            display:inline-block;
        }

        .card a:hover{
            background:#0056b3;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Sistema de Clientes e Fornecedores</h1>

    <p>
        Projeto desenvolvido em PHP + MySQL utilizando Procedures.
    </p>

    <div class="links">

        <div class="card">
            <h2>Clientes</h2>

            <p>
                Consultar lista de clientes cadastrados.
            </p>

            <a href="Views/consultar_cliente.php">
                Ver Clientes
            </a>
        </div>

        <div class="card">
            <h2>Fornecedores</h2>

            <p>
                Consultar lista de fornecedores cadastrados.
            </p>

            <a href="Views/consultar_fornecedor.php">
                Ver Fornecedores
            </a>
        </div>

    </div>

</div>

</body>
</html>