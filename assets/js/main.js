$(document).ready(function () {

    $('a.nav-link').click(function () {
        $('html, body').animate({
            scrollTop: $($(this).attr('href')).offset().top
        }, 800);
    });

    // Máscara CPF
    $('#cpf').on('input', function () {
        let v = $(this).val().replace(/\D/g, '');

        v = v.replace(/(\d{3})(\d)/, '$1.$2');
        v = v.replace(/(\d{3})(\d)/, '$1.$2');
        v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');

        $(this).val(v);
    });

    // Máscara Telefone
    $('#telefone').on('input', function () {

        let v = $(this).val().replace(/\D/g, '');

        if (v.length <= 10) {
            v = v.replace(/(\d{2})(\d)/, '($1) $2');
            v = v.replace(/(\d{4})(\d)/, '$1-$2');
        } else {
            v = v.replace(/(\d{2})(\d)/, '($1) $2');
            v = v.replace(/(\d{5})(\d)/, '$1-$2');
        }

        $(this).val(v);
    });

    // Máscara Telefone Contato
$('#telefoneContato').on('input', function () {

    let v = $(this).val().replace(/\D/g, '');

    if (v.length <= 10) {
        v = v.replace(/(\d{2})(\d)/, '($1) $2');
        v = v.replace(/(\d{4})(\d)/, '$1-$2');
    } else {
        v = v.replace(/(\d{2})(\d)/, '($1) $2');
        v = v.replace(/(\d{5})(\d)/, '$1-$2');
    }

    $(this).val(v);
});

});