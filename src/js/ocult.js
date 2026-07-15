
const erro = document.getElementById("erro_login");

if (erro) {
    setTimeout(() => {
        erro.classList.add("ocultar");

        setTimeout(() => {
            erro.remove();
        }, 500);

    }, 3000);
}
