<!-- feito com auxílio do gemini -->
<?php

session_start();
include("conexao.php");

$idAluno = $_GET['id'] ?? null;
// Garante que o ID da sessão seja tratado como inteiro (se estiver vazio, vira 0)
$idProfessor = isset($_SESSION['id_professor']) ? (int)$_SESSION['id_professor'] : 0;

if (!$idAluno) {
    exit("ID do aluno não informado.");
}

$sql = "
SELECT 
    Aula.ID_aula,
    Curso.Nome_curso,
    Aula.COD_professor,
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
    AND Aula.Status_aula = 'ATIVO'
    AND Pagamento.COD_aula IS NULL
ORDER BY Aula.Dia_semana, Aula.Horario_inicio
";

$stmt = $conexao->prepare($sql);

if (!$stmt) {
    exit("Erro na preparação: " . $conexao->error);
}

$stmt->bind_param("i", $idAluno);
$stmt->execute();
$resultado = $stmt->get_result();

while ($aula = $resultado->fetch_assoc()) {
    $valorFormatado = number_format($aula['Valor_aula'], 2, ',', '.');
    
    // Converte também o COD_professor do banco para inteiro e usa === (estrito)
    $codProfessorAula = (int)$aula['COD_professor'];
    
    // Só será verdadeiro se os números forem exatamente iguais E a sessão existir (> 0)
    $vinculado = ($idProfessor > 0 && $codProfessorAula === $idProfessor);

    $professor = $vinculado ? "★ [{$aula['Nome_professor']}] " : "({$aula['Nome_professor']}) ";

    echo "
    <option value='{$aula['ID_aula']}' data-valor='{$valorFormatado}'>
        {$professor} {$aula['Nome_curso']} - {$aula['Dia_semana']} 
        ({$aula['Horario_inicio']} às {$aula['Horario_final']})
    </option>
    ";
}