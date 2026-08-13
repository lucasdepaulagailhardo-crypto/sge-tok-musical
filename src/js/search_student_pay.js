const pesquisaAluno = document.getElementById('pesquisa_aluno');
const alunoId = document.getElementById('aluno');
const resultados = document.getElementById('resultados-alunos');
const aula = document.getElementById('aula');

pesquisaAluno.addEventListener('input', function() {

    const nome = this.value.trim();

    // Sempre limpa o aluno e a aula quando o texto muda
    alunoId.value = "";
    aula.innerHTML = '<option value="">Selecione a aula</option>';

    if (nome.length < 2) {
        resultados.innerHTML = "";
        resultados.style.display = "none";
        return;
    }

    fetch("../../php/pesquisar_aluno.php?nome=" + encodeURIComponent(nome))
        .then(response => response.json())
        .then(alunos => {

            resultados.innerHTML = "";

            // Verifica se existe exatamente um aluno com esse nome
            const alunoExato = alunos.find(
                aluno => aluno.Nome_aluno.toLowerCase() === nome.toLowerCase()
            );

            if (alunoExato) {

                alunoId.value = alunoExato.ID_aluno;

                carregarAulas(alunoExato.ID_aluno);

                resultados.style.display = "none";

                return;
            }

            // Mostra sugestões
            alunos.forEach(aluno => {

                const item = document.createElement("div");

                item.classList.add("resultado-aluno");

                item.textContent = aluno.Nome_aluno;

                item.addEventListener("click", function() {

                    pesquisaAluno.value = aluno.Nome_aluno;
                    alunoId.value = aluno.ID_aluno;

                    carregarAulas(aluno.ID_aluno);

                    resultados.innerHTML = "";
                    resultados.style.display = "none";

                });

                resultados.appendChild(item);
            });

            resultados.style.display = alunos.length > 0 ? "block" : "none";
        });
});


function carregarAulas(idAluno) {

    aula.innerHTML = '<option value="">Carregando...</option>';

    fetch("../../php/buscar_aulas.php?id=" + idAluno)
        .then(response => response.text())
        .then(dados => {

            aula.innerHTML =
                '<option value="">Selecione a aula</option>' +
                dados;

        });
}