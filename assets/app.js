let currentTable = "";
let tableInstance = null;
let currentEditId = null;

const BASE_URL = "/template/";

// ================= CONFIG =================
const TABLE_CONFIG = {
  accounts: {
    idField: "accountid",
    title: "Account",
    columns: () => getAccountColumns(),
  },
  lookups: {
    idField: "lookupid",
    title: "Lookup",
    columns: () => getLookupColumns(),
  },
  transactions: {
    idField: "tranid",
    title: "Transaction",
    columns: () => getTransactionColumns(),
  },
  registry: {
    idField: "registryid",
    title: "Registry",
    columns: () => getRegistryColumns(),
  },
};

// ================= AUTOFOCUS =================
document.addEventListener("shown.bs.modal", function (event) {
  const modal = event.target;
  const el = modal.querySelector("[data-autofocus]");
  if (el) setTimeout(() => el.focus(), 50);
});

// ================= INIT TABLE =================
function initTable(config) {
  currentTable = config.entity;

  tableInstance = new Tabulator(config.el, {
    height: 800,
    minHeight: 600,
    layout: "fitColumns",
    responsiveLayout: "hide",

    pagination: true,
    pagination: "local",
    paginationSize: 15,
    paginationSizeSelector: [10, 15, 25, 50, 100, true],
    paginationButtonCount: 5,

    filterMode: "local",
    sortMode: "local",

    ajaxURL: BASE_URL + "api/" + config.entity + ".php?action=list",
    ajaxResponse: (url, params, response) => response,

    columns: config.columns,
    placeholder: "No records found",
    movableColumns: true,
    paginationCounter: "rows",
    clipboard: true,
    clipboardCopyStyled: true,
  });
}

// ================= FILTER =================
function updateFilterInputType() {
  const field = document.getElementById("filterField")?.value;
  const input = document.getElementById("filterValue");

  if (!input || !field) return;

  if (field.includes("date")) input.type = "date";
  else if (field.includes("amount") || field.includes("id"))
    input.type = "number";
  else input.type = "text";
}

function applyFilter() {
  if (!tableInstance) return;

  const field = document.getElementById("filterField")?.value;
  const type = document.getElementById("filterType")?.value;
  let value = document.getElementById("filterValue")?.value;

  if (!field || value === "") return;

  if (!isNaN(value) && value.trim() !== "") value = Number(value);

  tableInstance.setFilter(field, type, value);
}

function clearFilter() {
  if (!tableInstance) return;

  const input = document.getElementById("filterValue");
  if (input) input.value = "";

  tableInstance.clearFilter();
}

// ================= MODAL =================
function showAddModal() {
  currentEditId = null;

  document.getElementById("modalTitle").innerText =
    `Add New ${getTableTitle()}`;

  document.getElementById("dataForm").reset();

  loadDynamicOptions();

  setTimeout(toggleDbFields, 100);

  new bootstrap.Modal(document.getElementById("dataModal")).show();
}

// ================= EDIT =================
function editRow(encodedData) {
  let rowData = {};

  try {
    rowData = JSON.parse(decodeURIComponent(encodedData));
  } catch (e) {
    console.error("Invalid row data", e);
    return;
  }

  const idField = TABLE_CONFIG[currentTable].idField;
  const id = rowData[idField];

  fetch(BASE_URL + "api/" + currentTable + ".php?action=get&id=" + id)
    .then((r) => r.json())
    .then((data) => {
      currentEditId = id;

      document.getElementById("modalTitle").innerText =
        `Edit ${getTableTitle()}`;

      loadDynamicOptions(data);

      Object.keys(data).forEach((key) => {
        const el = document.getElementById(key);
        if (el) el.value = data[key] ?? "";
      });

      setTimeout(toggleDbFields, 100);

      new bootstrap.Modal(document.getElementById("dataModal")).show();
    });
}

// ================= SAVE =================
function saveRecord() {
  const form = document.getElementById("dataForm");

  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }

  const formData = new FormData(form);

  if (currentEditId) {
    const idField = TABLE_CONFIG[currentTable].idField;
    formData.append(idField, currentEditId);
  }

  fetch(BASE_URL + "api/" + currentTable + ".php?action=save", {
    method: "POST",
    body: formData,
  })
    .then((r) => r.json())
    .then((res) => {
      if (res.success) {
        bootstrap.Modal.getInstance(
          document.getElementById("dataModal"),
        ).hide();

        tableInstance.replaceData();
        alert("✅ Saved");
      } else {
        alert("❌ " + (res.error || "Error"));
      }
    })
    .catch((err) => console.error(err));
}

// ================= DELETE =================
function deleteRow(id) {
  if (!confirm("Delete this record?")) return;

  fetch(BASE_URL + "api/" + currentTable + ".php?action=delete&id=" + id, {
    method: "POST",
  })
    .then((r) => r.json())
    .then((res) => {
      if (res.success) tableInstance.replaceData();
    })
    .catch((err) => console.error(err));
}

