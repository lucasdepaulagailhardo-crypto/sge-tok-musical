// Código desenvolvido com auxílio de inteligência artificial (Claude).
document.addEventListener('DOMContentLoaded', function () {

    const container = document.querySelector('[data-selecionavel]');
    if (!container) return;

    const linhas = container.querySelectorAll('.item-selecionavel');
    const botoesComUrl = document.querySelectorAll('[data-url-template]');
    const paramNome = container.dataset.paramNome || 'id';

    linhas.forEach(function (linha) {

        linha.addEventListener('click', function () {

            const id = this.dataset.id;
            if (!id) return;

            linhas.forEach(l => l.classList.remove('selecionado'));
            this.classList.add('selecionado');

            botoesComUrl.forEach(function (botao) {

                const template = botao.dataset.urlTemplate;

                botao.href = template.replace('{id}', id);

                botao.removeAttribute('data-desabilitado');
                botao.removeAttribute('onclick');

                /*
                 * Botão de desativar curso
                 */
                if (botao.classList.contains('botao-desativar')) {

                    botao.onclick = function (event) {

                        event.preventDefault();

                        abrirModalCurso();

                    };

                } else if (botao.dataset.confirmMsg) {

                    botao.setAttribute(
                        'onclick',
                        `return confirm('${botao.dataset.confirmMsg}');`
                    );
                }
            });

            const url = new URL(window.location.href);

            url.searchParams.set(paramNome, id);

            window.history.pushState(
                { [paramNome]: id },
                '',
                url
            );
        });
    });
});