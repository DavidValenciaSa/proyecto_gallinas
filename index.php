<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Excel Online</title>

<link rel="stylesheet" href="handsontable.full.min.css">
<script src="handsontable.full.min.js"></script>

</head>
<body>

<div id="tabla"></div>

<script>

fetch('api.php', {
    method: 'POST',
    body: new URLSearchParams({action: 'load'})
})
.then(res => res.json())
.then(data => {

    const container = document.getElementById('tabla');

    const hot = new Handsontable(container, {
        data: data,
        colHeaders: ['ID', 'Nombre', 'Edad', 'Email'],
        columns: [
            {data: 'id', readOnly: true},
            {data: 'nombre'},
            {data: 'edad', type: 'numeric'},
            {data: 'email'}
        ],
        rowHeaders: true,
        minSpareRows: 1,
        contextMenu: true, // 👈 activa click derecho (eliminar fila)
        licenseKey: 'non-commercial-and-evaluation',

        // ===============================
        // INSERT y UPDATE
        // ===============================
        afterChange: function(changes, source) {

            if (source === 'loadData' || !changes) return;

            changes.forEach(([row, prop, oldValue, newValue]) => {

                let rowData = hot.getSourceDataAtRow(row);

                // INSERT
                if (!rowData.id && rowData.nombre) {

                    fetch('api.php', {
                        method: 'POST',
                        body: new URLSearchParams({
                            action: 'insert',
                            nombre: rowData.nombre,
                            edad: rowData.edad,
                            email: rowData.email
                        })
                    })
                    .then(res => res.json())
                    .then(response => {
                        hot.setDataAtRowProp(row, 'id', response.id);
                    });

                }
                // UPDATE
                else if (rowData.id) {

                    fetch('api.php', {
                        method: 'POST',
                        body: new URLSearchParams({
                            action: 'update',
                            id: rowData.id,
                            nombre: rowData.nombre,
                            edad: rowData.edad,
                            email: rowData.email
                        })
                    });

                }

            });
        },

        // ===============================
        // DELETE
        // ===============================
        beforeRemoveRow: function(index, amount, physicalRows) {

            physicalRows.forEach(rowIndex => {

                let rowData = hot.getSourceDataAtRow(rowIndex);

                if (rowData && rowData.id) {

                    fetch('api.php', {
                        method: 'POST',
                        body: new URLSearchParams({
                            action: 'delete',
                            id: rowData.id
                        })
                    });

                }

            });

        }

    });

});
</script>
</body>
</html>
