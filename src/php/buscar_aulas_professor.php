<?php

session_start();
include("conexao.php");

$idAluno = $_GET['id'];
$idProfessor = $_SESSION['id_professor'];

$sql = "
SELECT 
    Aula.ID_aula,
    Curso.Nome_curso,
    Professor.Nome_professor,
    Aula.Dia_semana,
    Aula.Valor_aula,
    Aula.Horario_inicio,
    Aula.Horario_final

FROM Aula

INNER JOIN Curso
ON Aula.COD_curso = Curso.ID_curso

INNER JOIN Professor
ON Aula.COD_professor = Professor.ID_professor

LEFT JOIN Pagamento 
    ON Pagamento.COD_aula = Aula.ID_aula

WHERE 
Aula.COD_aluno = ?
AND Aula.COD_professor = ?
AND Aula.Status_aula = 'ATIVO'
AND Pagamento.COD_aula IS NULL

ORDER BY Aula.Dia_semana, Aula.Horario_inicio
";


$stmt = $conexao->prepare($sql);

$stmt->bind_param("ii", $idAluno, $idProfessor);

$stmt->execute();


$resultado = $stmt->get_result();


while ($aula = $resultado->fetch_assoc()) {

    $valorFormatado = number_format($aula['Valor_aula'], 2, ',', '.');

    echo "
<option value='{$aula['ID_aula']}' data-valor='{$valorFormatado}'>
{$aula['Nome_curso']} - {$aula['Dia_semana']} 
({$aula['Horario_inicio']} às {$aula['Horario_final']})
</option>
";
}
