// Código desenvolvido com auxílio de inteligência artificial (ChatGPT).
function alternarSenha(id, icone) {
    const campo = document.getElementById(id);

    if (campo.type === "password") {
        campo.type = "text";
        icone.classList.remove("bx-hide");
        icone.classList.add("bx-show");
    } else {
        campo.type = "password";
        icone.classList.remove("bx-show");
        icone.classList.add("bx-hide");
    }
}