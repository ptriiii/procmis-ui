// Add Row Button Functionality
document.getElementById('addRowBtn').addEventListener('click', function () {
    editorCount++;
    const tableBody = document.querySelector('#purchaseRequestTable tbody');
    const newRow = document.createElement('tr');
    const newEditorId = `editor${editorCount}`;

    newRow.innerHTML = `
        <td><input name="stock_no[]" type="text" class="form-control"></td>
        <td><input name="unit[]" type="text" class="form-control"></td>
        <td>
            <div id="${newEditorId}"></div>
        </td>
        <td><input name="qty[]" type="number" class="form-control qty"></td>
        <td><input name="unit_cost[]" type="number" class="form-control unit_cost"></td>
        <td><input name="total_cost[]" type="text" class="form-control total_cost" readonly></td>
        <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row-btn" title="Remove"><i class="fa fa-trash"></i></button></td>
    `;
    tableBody.appendChild(newRow);

    // Initialize CKEditor for the new row
    ClassicEditor
        .create(document.getElementById(newEditorId), editorConfig)
        .then(editor => {
            editors[newEditorId] = editor;
        })
        .catch(error => {
            console.error(error.stack);
        });

    // Remove row functionality
    newRow.querySelector('.remove-row-btn').addEventListener('click', function () {
        // Destroy CKEditor instance if exists
        if (editors[newEditorId]) {
            editors[newEditorId].destroy();
            delete editors[newEditorId];
        }
        newRow.remove();
    });
});

document.getElementById('prForm').addEventListener('submit', function(e) {
    // For each editor instance
    Object.keys(editors).forEach(function(editorId, i) {
        const editor = editors[editorId];
        // Find the corresponding row and textarea
        const row = document.getElementById(editorId).closest('tr');
        let hiddenTextarea = row.querySelector('textarea[name="item_desc[]"]');
        // If not present, create it
        if (!hiddenTextarea) {
            hiddenTextarea = document.createElement('textarea');
            hiddenTextarea.name = "item_desc[]";
            hiddenTextarea.style.display = "none";
            row.querySelector('td:nth-child(3)').appendChild(hiddenTextarea);
        }
        // Set the HTML content
        hiddenTextarea.value = editor.getData();
    });
});