
<div id="utc-container" >
    <h2>Agregar Fila</h2>
    <div id="utc-form-container">
      <input type="text" id="utc-data1" placeholder="Dato 1" />
      <input type="text" id="utc-data2" placeholder="Dato 2" />
      <input type="text" id="utc-data3" placeholder="Dato 3" />
      <input type="text" id="utc-data4" placeholder="Dato 4" />
      <input type="text" id="utc-data5" placeholder="Dato 5" />
      <input type="text" id="utc-data6" placeholder="Dato 6" />
      <button onclick="addRow()">Agregar</button>
    </div>

    <div id="utc-search-container">
      <input type="text" id="utc-searchInput" placeholder="Buscar en la primera columna..." onkeyup="filterTable()" />
    </div>

    <div id="utc-table-container">
      <table id="utc-data-table" >
        <thead>
          <tr>
            <th>Dato 1</th>
            <th>Dato 2</th>
            <th>Dato 3</th>
            <th>Dato 4</th>
            <th>Dato 5</th>
            <th>Dato 6</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <!-- Los datos se cargarán dinámicamente vía fetch -->
        </tbody>
      </table>
    </div>
  </div>

  <script>
    // Carga los datos de la tabla desde el backend PHP
    window.addEventListener("DOMContentLoaded", loadTableData);

    function loadTableData() {
      fetch('api.php')
        .then(response => response.json())
        .then(data => {
         
          const tbody = document.querySelector('#utc-data-table tbody');

          tbody.clearContent = "";
          console.log(data);
          
          for(let fila of data){

            let tr = document.createElement('tr');
            let td_1 = document.createElement('td');
            let td_2 = document.createElement('td');
            let td_3 = document.createElement('td');
            let td_4 = document.createElement('td');
            let td_5 = document.createElement('td');
            let td_6 = document.createElement('td');
            
            td_1.textContent = fila.data1;
            td_2.textContent = fila.data2;
            td_3.textContent = fila.data3;
            td_4.textContent = fila.data4;
            td_5.textContent = fila.data5;
            td_6.textContent = fila.data6;
            
            tr.appendChild(td_1);
            tr.appendChild(td_2);
            tr.appendChild(td_3);
            tr.appendChild(td_4);
            tr.appendChild(td_5);
            tr.appendChild(td_6);

            tbody.appendChild(tr);
          }
          
          return;
          data.forEach((row, index) => {
           
            let tr = document.createElement('tr');
            // Se crean las 6 celdas de datos
            for (let i = 1; i <= 6; i++) {
              let td = document.createElement('td');
              console.log(row['data' + i]);
              td.textContent = row['data' + i] || "";
              tr.appendChild(td);
            }
            

            // Celda de acciones
            let tdActions = document.createElement('td');
            tdActions.className = "utc-action-buttons";
            let editBtn = document.createElement('button');
            editBtn.textContent = "Editar";
            editBtn.classList.add("utc-edit-btn");
            editBtn.onclick = function() { editRow(this, index); };
            tdActions.appendChild(editBtn);
            let deleteBtn = document.createElement('button');
            deleteBtn.textContent = "Eliminar";
            deleteBtn.classList.add("utc-delete-btn");
            deleteBtn.onclick = function() { deleteRow(index); };
            tdActions.appendChild(deleteBtn);
            tr.appendChild(tdActions);
            tbody.appendChild(tr);
          });
        });
    }

    // Agrega una nueva fila vía POST
    function addRow() {
      const rowData = {};
      for (let i = 1; i <= 6; i++) {
        rowData['data' + i] = document.getElementById("utc-data" + i).value.trim();
        document.getElementById("utc-data" + i).value = "";
      }
      fetch('api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(rowData)
      })
      .then(response => response.json())
      .then(result => {
        loadTableData();
      });
    }

    // Variables para edición
    let editingIndex = null;
    function editRow(btn, index) {
      const row = btn.parentNode.parentNode;
      if (row.getAttribute("data-editing") === "true") return;
      row.setAttribute("data-editing", "true");
      editingIndex = index;
      // Convierte cada celda en un input y guarda el valor original
      for (let i = 0; i < 6; i++) {
        const cell = row.cells[i];
        const currentValue = cell.textContent;
        cell.setAttribute("data-original", currentValue);
        cell.innerHTML = "";
        const input = document.createElement("input");
        input.type = "text";
        input.value = currentValue;
        cell.appendChild(input);
      }
      const actionCell = row.cells[6];
      actionCell.innerHTML = "";
      let updateBtn = document.createElement("button");
      updateBtn.textContent = "Actualizar";
      updateBtn.classList.add("utc-update-btn");
      updateBtn.onclick = function() { updateRow(index); };
      actionCell.appendChild(updateBtn);
      let cancelBtn = document.createElement("button");
      cancelBtn.textContent = "Cancelar";
      cancelBtn.classList.add("utc-cancel-btn");
      cancelBtn.onclick = function() { cancelEdit(row); };
      actionCell.appendChild(cancelBtn);
    }

    function updateRow(index) {
      const tbody = document.querySelector('#utc-data-table tbody');
      const row = tbody.rows[index];
      const updatedData = {};
      for (let i = 0; i < 6; i++) {
        const cell = row.cells[i];
        const input = cell.firstChild;
        updatedData['data' + (i+1)] = input.value;
      }
      fetch('api.php?id=' + index, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(updatedData)
      })
      .then(response => response.json())
      .then(result => {
        loadTableData();
      });
    }

    function cancelEdit(row) {
      for (let i = 0; i < 6; i++) {
        const cell = row.cells[i];
        const originalValue = cell.getAttribute("data-original");
        cell.textContent = originalValue;
        cell.removeAttribute("data-original");
      }
      restoreActionButtons(row, editingIndex);
      row.removeAttribute("data-editing");
    }

    function restoreActionButtons(row, index) {
      const actionCell = row.cells[6];
      actionCell.innerHTML = "";
      let editBtn = document.createElement("button");
      editBtn.textContent = "Editar";
      editBtn.classList.add("utc-edit-btn");
      editBtn.onclick = function() { editRow(this, index); };
      actionCell.appendChild(editBtn);
      let deleteBtn = document.createElement("button");
      deleteBtn.textContent = "Eliminar";
      deleteBtn.classList.add("utc-delete-btn");
      deleteBtn.onclick = function() { deleteRow(index); };
      actionCell.appendChild(deleteBtn);
    }

    function deleteRow(index) {
      if (confirm("¿Estás seguro de eliminar esta fila?")) {
        fetch('api.php?id=' + index, {
          method: 'DELETE'
        })
        .then(response => response.json())
        .then(result => {
          loadTableData();
        });
      }
    }

    // Filtrado: se evalúa únicamente la primera celda de cada fila
    function filterTable() {
      const input = document.getElementById("utc-searchInput");
      const filter = input.value.toLowerCase();
      const table = document.getElementById("utc-data-table");
      const tbody = table.getElementsByTagName("tbody")[0];
      const rows = tbody.getElementsByTagName("tr");

      for (let i = 0; i < rows.length; i++) {
        const firstCellText = rows[i].cells[0].textContent.toLowerCase();
        rows[i].style.display = firstCellText.indexOf(filter) > -1 ? "" : "none";
      }
    }
  </script>