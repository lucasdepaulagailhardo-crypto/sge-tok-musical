// Código desenvolvido com auxílio de inteligência artificial (ChatGPT).

const referencia = document.getElementById("referencia");

if (referencia) {
    const hoje = new Date();

    const ano = hoje.getFullYear();
    const mes = String(hoje.getMonth() + 1).padStart(2, "0");

    referencia.value = `${ano}-${mes}`;
}