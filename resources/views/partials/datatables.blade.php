{{--
    DataTables: buscador, paginación y botones para exportar reportes (Copiar, CSV, Excel, PDF, Imprimir).
    Basado en el ejemplo del instructor. Se carga en el layout del panel (sidebar.blade.php).

    Cómo usarlo en cualquier vista:
        <table class="data-table" data-titulo="Título del reporte" data-archivo="nombre-del-archivo">
    - Las columnas con class="no-export" no salen en el Excel/PDF (por ejemplo, "Acciones").
    - Las columnas con class="no-sort" no se pueden ordenar.
    - Para ordenar fechas bien, pon data-order="2026-11-30" en la celda.
--}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css" />
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

<script>
    (function () {
        // Textos en español (los mismos del archivo es_es.json de DataTables, escritos aquí para no depender de otra descarga)
        const idioma = {
            processing: 'Procesando...',
            search: 'Buscar:',
            lengthMenu: 'Mostrar _MENU_ registros',
            info: 'Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros',
            infoEmpty: 'Mostrando registros del 0 al 0 de un total de 0 registros',
            infoFiltered: '(filtrado de un total de _MAX_ registros)',
            loadingRecords: 'Cargando...',
            zeroRecords: 'No se encontraron resultados',
            emptyTable: 'Ningún dato disponible en esta tabla',
            paginate: { first: 'Primero', previous: 'Anterior', next: 'Siguiente', last: 'Último' },
            buttons: { copy: 'Copiar', print: 'Imprimir', copyTitle: 'Copiado al portapapeles', copySuccess: { _: '%d filas copiadas', 1: '1 fila copiada' } },
        };

        function iniciarTablas() {
            if (!window.jQuery || !jQuery.fn.DataTable) return;

            jQuery('table.data-table').each(function () {
                if (jQuery.fn.dataTable.isDataTable(this)) return;

                const tabla = jQuery(this);
                const titulo = tabla.data('titulo') || document.title;
                const archivo = tabla.data('archivo') || 'reporte-hanndyjob';
                const columnas = { columns: ':not(.no-export)' };

                tabla.DataTable({
                    dom: 'Bfrtip',
                    language: idioma,
                    pageLength: 50,
                    order: [],
                    autoWidth: false,
                    columnDefs: [{ targets: 'no-sort', orderable: false }],
                    buttons: [
                        { extend: 'copy', exportOptions: columnas },
                        { extend: 'csv', text: 'CSV', filename: archivo, exportOptions: columnas },
                        { extend: 'excel', text: 'Excel', filename: archivo, title: titulo, exportOptions: columnas },
                        { extend: 'pdf', text: 'PDF', filename: archivo, title: titulo, orientation: 'landscape', exportOptions: columnas },
                        { extend: 'print', title: titulo, exportOptions: columnas },
                    ],
                });
            });
        }

        // Antes de cambiar de página con wire:navigate se deshace la tabla,
        // para que al volver atrás no aparezca duplicada.
        function destruirTablas() {
            if (!window.jQuery || !jQuery.fn.DataTable) return;

            jQuery('table.data-table').each(function () {
                if (jQuery.fn.dataTable.isDataTable(this)) {
                    jQuery(this).DataTable().destroy();
                }
            });
        }

        document.addEventListener('DOMContentLoaded', iniciarTablas);
        document.addEventListener('livewire:navigated', iniciarTablas);
        document.addEventListener('livewire:navigating', destruirTablas);
    })();
</script>
