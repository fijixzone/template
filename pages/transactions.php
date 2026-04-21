<?php 
// pages/transactions.php
?>

<h2 class="mb-4">💰 Transaction Management</h2>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

    <!-- LEFT: FILTER -->
    <div class="d-flex align-items-center gap-2">

        <select id="filterField" class="form-select form-select-sm">
            <option value="trandate">Date</option>
            <option value="accountname">Account</option>            
            <option value="narrative">Narrative</option>
            <option value="amount">Amount</option>
            
        </select>

        <select id="filterType" class="form-select form-select-sm">
            <option value="like" selected>Contains</option>
            <option value="=">Equals</option>
            <option value="!=">Not Equal</option>
            <option value=">">Greater Than</option>
            <option value=">=">Greater Than or Equal</option>
            <option value="<">Less Than</option>
            <option value="<=">Less Than or Equal</option>
        </select>

        <input id="filterValue" type="text" class="form-control form-control-sm" placeholder="Value">

        <button onclick="applyFilter()" class="btn btn-sm btn-primary" accesskey="R">Filte<u>r</u></button>
        <button onclick="clearFilter()" class="btn btn-sm btn-secondary" accesskey="L">C<u>l</u>ear</button>
    </div>

    <!-- RIGHT: ACTION BUTTONS -->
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
                <i><a class="dropdown-item" onclick="tableInstance.download('pdf', 'lookups.pdf')">🧧 PDF</a></i>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" onclick="tableInstance.download('xlsx', 'lookups.xlsx')">🎫 Excel<a></li>
                <li><a class="dropdown-item" onclick="tableInstance.download('csv', 'lookups.csv')">🎟 CSV</a></li>                
                <li><a class="dropdown-item" onclick="tableInstance.download('html', 'lookups.html')">🀄 HTML</a></li>
                <li><a class="dropdown-item" onclick="tableInstance.download('json', 'lookups.json')">📚 JSON</a></li>
                <li><a class="dropdown-item" onclick="tableInstance.copyToClipboard('active')">📔 Copy</a></li>
            </ul>
        </div>
    </div>

</div>

<div id="tbl" class="thead-dark"></div>

<!-- Modal -->
<div class="modal fade" id="dataModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content needs-validation" novalidate>
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Transaction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="dataForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="trandate" name="trandate" required maxlength="60" data-autofocus>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Amount <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="amount" name="amount" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Narrative</label>
                            <textarea class="form-control" id="narrative" name="narrative" rows="2"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Reference</label>
                            <input type="text" class="form-control" id="ref" name="ref">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Account <span class="text-danger">*</span></label>
                            <select class="form-select" id="accountid" name="accountid" required></select>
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