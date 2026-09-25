//Código feito e adaptado com auxílio das aulas de programçao web na Etec
$(document).ready(function () {
    $('#cep').blur(function () {

        let cepLimpo = $('#cep').val().replace(/\D/g, '');

        if (cepLimpo.length !== 8) {
            return;
        }

        let dados = { cep: cepLimpo };

        $.post('../../php/conexaoCep.php', dados, function (retornoCep) {

            if (!retornoCep || retornoCep.erro) {
                $('#rua').val('');
                $('#bairro').val('');
                $('#cidade').val('');
                alert('CEP não encontrado. Verifique e tente novamente.');
                return;
            }

            $('#rua').val(retornoCep.rua);
            $('#bairro').val(retornoCep.bairro);
            $('#cidade').val(retornoCep.cidade);

        }, 'json');

    });

});