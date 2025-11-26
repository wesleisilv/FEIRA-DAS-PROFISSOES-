<?php

$servidor = "localhost";
$usuario = "root"; 
$senha = "";   
$banco_de_dados = "clinica"; 

$conexao = new mysqli($servidor, $usuario, $senha, $banco_de_dados);

if ($conexao->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conexao->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nome = $conexao->real_escape_string($_POST['nome']);
    $email = $conexao->real_escape_string($_POST['email']);
    $telefone = $conexao->real_escape_string($_POST['telefone']);
    $data_nascimento = $conexao->real_escape_string($_POST['data_nascimento']);
    $especialidade = $conexao->real_escape_string($_POST['especialidade']);
    $medico = $conexao->real_escape_string($_POST['medico']);
    $motivo = $conexao->real_escape_string($_POST['motivo']);
    $data_consulta = $conexao->real_escape_string($_POST['data_consulta']);
    $hora_consulta = $conexao->real_escape_string($_POST['hora_consulta']);

    $sql = "INSERT INTO agendamentos (
        nome, email, telefone, data_nascimento, especialidade, medico, motivo, data_consulta, hora_consulta
    ) VALUES (
        '$nome', '$email', '$telefone', '$data_nascimento', '$especialidade', '$medico', '$motivo', '$data_consulta', '$hora_consulta'
    )";

    if ($conexao->query($sql) === TRUE) {
        $mensagem_titulo = "Agendamento Confirmado! ";
        $mensagem_corpo = "Obrigado, $nome! Seu agendamento para **$especialidade** no dia **$data_consulta** às **$hora_consulta** foi registrado com sucesso. Em breve entraremos em contato.";
        $sucesso = true;
    } else {
        $mensagem_titulo = "Erro no Agendamento! 😟";
        $mensagem_corpo = "Ocorreu um erro ao registrar sua consulta. Por favor, tente novamente. Erro: " . $conexao->error;
        $sucesso = false;
    }

    $conexao->close();

} else {
    header("Location: agendamento.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $mensagem_titulo; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <section class="py-5 bg-light" style="min-height: 80vh;">
        <div class="container text-center">
            <div class="card p-5 mx-auto" style="max-width: 600px; border-top: 5px solid <?php echo $sucesso ? '#007BFF' : '#dc3545'; ?>;">
                <h1 class="display-5 fw-bold <?php echo $sucesso ? 'text-primary' : 'text-danger'; ?> mb-3">
                    <?php echo $mensagem_titulo; ?>
                </h1>
                <p class="lead mb-4">
                    <?php echo $mensagem_corpo; ?>
                </p>
                <a href="agendamento.html" class="btn btn-outline-primary mt-3">Fazer Outro Agendamento</a>
                <a href="index.html" class="btn btn-primary mt-3">Voltar à Página Inicial</a>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>