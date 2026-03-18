<?php 
session_start();
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'aluno') {
    header("Location: login_aluno.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Horário das Aulas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-header card-header-cyan">
            <h4>📅 Horário das Aulas</h4>
        </div>
        <div class="card-body">
            <table class="table text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Dia</th>
                        <th>Horário</th>
                        <th>Disciplina</th>
                        <th>Professor</th>
                    </tr>
                </thead>
                <tbody>
                     <tr class="segunda">
                  <td>Segunda-feira</td>
                  <td>08:00 - 09:40</td>
                  <td>Matemática</td>
                  <td>Carlos Silva</td>
                </tr>
                <tr class="segunda">
                  <td>Segunda-feira</td>
                  <td>10:00 - 11:40</td>
                  <td>Português</td>
                  <td>Ana Souza</td>
                </tr>
                <tr class="terca">
                  <td>Terça-feira</td>
                  <td>08:00 - 09:40</td>
                  <td>História</td>
                  <td>João Pereira</td>
                </tr>
                <tr class="terca">
                  <td>Terça-feira</td>
                  <td>10:00 - 11:40</td>
                  <td>Ciências</td>
                  <td>Marcos Oliveira</td>
                </tr>
                <tr class="quarta">
                  <td>Quarta-feira</td>
                  <td>08:00 - 09:40</td>
                  <td>Geografia</td>
                  <td>Fernanda Lima</td>
                </tr>
                <tr class="quinta">
                  <td>Quinta-feira</td>
                  <td>10:00 - 11:40</td>
                  <td>Inglês</td>
                  <td>Patrícia Gomes</td>
                </tr>
                <tr class="sexta">
                  <td>Sexta-feira</td>
                  <td>08:00 - 09:40</td>
                  <td>Artes</td>
                  <td>Roberto Dias</td>
                </tr>

                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>