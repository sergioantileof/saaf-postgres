Livewire.on('error', (event) => {
    Swal.fire({'title': event.titulo, 'icon':  'error'});
});

function capitalizarPrimeraLetra(str) {
    return str.replace(/\b\w/g, function(l){ return l.toUpperCase() });
}

$(document).ready(function(){
    $('.columna_id').on('change', function(){
        var option = $('.columna_id option');
        $('#titulo_'+ $(this).attr('id') ).val( option.attr('title'));
    });
    $('.enviarEmails').on('click', function(e){
        var id = $(this).attr("id");
        e.preventDefault();
        pregunta("formularioEnviarEmails_"+id, "¿Estas seguro de enviar los emails?")
    });
    $('.enviarSMS').on('click', function(e){
        var id = $(this).attr("id");
        e.preventDefault();
        pregunta("formularioEnviarSMS_"+id, "¿Estas seguro de enviar los SMS?")
    });
    $('.generarArchivos').on('click', function(e){
        var id = $(this).attr("id");
        e.preventDefault();
        pregunta("formularioGenerarArchivos_"+id, "¿Estas seguro de generar los archivos?")
    });
});

function pregunta(idForm, titulo) {
    Swal.fire({
        title: titulo,
        width: 700,
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#777",
        confirmButtonText: "Si, confirmo",
        cancelButtonText: "No Ejecutar"
        }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(idForm).submit();
        }
    });
}



$(function (e) {
    'use strict';

    // file export datatable
    $('#tabla-paginada').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel'
        ],
        scrollX: true,
        order: [[1, 'desc']],
        search: {
            return: true
        },
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, 'All']
        ],
        layout: {
            topStart: {
                buttons: ['copy']
            }
        },
        language: {
            decimal: ",",
            processing: "Procesando...",
            search: "Buscar:",
            lengthMenu: "Ver _MENU_ registros",
            info: "Mostrando el registro _START_ a _END_ de _TOTAL_ registros",
            infoEmpty: "Mostrando el registro 0 a 0 de 0 registros",
            infoFiltered: "(Filtrando de _MAX_ registros del total)",
            infoPostFix: "",
            loadingRecords: "Carga en curso...",
            zeroRecords: "Ningún elemento para mostrar",
            emptyTable: "No hay datos disponibles en la tabla",
            paginate: {
                first: "Primero",
                previous: "Anterior",
                next: "Próximo",
                last: "Último"
            },
            aria: {
                sortAscending:  ": permitir ordenar la columna en orden ascendente",
                sortDescending: ": permitir ordenar las columnas en orden descendente"
            }
        }
    });

});