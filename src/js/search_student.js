const pesquisaAluno = document.getElementById('pesquisa_aluno');
const alunoId = document.getElementById('aluno');
const resultados = document.getElementById('resultados-alunos');


pesquisaAluno.addEventListener('input', function() {

    const nome = this.value.trim();

    alunoId.value = "";

    if (nome.length < 2) {
        resultados.innerHTML = "";
        resultados.style.display = "none";
        return;
    }

    fetch("../../php/pesquisar_aluno.php?nome=" + encodeURIComponent(nome))
        .then(response => response.json())
        .then(alunos => {

            resultados.innerHTML = "";

            if (alunos.length === 0) {
                resultados.innerHTML =
                    "<div class='sem-resultado'>Nenhum aluno encontrado</div>";

                resultados.style.display = "block";
                return;
            }

            // Se digitou o nome completo, seleciona automaticamente
            const alunoExato = alunos.find(
                aluno => aluno.Nome_aluno.toLowerCase() === nome.toLowerCase()
            );

            if (alunoExato) {

                alunoId.value = alunoExato.ID_aluno;

                alunoId.dispatchEvent(new Event("change"));

                resultados.innerHTML = "";
                resultados.style.display = "none";

                return;
            }

            alunos.forEach(aluno => {

                const item = document.createElement("div");

                item.classList.add("resultado-aluno");

                item.textContent = aluno.Nome_aluno;

                item.addEventListener("click", function() {

                    pesquisaAluno.value = aluno.Nome_aluno;
                    alunoId.value = aluno.ID_aluno;

                    alunoId.dispatchEvent(new Event("change"));

                    resultados.innerHTML = "";
                    resultados.style.display = "none";

                });

                resultados.appendChild(item);
            });

            resultados.style.display = "block";
        });
});