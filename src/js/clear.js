const botaoLimpar = document.getElementById("limpar");
const formulario = document.getElementById("formPagamento");

if (botaoLimpar) {

    botaoLimpar.addEventListener("click", function () {

        formulario.reset();

       

        
    });

}