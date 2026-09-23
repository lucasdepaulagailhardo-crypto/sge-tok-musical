// Código desenvolvido com auxílio de inteligência artificial (ChatGPT).
const telefones = [
    document.getElementById("tel"),
    document.getElementById("telr")
];

telefones.forEach(telefone => {
    if (telefone) {
        telefone.addEventListener("input", function () {
            let valor = this.value.replace(/\D/g, "");

            if (valor.length > 11) {
                valor = valor.substring(0, 11);
            }

            if (valor.length > 10) {
                valor = valor.replace(/(\d{2})(\d{5})(\d{4})/, "($1) $2-$3");
            } else if (valor.length > 6) {
                valor = valor.replace(/(\d{2})(\d{4})(\d+)/, "($1) $2-$3");
            } else if (valor.length > 2) {
                valor = valor.replace(/(\d{2})(\d+)/, "($1) $2");
            } else if (valor.length > 0) {
                valor = valor.replace(/(\d+)/, "($1");
            }

            this.value = valor;
        });
    }
});

const cpf = document.getElementById("cpf");
if (cpf) {

    cpf.addEventListener("input", function () {
        let valor = this.value.replace(/\D/g, "");

        if (valor.length > 11) {
            valor = valor.substring(0, 11);
        }

        valor = valor.replace(/(\d{3})(\d)/, "$1.$2");
        valor = valor.replace(/(\d{3})\.(\d{3})(\d)/, "$1.$2.$3");
        valor = valor.replace(/(\d{3})\.(\d{3})\.(\d{3})(\d)/, "$1.$2.$3-$4");

        this.value = valor;
    });
}


const cep = document.getElementById("cep");
if (cep) {

    cep.addEventListener("input", function () {
        let valor = this.value.replace(/\D/g, "");

        if (valor.length > 8) {
            valor = valor.substring(0, 8);
        }

        valor = valor.replace(/(\d{5})(\d)/, "$1-$2");

        this.value = valor;
    });
}

const rg = document.getElementById("rg");
if (rg) {

    rg.addEventListener("input", function () {
        let valor = this.value.toUpperCase();


        valor = valor.replace(/[^0-9X]/g, "");

        if (valor.length > 9) {
            valor = valor.substring(0, 9);
        }

        if (valor.length > 2) {
            valor = valor.replace(/(\d{2})(\d)/, "$1.$2");
        }

        if (valor.length > 6) {
            valor = valor.replace(/(\d{2})\.(\d{3})(\d)/, "$1.$2.$3");
        }

        if (valor.length > 8) {
            valor = valor.replace(/(\d{2})\.(\d{3})\.(\d{3})([0-9X])/, "$1.$2.$3-$4");
        }

        this.value = valor;
    });
}

const valor = document.getElementById("valor");
if (valor) {

    valor.addEventListener("input", function () {

        let numero = this.value.replace(/\D/g, "");

        if (numero === "") {
            this.value = "";
            return;
        }

        numero = (Number(numero) / 100).toFixed(2);

        numero = numero.replace(".", ",");

        numero = numero.replace(/\B(?=(\d{3})+(?!\d))/g, ".");

        this.value = "R$ " + numero;

    });
}

const dataPagamento = document.getElementById("dataPagamento");

if (dataPagamento && dataPagamento.value === "") {
    const hoje = new Date();

    const ano = hoje.getFullYear();
    const mes = String(hoje.getMonth() + 1).padStart(2, "0");
    const dia = String(hoje.getDate()).padStart(2, "0");

    dataPagamento.value = `${ano}-${mes}-${dia}`;
}