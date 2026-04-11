// ==============================================
// SCRIPT PANEL ADMINISTRATIVO
// ==============================================

// Función para abrir modal de agregar usuario
function openUserModal() {
    alert('Modal para agregar usuario - Será implementado');
    // Aquí irá el código para abrir un modal
}

// Evento para búsqueda en tiempo real
document.addEventListener('DOMContentLoaded', function() {
    // Buscar todos los inputs de búsqueda
    const searchInputs = document.querySelectorAll('.search-input');
    
    searchInputs.forEach(input => {
        input.addEventListener('keyup', function(e) {
            const searchTerm = this.value.toLowerCase();
            const table = this.closest('.tab-content').querySelector('.admin-table');
            
            if (table) {
                const rows = table.querySelectorAll('tbody tr');
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            }
        });
    });

    // Formulario de mensajes
    const messageForm = document.querySelector('.message-form');
    if (messageForm) {
        messageForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Mensaje enviado exitosamente');
            this.reset();
        });
    }

    // Formulario de configuración
    const settingsForm = document.querySelector('.settings-form');
    if (settingsForm) {
        settingsForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Configuración guardada exitosamente');
        });
    }

    // Botones de eliminar
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('¿Está seguro que desea eliminar este elemento?')) {
                alert('Elemento eliminado');
                this.closest('tr').remove();
            }
        });
    });

    // Botones de ver
    const viewButtons = document.querySelectorAll('.btn-view');
    viewButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const rowData = this.closest('tr').innerHTML;
            console.log('Viendo:', rowData);
            alert('Detalles del elemento');
        });
    });

    // Botones de editar
    const editButtons = document.querySelectorAll('.btn-edit');
    editButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            alert('Abriendo formulario de edición');
        });
    });

    // Filtros de selección
    const filterSelects = document.querySelectorAll('.filter-select');
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            const filterValue = this.value.toLowerCase();
            const table = this.closest('.tab-content').querySelector('.admin-table');
            
            if (table && filterValue !== 'todos los') {
                const rows = table.querySelectorAll('tbody tr');
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(filterValue) ? '' : 'none';
                });
            }
        });
    });
});

// Función para exportar tabla a CSV
function exportTableToCSV(filename = 'tabla.csv') {
    const table = document.querySelector('.admin-table');
    if (!table) return;

    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(row => {
        let csvRow = [];
        row.querySelectorAll('th, td').forEach(cell => {
            csvRow.push(cell.textContent);
        });
        csv.push(csvRow.join(','));
    });

    downloadCSV(csv.join('\n'), filename);
}

// Función para descargar CSV
function downloadCSV(csv, filename) {
    const csvFile = new Blob([csv], { type: 'text/csv' });
    const downloadLink = document.createElement('a');
    downloadLink.href = URL.createObjectURL(csvFile);
    downloadLink.download = filename;
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}

// Función para imprimir tabla
function printTable() {
    const table = document.querySelector('.admin-table');
    if (!table) return;

    const printWin = window.open('', '', 'height=400,width=800');
    printWin.document.write(`
        <html>
            <head>
                <title>Reporte</title>
                <style>
                    body { font-family: Arial, sans-serif; }
                    table { border-collapse: collapse; width: 100%; }
                    th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
                    th { background-color: #f5f5f5; }
                </style>
            </head>
            <body>
                ${table.outerHTML}
            </body>
        </html>
    `);
    printWin.document.close();
    printWin.print();
}

// Función para recargar datos (AJAX - pendiente integración con backend)
function reloadData() {
    alert('Recargando datos del servidor...');
    // location.reload();
}

// Estadísticas en tiempo real (simulado)
function updateStatistics() {
    // Esta función actualizaría las estadísticas conectándose al backend
    console.log('Actualizando estadísticas...');
}

// Ejecutar actualizaciones cada 30 segundos
setInterval(updateStatistics, 30000);

console.log('✓ Script del Panel Admin cargado correctamente');
