<?php
session_start();

date_default_timezone_set('America/Recife');

if (!isset($_SESSION['pessoas'])) {
    $_SESSION['pessoas'] = [];
}

if (!isset($_SESSION['estacionamento'])) {
    $_SESSION['estacionamento'] = [];
}

$totalVagas = 5;
$mensagem = "";

// CADASTRAR PESSOA E VEÍCULO
if (isset($_POST['cadastrar'])) {

    $nome = $_POST['nome'];
    $tipo = $_POST['tipo'];
    $placa = strtoupper($_POST['placa']);

    $_SESSION['pessoas'][$placa] = [
        "nome" => $nome,
        "tipo" => $tipo,
        "placa" => $placa
    ];

    $mensagem = "Cadastro realizado com sucesso!";
}

// REGISTRAR ENTRADA
if (isset($_POST['entrada'])) {

    $placa = strtoupper($_POST['placa_entrada']);

    if (!isset($_SESSION['pessoas'][$placa])) {

        $mensagem = "Veículo não cadastrado!";

    } else {

        $jaEstaNoEstacionamento = false;

        foreach ($_SESSION['estacionamento'] as $registro) {
            if ($registro['placa'] == $placa && $registro['saida'] == "") {
                $jaEstaNoEstacionamento = true;
            }
        }

        if ($jaEstaNoEstacionamento == true) {

            $mensagem = "Este veículo já está registrado no estacionamento!";

        } else {

            $vagaLivre = 0;
            $i = 1;

            while ($i <= $totalVagas) {

                $ocupada = false;

                foreach ($_SESSION['estacionamento'] as $registro) {
                    if ($registro['vaga'] == $i && $registro['saida'] == "") {
                        $ocupada = true;
                    }
                }

                if ($ocupada == false) {
                    $vagaLivre = $i;
                    break;
                }

                $i++;
            }

            if ($vagaLivre == 0) {

                $mensagem = "Não há vagas disponíveis!";

            } else {

                $_SESSION['estacionamento'][] = [
                    "nome" => $_SESSION['pessoas'][$placa]['nome'],
                    "tipo" => $_SESSION['pessoas'][$placa]['tipo'],
                    "placa" => $placa,
                    "vaga" => $vagaLivre,
                    "entrada" => date("d/m/Y H:i:s"),
                    "saida" => ""
                ];

                $mensagem = "Entrada registrada com sucesso! Vaga liberada: " . $vagaLivre;
            }
        }
    }
}

// REGISTRAR SAÍDA
if (isset($_POST['saida'])) {

    $placa = strtoupper($_POST['placa_saida']);
    $encontrou = false;

    foreach ($_SESSION['estacionamento'] as $posicao => $registro) {

        if ($registro['placa'] == $placa && $registro['saida'] == "") {

            $_SESSION['estacionamento'][$posicao]['saida'] = date("d/m/Y H:i:s");

            $mensagem = "Saída registrada com sucesso!";
            $encontrou = true;
        }
    }

    if ($encontrou == false) {
        $mensagem = "Veículo não encontrado no estacionamento!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">

    <title>Sistema Web de Estacionamento Escolar</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
            margin: 30px;
        }

        h1, h2 {
            color: #1d3557;
        }

        form {
            background-color: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        input, select {
            padding: 8px;
            margin: 5px;
        }

        button {
            padding: 8px;
            margin: 5px;
            background-color: #1d3557;
            color: white;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            background-color: white;
            border-collapse: collapse;
        }

        th {
            border: 1px solid #ccc;
            padding: 10px;
            background-color: #1d3557;
            color: white;
        }

        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        .mensagem {
            background-color: #d8f3dc;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<h1>Sistema Web de Estacionamento Escolar</h1>

<?php if ($mensagem != "") { ?>
    <div class="mensagem">
        <?php echo $mensagem; ?>
    </div>
<?php } ?>

<h2>Cadastro de Pessoa e Veículo</h2>

<form method="POST">

    <input
        type="text"
        name="nome"
        placeholder="Nome da pessoa"
        required
    >

    <select name="tipo" required>
        <option value="">Tipo de veículo</option>
        <option value="Carro">Carro</option>
        <option value="Moto">Moto</option>
    </select>

    <input
        type="text"
        name="placa"
        placeholder="Placa do veículo"
        required
    >

    <button type="submit" name="cadastrar">
        Cadastrar
    </button>

</form>

<h2>Registrar Entrada</h2>

<form method="POST">

    <input
        type="text"
        name="placa_entrada"
        placeholder="Digite a placa"
        required
    >

    <button type="submit" name="entrada">
        Registrar Entrada
    </button>

</form>

<h2>Registrar Saída</h2>

<form method="POST">

    <input
        type="text"
        name="placa_saida"
        placeholder="Digite a placa"
        required
    >

    <button type="submit" name="saida">
        Registrar Saída
    </button>

</form>

<h2>Monitoramento do Estacionamento</h2>

<table>
    <tr>
        <th>Nome</th>
        <th>Tipo</th>
        <th>Placa</th>
        <th>Vaga</th>
        <th>Entrada</th>
        <th>Saída</th>
        <th>Status</th>
    </tr>

    <?php foreach ($_SESSION['estacionamento'] as $registro) { ?>
        <tr>
            <td><?php echo $registro['nome']; ?></td>
            <td><?php echo $registro['tipo']; ?></td>
            <td><?php echo $registro['placa']; ?></td>
            <td><?php echo $registro['vaga']; ?></td>
            <td><?php echo $registro['entrada']; ?></td>

            <td>
                <?php
                if ($registro['saida'] == "") {
                    echo "Ainda no estacionamento";
                } else {
                    echo $registro['saida'];
                }
                ?>
            </td>

            <td>
                <?php
                if ($registro['saida'] == "") {
                    echo "Ocupando vaga";
                } else {
                    echo "Saiu";
                }
                ?>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>