<h2 class="mb-4">🏢 Registry Management</h2>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

    <!-- FILTER -->
    <div class="d-flex align-items-center gap-2">

        <select id="filterField" class="form-select form-select-sm">
            <option value="tenantname">Tenant</option>
            <option value="logincode">Login Code</option>
            <option value="dbtype">DB Type</option>
            <option value="status">Status</option>
        </select>

        <select id="filterType" class="form-select form-select-sm">
            <option value="like">Contains</option>
            <option value="=">Equals</option>
        </select>

        <input id="filterValue" class="form-control form-control-sm" placeholder="Value">

        <button onclick="applyFilter()" class="btn btn-sm btn-primary" accesskey="R">Filte<u>r</u></button>
        <button onclick="clearFilter()" class="btn btn-sm btn-secondary" accesskey="L">C<u>l</u>ear</button>

    </div>

    <!-- ACTIONS -->
    <div class="d-flex gap-2">
        <button onclick="showAddModal()" class="btn btn-success btn-sm" accesskey="A">
            <i class="bi bi-plus-circle"></i> <u>A</u>dd
        </button>

        <div class="dropdown">
            <button class="btn btn-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown" accesskey="X">
                E<u>x</u>port
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" onclick="tableInstance.print()">🖨 Print</a></li>
                <li><a class="dropdown-item" onclick="tableInstance.download('xlsx', 'registry.xlsx')">🎫 Excel</a></li>
                <li><a class="dropdown-item" onclick="tableInstance.download('csv', 'registry.csv')">🎟 CSV</a></li>
                <li><a class="dropdown-item" onclick="tableInstance.download('json', 'registry.json')">📚 JSON</a></li>
                <li><a class="dropdown-item" onclick="tableInstance.copyToClipboard('active')">📔 Copy</a></li>
            </ul>
        </div>
    </div>

</div>

<div id="tbl"></div>

<div class="modal fade" id="dataModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
<div class="modal-dialog modal-lg">
<div class="modal-content needs-validation" novalidate>

<div class="modal-header">
    <h5 class="modal-title" id="modalTitle">Add Registry</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<form id="dataForm">
<div class="row g-3">

<div class="col-md-6">
<label class="form-label">Tenant *</label>
<input type="text" class="form-control" id="tenantname" name="tenantname" required data-autofocus>
</div>

<div class="col-md-6">
<label class="form-label">Login Code *</label>
<input type="text" class="form-control" id="logincode" name="logincode" required>
</div>

<div class="col-md-6">
<label class="form-label">DB Type *</label>
<select class="form-select" id="dbtype" name="dbtype" required onchange="toggleDbFields()">
<option value="mysql">MySQL</option>
<option value="sqlite">SQLite</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Expiry *</label>
<input type="date" class="form-control" id="expirydate" name="expirydate" required>
</div>

<!-- MYSQL -->
<div class="col-md-6 mysql">
<label>Host</label>
<input class="form-control" id="dbhost" name="dbhost">
</div>

<div class="col-md-3 mysql">
<label>Port</label>
<input class="form-control" id="dbport" name="dbport">
</div>

<div class="col-md-3 mysql">
<label>DB Name</label>
<input class="form-control" id="dbname" name="dbname">
</div>

<div class="col-md-6 mysql">
<label>User</label>
<input class="form-control" id="dbuser" name="dbuser">
</div>

<div class="col-md-6 mysql">
<label>Password</label>
<input class="form-control" id="dbpassword" name="dbpassword">
</div>

<!-- SQLITE -->
<div class="col-md-12 sqlite">
<label>DB Path</label>
<input class="form-control" id="dbpath" name="dbpath">
</div>

<div class="col-md-3">
<label>Status</label>
<select class="form-select" id="status" name="status">
<option value="1">Active</option>
<option value="0">Inactive</option>
</select>
</div>

<div class="col-md-3">
<label>Max Users</label>
<input type="number" class="form-control" id="maxusers" name="maxusers">
</div>

</div>
</form>
</div>

<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal" accesskey="C"><u>C</u>ancel</button>
<button type="button" onclick="saveRecord()" class="btn btn-primary" accesskey="S"><u>S</u>ave</button>
</div>

</div>
</div>
</div>