// ================= TITLE =================
function getTableTitle() {
  return TABLE_CONFIG[currentTable]?.title || "Record";
}

// ================= DROPDOWNS =================
function loadDynamicOptions(editData = null) {
  const countrySelect = document.getElementById("countryid");

  if (countrySelect) {
    fetch(BASE_URL + "api/lookups.php?action=options&lookuptype=Country")
      .then((r) => r.json())
      .then((opts) => {
        countrySelect.innerHTML =
          '<option value="">-- Select Country --</option>';

        opts.forEach((o) => {
          const opt = document.createElement("option");
          opt.value = o.value;
          opt.textContent = o.text;
          countrySelect.appendChild(opt);
        });

        if (editData && editData.countryid) {
          countrySelect.value = editData.countryid;
        }
      });
  }

  const accountSelect = document.getElementById("accountid");

  if (accountSelect) {
    fetch(BASE_URL + "api/accounts.php?action=options")
      .then((r) => r.json())
      .then((opts) => {
        accountSelect.innerHTML =
          '<option value="">-- Select Account --</option>';

        opts.forEach((o) => {
          const opt = document.createElement("option");
          opt.value = o.value;
          opt.textContent = o.text;
          accountSelect.appendChild(opt);
        });

        if (editData && editData.accountid) {
          accountSelect.value = editData.accountid;
        }
      });
  }
}

// ================= INIT =================
function initializeCurrentPageTable() {
  const params = new URLSearchParams(window.location.search);
  const page = params.get("page");

  if (TABLE_CONFIG[page]) {
    initTable({
      el: "#tbl",
      entity: page,
      columns: TABLE_CONFIG[page].columns(),
    });
  }
}

// ================= ACTION BUTTONS =================
function safeActionButtons(d, idField) {
  return `
    <div class="d-flex justify-content-center gap-1">
        <button class="btn btn-sm btn-primary"
            title="Edit this Record"
            data-row='${encodeURIComponent(JSON.stringify(d))}'
            onclick='editRow(this.dataset.row)'>Edit</button>

        <button class="btn btn-sm btn-danger"
            title="Delete this Record"
            onclick='deleteRow(${d[idField]})'>Delete</button>
    </div>
  `;
}

// ================= COLUMNS =================
function getAccountColumns() {
  return [
    { title: "ID", field: "accountid", visible: false },
    { title: "Name", field: "accountname", width: 275 },
    { title: "Address", field: "address" },
    { title: "Phone", field: "phone" },
    { title: "Email", field: "email" },
    { title: "Country", field: "countryname" },
    {
      title: "Action",
      width: 140,
      formatter: (cell) =>
        safeActionButtons(cell.getRow().getData(), "accountid"),
    },
  ];
}

function getLookupColumns() {
  return [
    { title: "ID", field: "lookupid", visible: false },
    { title: "Description", field: "lookupdescription" },
    {
      title: "Action",
      width: 140,
      formatter: (cell) =>
        safeActionButtons(cell.getRow().getData(), "lookupid"),
    },
  ];
}

function getTransactionColumns() {
  return [
    { title: "ID", field: "tranid", visible: false },
    { title: "Date", field: "trandate" },
    { title: "Narrative", field: "narrative" },
    { title: "Ref", field: "ref" },
    { title: "Amount", field: "amount" },
    { title: "Account", field: "accountname" },
    {
      title: "Action",
      width: 140,
      formatter: (cell) => safeActionButtons(cell.getRow().getData(), "tranid"),
    },
  ];
}

function getRegistryColumns() {
  return [
    { title: "ID", field: "registryid", visible: false },
    { title: "Tenant", field: "tenantname" },
    { title: "Login", field: "logincode" },
    { title: "DB", field: "dbtype" },
    { title: "Expiry", field: "expirydate" },
    {
      title: "Status",
      field: "status",
      formatter: (cell) => (cell.getValue() == 1 ? "Active" : "Inactive"),
    },
    {
      title: "Action",
      width: 140,
      formatter: (cell) =>
        safeActionButtons(cell.getRow().getData(), "registryid"),
    },
  ];
}

// ================= EVENTS =================
document.addEventListener("DOMContentLoaded", function () {
  initializeCurrentPageTable();

  const input = document.getElementById("filterValue");
  if (input) input.addEventListener("keyup", applyFilter);

  const field = document.getElementById("filterField");
  if (field) {
    field.addEventListener("change", () => {
      clearFilter();
      updateFilterInputType();
    });

    setTimeout(() => {
      updateFilterInputType();
    }, 100);
  }
});

// ================= DB TOGGLE =================
function toggleDbFields() {
  const type = document.getElementById("dbtype")?.value;

  if (!type) return;

  document.querySelectorAll(".mysql").forEach((el) => {
    el.style.display = type === "mysql" ? "block" : "none";
  });

  document.querySelectorAll(".sqlite").forEach((el) => {
    el.style.display = type === "sqlite" ? "block" : "none";
  });
}
