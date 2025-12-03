@extends('layouts.app')

@section('title', 'Account')
@section('page-title', 'Account Management')

@section('content')
<style>
    :root {
        --dashboard-bg: #f5f5f5;
        --card-bg: #ffffff;
        --text-primary: #333333;
        --text-secondary: #666666;
        --text-tertiary: #999999;
        --border-color: #e0e0e0;
        --shadow: rgba(0,0,0,0.1);
        --hover-bg: #f8f9fa;
        --input-bg: #ffffff;
    }
    
    [data-theme="dark"] {
        --dashboard-bg: #1a1a1a;
        --card-bg: #2d2d2d;
        --text-primary: #ffffff;
        --text-secondary: #cccccc;
        --text-tertiary: #999999;
        --border-color: #404040;
        --shadow: rgba(0,0,0,0.3);
        --hover-bg: #353535;
        --input-bg: #252525;
    }
    
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    .header-content h1 {
        color: var(--text-primary);
        font-size: 28px;
        margin-bottom: 5px;
        transition: color 0.3s;
    }
    .header-content p {
        color: var(--text-secondary);
        font-size: 14px;
        transition: color 0.3s;
    }
    .header-actions {
        display: flex;
        gap: 10px;
    }
    .btn-export {
        background: var(--card-bg);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
    }
    .btn-export:hover {
        background: var(--hover-bg);
        border-color: #667eea;
    }
    .btn-add {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: transform 0.2s;
    }
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    .summary-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    .summary-card {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px var(--shadow);
        transition: background-color 0.3s;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .summary-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .summary-icon.total { background: #e3f2fd; }
    .summary-icon.pending { background: #fff3e0; }
    .summary-icon.approved { background: #e8f5e9; }
    .summary-icon.paid { background: #e8f5e9; }
    .summary-icon.repaid { background: #e8f5e9; }
    .summary-icon.active { background: #e3f2fd; }
    [data-theme="dark"] .summary-icon.total { background: rgba(33, 150, 243, 0.2); }
    [data-theme="dark"] .summary-icon.pending { background: rgba(255, 152, 0, 0.2); }
    [data-theme="dark"] .summary-icon.approved { background: rgba(76, 175, 80, 0.2); }
    [data-theme="dark"] .summary-icon.paid { background: rgba(76, 175, 80, 0.2); }
    [data-theme="dark"] .summary-icon.repaid { background: rgba(76, 175, 80, 0.2); }
    [data-theme="dark"] .summary-icon.active { background: rgba(33, 150, 243, 0.2); }
    .summary-content h3 {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        transition: color 0.3s;
    }
    .summary-content p {
        font-size: 12px;
        color: var(--text-secondary);
        margin: 0;
        transition: color 0.3s;
    }
    .filters-section {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px var(--shadow);
        transition: background-color 0.3s;
        margin-bottom: 30px;
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: end;
    }
    .filter-group {
        flex: 1;
        min-width: 150px;
    }
    .filter-group label {
        display: block;
        margin-bottom: 8px;
        color: var(--text-primary);
        font-size: 12px;
        font-weight: 500;
        transition: color 0.3s;
    }
    .filter-group input,
    .filter-group select {
        width: 100%;
        padding: 10px;
        border: 1px solid var(--border-color);
        background: var(--input-bg);
        color: var(--text-primary);
        border-radius: 6px;
        font-size: 14px;
    }
    .btn-filter {
        background: #28a745;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }
    .btn-filter:hover {
        background: #218838;
    }
    .filters-section .filter-group input:focus,
    .filters-section .filter-group select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    .filter-active {
        border-color: #667eea !important;
        background: rgba(102, 126, 234, 0.1) !important;
    }
    .table-container {
        background: var(--card-bg);
        border-radius: 10px;
        box-shadow: 0 2px 10px var(--shadow);
        transition: background-color 0.3s;
        overflow: hidden;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    thead {
        background: var(--hover-bg);
    }
    th {
        padding: 15px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid var(--border-color);
        transition: all 0.3s;
    }
    td {
        padding: 15px;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
        color: var(--text-primary);
        transition: color 0.3s;
    }
    tbody tr:hover {
        background: var(--hover-bg);
    }
    .badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .badge-status-pending { background: #fff3e0; color: #f57c00; }
    .badge-status-approved { background: #e8f5e9; color: #2e7d32; }
    .badge-status-rejected { background: #ffebee; color: #c62828; }
    .badge-status-paid { background: #e8f5e9; color: #2e7d32; }
    .badge-status-repaid { background: #e8f5e9; color: #2e7d32; }
    .badge-status-overdue { background: #ffebee; color: #c62828; }
    .badge-status-active { background: #e3f2fd; color: #1976d2; }
    .badge-status-refunded { background: #e8f5e9; color: #2e7d32; }
    [data-theme="dark"] .badge-status-pending { background: rgba(255, 152, 0, 0.3); color: #ffb74d; }
    [data-theme="dark"] .badge-status-approved { background: rgba(76, 175, 80, 0.3); color: #81c784; }
    [data-theme="dark"] .badge-status-rejected { background: rgba(244, 67, 54, 0.3); color: #e57373; }
    [data-theme="dark"] .badge-status-paid { background: rgba(76, 175, 80, 0.3); color: #81c784; }
    [data-theme="dark"] .badge-status-repaid { background: rgba(76, 175, 80, 0.3); color: #81c784; }
    [data-theme="dark"] .badge-status-overdue { background: rgba(244, 67, 54, 0.3); color: #e57373; }
    [data-theme="dark"] .badge-status-active { background: rgba(33, 150, 243, 0.3); color: #64b5f6; }
    [data-theme="dark"] .badge-status-refunded { background: rgba(76, 175, 80, 0.3); color: #81c784; }
    .actions {
        display: flex;
        gap: 10px;
    }
    .action-link {
        color: #667eea;
        text-decoration: none;
        font-size: 13px;
        cursor: pointer;
    }
    .action-link:hover {
        text-decoration: underline;
    }
    .action-link.delete {
        color: #e74c3c;
    }
    .dashboard-section {
        display: none;
    }
    .dashboard-section.active {
        display: block;
    }
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 260px;
        width: calc(100% - 260px);
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }
    .modal.active {
        display: flex;
    }
    .modal-content {
        background: var(--dashboard-bg);
        border-radius: 0;
        padding: 0;
        width: 100%;
        height: 100%;
        max-width: 100%;
        max-height: 100%;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: background-color 0.3s;
    }
    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 20px 30px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .modal-header h2 {
        margin: 0;
        font-size: 20px;
    }
    .modal-close {
        background: rgba(255,255,255,0.2);
        border: none;
        color: white;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .modal-body {
        flex: 1;
        padding: 30px;
        overflow-y: auto;
    }
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        color: var(--text-primary);
        font-weight: 500;
        margin-bottom: 8px;
        font-size: 14px;
        transition: color 0.3s;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.3s;
        background: var(--input-bg);
        color: var(--text-primary);
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }
    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 2px solid var(--border-color);
    }
    .btn-save {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-cancel {
        background: var(--card-bg);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
        padding: 12px 30px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
    }
    /* View Popup */
    .view-popup-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 2000;
        align-items: center;
        justify-content: center;
    }
    .view-popup-overlay.active {
        display: flex;
    }
    .view-popup {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 0;
        width: 90%;
        max-width: 700px;
        max-height: 85vh;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        display: flex;
        flex-direction: column;
        transition: background-color 0.3s;
    }
    .view-popup-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 20px 30px;
        color: white;
        font-size: 20px;
        font-weight: 600;
    }
    .view-popup-content {
        padding: 30px;
        overflow-y: auto;
        flex: 1;
        background: var(--card-bg);
        color: var(--text-primary);
        transition: all 0.3s;
    }
    .view-popup-table {
        width: 100%;
        border-collapse: collapse;
    }
    .view-popup-table tr {
        border-bottom: 1px solid var(--border-color);
    }
    .view-popup-table td {
        padding: 15px 10px;
        vertical-align: top;
    }
    .view-popup-table td:first-child {
        width: 200px;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        font-size: 12px;
        transition: color 0.3s;
    }
    .view-popup-table td:last-child {
        color: var(--text-primary);
        font-size: 14px;
        transition: color 0.3s;
    }
    .view-popup-actions {
        padding: 20px 30px;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
        background: var(--card-bg);
        transition: background-color 0.3s;
    }
    .btn-popup-ok {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 12px 40px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
    }
    /* Confirmation Popup */
    .confirm-popup-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 2000;
        align-items: center;
        justify-content: center;
    }
    .confirm-popup-overlay.active {
        display: flex;
    }
    .confirm-popup {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 0;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        transition: background-color 0.3s;
    }
    .confirm-popup-header {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        padding: 20px 30px;
        color: white;
        font-size: 18px;
        font-weight: 600;
    }
    .confirm-popup-content {
        padding: 30px;
        color: var(--text-primary);
        font-size: 14px;
        transition: color 0.3s;
    }
    .confirm-popup-actions {
        padding: 20px 30px;
        background: var(--hover-bg);
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        transition: background-color 0.3s;
    }
    .btn-confirm {
        background: #e74c3c;
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
    }
    .btn-cancel-popup {
        background: var(--card-bg);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
        padding: 10px 25px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
    }
    @media (max-width: 768px) {
        .modal {
            left: 0;
            width: 100%;
        }
    }
</style>

<!-- Advance Dashboard -->
<div class="dashboard-section active" id="advance-dashboard">
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Advance Management</h1>
            <p>Manage employee advance payments and tracking</p>
        </div>
        <div class="header-actions">
            <button class="btn-export" onclick="exportToExcel('advance')">
                <span>📊</span>
                <span>Export to Excel</span>
            </button>
            <button class="btn-add" onclick="openModal('advance')">
                <span>+</span>
                <span>Add New Advance</span>
            </button>
        </div>
    </div>

    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon total">💵</div>
            <div class="summary-content">
                <h3 id="advance-totalCount">0</h3>
                <p>Total Advances</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon pending">⏳</div>
            <div class="summary-content">
                <h3 id="advance-pendingCount">0</h3>
                <p>Pending</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon approved">✅</div>
            <div class="summary-content">
                <h3 id="advance-approvedCount">0</h3>
                <p>Approved</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon repaid">💰</div>
            <div class="summary-content">
                <h3 id="advance-repaidCount">0</h3>
                <p>Repaid</p>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filter-group">
            <label>Search</label>
            <input type="text" id="advance-searchInput" placeholder="Search advances...">
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select id="advance-statusFilter">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
                <option value="repaid">Repaid</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Repayment Method</label>
            <select id="advance-repaymentFilter">
                <option value="">All Methods</option>
                <option value="salary-deduction">Salary Deduction</option>
                <option value="lump-sum">Lump Sum</option>
                <option value="installments">Installments</option>
            </select>
        </div>
        <button class="btn-filter" onclick="applyFilters('advance')">Filter</button>
        <button class="btn-filter btn-clear" onclick="clearFilters('advance')">Clear</button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>EMPLOYEE</th>
                    <th>EMPLOYEE ID</th>
                    <th>AMOUNT</th>
                    <th>DATE</th>
                    <th>REPAYMENT METHOD</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody id="advance-tableBody">
                <!-- Table rows will be populated by JavaScript -->
            </tbody>
        </table>
    </div>
</div>

<!-- Loan Dashboard -->
<div class="dashboard-section" id="loan-dashboard">
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Loan Management</h1>
            <p>Manage employee loan applications and approvals</p>
        </div>
        <div class="header-actions">
            <button class="btn-export" onclick="exportToExcel('loan')">
                <span>📊</span>
                <span>Export to Excel</span>
            </button>
            <button class="btn-add" onclick="openModal('loan')">
                <span>+</span>
                <span>Add New Loan</span>
            </button>
        </div>
    </div>

    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon total">🏦</div>
            <div class="summary-content">
                <h3 id="loan-totalCount">0</h3>
                <p>Total Loans</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon pending">⏳</div>
            <div class="summary-content">
                <h3 id="loan-pendingCount">0</h3>
                <p>Pending</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon approved">✅</div>
            <div class="summary-content">
                <h3 id="loan-approvedCount">0</h3>
                <p>Approved</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon active">💳</div>
            <div class="summary-content">
                <h3 id="loan-activeCount">0</h3>
                <p>Active</p>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filter-group">
            <label>Search</label>
            <input type="text" id="loan-searchInput" placeholder="Search loans...">
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select id="loan-statusFilter">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
                <option value="disbursed">Disbursed</option>
                <option value="closed">Closed</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Loan Type</label>
            <select id="loan-typeFilter">
                <option value="">All Types</option>
                <option value="personal">Personal</option>
                <option value="emergency">Emergency</option>
                <option value="medical">Medical</option>
                <option value="education">Education</option>
            </select>
        </div>
        <button class="btn-filter" onclick="applyFilters('loan')">Filter</button>
        <button class="btn-filter btn-clear" onclick="clearFilters('loan')">Clear</button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>APPLICATION NO</th>
                    <th>EMPLOYEE</th>
                    <th>LOAN TYPE</th>
                    <th>AMOUNT</th>
                    <th>TENURE</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody id="loan-tableBody">
                <!-- Table rows will be populated by JavaScript -->
            </tbody>
        </table>
    </div>
</div>

<!-- Loan Installment Dashboard -->
<div class="dashboard-section" id="loan-installment-dashboard">
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Loan Installment Management</h1>
            <p>Track and manage loan installment payments</p>
        </div>
        <div class="header-actions">
            <button class="btn-export" onclick="exportToExcel('loan-installment')">
                <span>📊</span>
                <span>Export to Excel</span>
            </button>
            <button class="btn-add" onclick="openModal('loan-installment')">
                <span>+</span>
                <span>Add New Installment</span>
            </button>
        </div>
    </div>

    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon total">📅</div>
            <div class="summary-content">
                <h3 id="installment-totalCount">0</h3>
                <p>Total Installments</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon pending">⏳</div>
            <div class="summary-content">
                <h3 id="installment-pendingCount">0</h3>
                <p>Pending</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon paid">✅</div>
            <div class="summary-content">
                <h3 id="installment-paidCount">0</h3>
                <p>Paid</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon pending">⚠️</div>
            <div class="summary-content">
                <h3 id="installment-overdueCount">0</h3>
                <p>Overdue</p>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filter-group">
            <label>Search</label>
            <input type="text" id="installment-searchInput" placeholder="Search installments...">
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select id="installment-statusFilter">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="paid">Paid</option>
                <option value="overdue">Overdue</option>
                <option value="partial">Partial</option>
            </select>
        </div>
        <button class="btn-filter" onclick="applyFilters('loan-installment')">Filter</button>
        <button class="btn-filter btn-clear" onclick="clearFilters('loan-installment')">Clear</button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>LOAN NO</th>
                    <th>EMPLOYEE</th>
                    <th>INSTALLMENT NO</th>
                    <th>AMOUNT</th>
                    <th>DUE DATE</th>
                    <th>PAYMENT DATE</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody id="installment-tableBody">
                <!-- Table rows will be populated by JavaScript -->
            </tbody>
        </table>
    </div>
</div>

<!-- Room Deposit Dashboard -->
<div class="dashboard-section" id="room-deposit-dashboard">
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Room Deposit Management</h1>
            <p>Manage employee room deposits and refunds</p>
        </div>
        <div class="header-actions">
            <button class="btn-export" onclick="exportToExcel('room-deposit')">
                <span>📊</span>
                <span>Export to Excel</span>
            </button>
            <button class="btn-add" onclick="openModal('room-deposit')">
                <span>+</span>
                <span>Add New Deposit</span>
            </button>
        </div>
    </div>

    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon total">🏠</div>
            <div class="summary-content">
                <h3 id="deposit-totalCount">0</h3>
                <p>Total Deposits</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon active">🔑</div>
            <div class="summary-content">
                <h3 id="deposit-activeCount">0</h3>
                <p>Active</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon refunded">💰</div>
            <div class="summary-content">
                <h3 id="deposit-refundedCount">0</h3>
                <p>Refunded</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon pending">⚠️</div>
            <div class="summary-content">
                <h3 id="deposit-forfeitedCount">0</h3>
                <p>Forfeited</p>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filter-group">
            <label>Search</label>
            <input type="text" id="deposit-searchInput" placeholder="Search deposits...">
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select id="deposit-statusFilter">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="refunded">Refunded</option>
                <option value="forfeited">Forfeited</option>
            </select>
        </div>
        <button class="btn-filter" onclick="applyFilters('room-deposit')">Filter</button>
        <button class="btn-filter btn-clear" onclick="clearFilters('room-deposit')">Clear</button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>EMPLOYEE</th>
                    <th>EMPLOYEE ID</th>
                    <th>ROOM NUMBER</th>
                    <th>DEPOSIT AMOUNT</th>
                    <th>DEPOSIT DATE</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody id="deposit-tableBody">
                <!-- Table rows will be populated by JavaScript -->
            </tbody>
        </table>
    </div>
</div>

<!-- Deployment Cost Dashboard -->
<div class="dashboard-section" id="deployment-cost-dashboard">
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Deployment Cost & Site Expenses</h1>
            <p>Track deployment costs and site-related expenses</p>
        </div>
        <div class="header-actions">
            <button class="btn-export" onclick="exportToExcel('deployment-cost')">
                <span>📊</span>
                <span>Export to Excel</span>
            </button>
            <button class="btn-add" onclick="openModal('deployment-cost')">
                <span>+</span>
                <span>Add New Expense</span>
            </button>
        </div>
    </div>

    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon total">🚚</div>
            <div class="summary-content">
                <h3 id="expense-totalCount">0</h3>
                <p>Total Expenses</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon pending">⏳</div>
            <div class="summary-content">
                <h3 id="expense-pendingCount">0</h3>
                <p>Pending</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon paid">✅</div>
            <div class="summary-content">
                <h3 id="expense-paidCount">0</h3>
                <p>Paid</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon total">💰</div>
            <div class="summary-content">
                <h3 id="expense-totalAmount">₹0</h3>
                <p>Total Amount</p>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filter-group">
            <label>Search</label>
            <input type="text" id="expense-searchInput" placeholder="Search expenses...">
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select id="expense-statusFilter">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="paid">Paid</option>
                <option value="partial">Partial</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Expense Type</label>
            <select id="expense-typeFilter">
                <option value="">All Types</option>
                <option value="deployment">Deployment</option>
                <option value="transportation">Transportation</option>
                <option value="equipment">Equipment</option>
                <option value="maintenance">Maintenance</option>
            </select>
        </div>
        <button class="btn-filter" onclick="applyFilters('deployment-cost')">Filter</button>
        <button class="btn-filter btn-clear" onclick="clearFilters('deployment-cost')">Clear</button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SITE NAME</th>
                    <th>EXPENSE TYPE</th>
                    <th>AMOUNT</th>
                    <th>DATE</th>
                    <th>PAYMENT STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody id="expense-tableBody">
                <!-- Table rows will be populated by JavaScript -->
            </tbody>
        </table>
    </div>
</div>

<!-- Uniform Issue Dashboard -->
<div class="dashboard-section" id="uniform-issue-dashboard">
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Uniform Issue Management</h1>
            <p>Track uniform distribution to employees</p>
        </div>
        <div class="header-actions">
            <button class="btn-export" onclick="exportToExcel('uniform-issue')">
                <span>📊</span>
                <span>Export to Excel</span>
            </button>
            <button class="btn-add" onclick="openModal('uniform-issue')">
                <span>+</span>
                <span>Issue Uniform</span>
            </button>
        </div>
    </div>

    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon total">👔</div>
            <div class="summary-content">
                <h3 id="uniform-totalCount">0</h3>
                <p>Total Issues</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon active">🆕</div>
            <div class="summary-content">
                <h3 id="uniform-newCount">0</h3>
                <p>New</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon active">🔄</div>
            <div class="summary-content">
                <h3 id="uniform-replacementCount">0</h3>
                <p>Replacements</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon total">💰</div>
            <div class="summary-content">
                <h3 id="uniform-totalCost">₹0</h3>
                <p>Total Cost</p>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filter-group">
            <label>Search</label>
            <input type="text" id="uniform-searchInput" placeholder="Search uniforms...">
        </div>
        <div class="filter-group">
            <label>Uniform Type</label>
            <select id="uniform-typeFilter">
                <option value="">All Types</option>
                <option value="shirt">Shirt</option>
                <option value="pant">Pant</option>
                <option value="full-set">Full Set</option>
                <option value="jacket">Jacket</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Condition</label>
            <select id="uniform-conditionFilter">
                <option value="">All Conditions</option>
                <option value="new">New</option>
                <option value="used">Used</option>
                <option value="replacement">Replacement</option>
            </select>
        </div>
        <button class="btn-filter" onclick="applyFilters('uniform-issue')">Filter</button>
        <button class="btn-filter btn-clear" onclick="clearFilters('uniform-issue')">Clear</button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>EMPLOYEE</th>
                    <th>EMPLOYEE ID</th>
                    <th>UNIFORM TYPE</th>
                    <th>SIZE</th>
                    <th>QUANTITY</th>
                    <th>TOTAL COST</th>
                    <th>ISSUE DATE</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody id="uniform-tableBody">
                <!-- Table rows will be populated by JavaScript -->
            </tbody>
        </table>
    </div>
</div>

<!-- Penalty Reason Dashboard -->
<div class="dashboard-section" id="penalty-reason-dashboard">
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Penalty Reason Management</h1>
            <p>Record and manage employee penalties and deductions</p>
        </div>
        <div class="header-actions">
            <button class="btn-export" onclick="exportToExcel('penalty-reason')">
                <span>📊</span>
                <span>Export to Excel</span>
            </button>
            <button class="btn-add" onclick="openModal('penalty-reason')">
                <span>+</span>
                <span>Add New Penalty</span>
            </button>
        </div>
    </div>

    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon total">⚠️</div>
            <div class="summary-content">
                <h3 id="penalty-totalCount">0</h3>
                <p>Total Penalties</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon pending">⏳</div>
            <div class="summary-content">
                <h3 id="penalty-pendingCount">0</h3>
                <p>Pending</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon approved">✅</div>
            <div class="summary-content">
                <h3 id="penalty-approvedCount">0</h3>
                <p>Approved</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon paid">💰</div>
            <div class="summary-content">
                <h3 id="penalty-deductedCount">0</h3>
                <p>Deducted</p>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filter-group">
            <label>Search</label>
            <input type="text" id="penalty-searchInput" placeholder="Search penalties...">
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select id="penalty-statusFilter">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
                <option value="deducted">Deducted</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Penalty Type</label>
            <select id="penalty-typeFilter">
                <option value="">All Types</option>
                <option value="late-arrival">Late Arrival</option>
                <option value="early-departure">Early Departure</option>
                <option value="absent">Absent</option>
                <option value="misconduct">Misconduct</option>
            </select>
        </div>
        <button class="btn-filter" onclick="applyFilters('penalty-reason')">Filter</button>
        <button class="btn-filter btn-clear" onclick="clearFilters('penalty-reason')">Clear</button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>EMPLOYEE</th>
                    <th>EMPLOYEE ID</th>
                    <th>PENALTY TYPE</th>
                    <th>AMOUNT</th>
                    <th>PENALTY DATE</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody id="penalty-tableBody">
                <!-- Table rows will be populated by JavaScript -->
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div id="accountModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Add New Record</h2>
            <button class="modal-close" onclick="closeModal()">×</button>
        </div>
        <div class="modal-body" id="modalBody">
            <!-- Forms will be dynamically inserted here -->
        </div>
    </div>
</div>

<!-- View Popup -->
<div id="viewPopup" class="view-popup-overlay">
    <div class="view-popup">
        <div class="view-popup-header">Record Details</div>
        <div class="view-popup-content" id="viewPopupContent"></div>
        <div class="view-popup-actions">
            <button class="btn-popup-ok" onclick="closeViewPopup()">OK</button>
        </div>
    </div>
</div>

<!-- Confirmation Popup -->
<div id="confirmPopup" class="confirm-popup-overlay">
    <div class="confirm-popup">
        <div class="confirm-popup-header">Confirm Delete</div>
        <div class="confirm-popup-content" id="confirmPopupContent"></div>
        <div class="confirm-popup-actions">
            <button class="btn-confirm" onclick="confirmDelete()">Delete</button>
            <button class="btn-cancel-popup" onclick="closeConfirmPopup()">Cancel</button>
        </div>
    </div>
</div>

<script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>
<script>
// Global variables
let currentSection = 'advance';
let editingId = null;
let deleteId = null;
let deleteSection = null;

// Data storage - using localStorage
const dataKeys = {
    'advance': 'account_advances',
    'loan': 'account_loans',
    'loan-installment': 'account_loan_installments',
    'room-deposit': 'account_room_deposits',
    'deployment-cost': 'account_deployment_costs',
    'uniform-issue': 'account_uniform_issues',
    'penalty-reason': 'account_penalty_reasons'
};

// Initialize data
const dataStores = {};
Object.keys(dataKeys).forEach(key => {
    dataStores[key] = JSON.parse(localStorage.getItem(dataKeys[key]) || '[]');
    // Initialize with sample data if empty
    if (dataStores[key].length === 0) {
        const sampleData = getSampleData(key);
        if (sampleData && sampleData.length > 0) {
            localStorage.setItem(dataKeys[key], JSON.stringify(sampleData));
            dataStores[key] = sampleData;
        }
    }
});

// Function to get sample data for each section
function getSampleData(section) {
    const samples = {
        'advance': [
            {
                id: 1,
                employee_id: 'EMP001',
                employee_name: 'Rajesh Kumar',
                advance_amount: '10000',
                advance_date: '2025-01-10',
                purpose: 'Medical emergency expenses',
                repayment_method: 'salary-deduction',
                installments: '6',
                monthly_deduction: '2000',
                status: 'approved',
                remarks: 'Approved for medical treatment',
                created_at: new Date().toISOString()
            },
            {
                id: 2,
                employee_id: 'EMP002',
                employee_name: 'Priya Sharma',
                advance_amount: '5000',
                advance_date: '2025-01-15',
                purpose: 'Family emergency',
                repayment_method: 'lump-sum',
                installments: '',
                monthly_deduction: '',
                status: 'pending',
                remarks: 'Under review',
                created_at: new Date().toISOString()
            },
            {
                id: 3,
                employee_id: 'EMP003',
                employee_name: 'Amit Singh',
                advance_amount: '15000',
                advance_date: '2025-01-20',
                purpose: 'Home repair expenses',
                repayment_method: 'installments',
                installments: '10',
                monthly_deduction: '1500',
                status: 'approved',
                remarks: 'Approved with installment plan',
                created_at: new Date().toISOString()
            }
        ],
        'loan': [
            {
                id: 1,
                loan_application_number: 'LOAN-2025-001',
                employee_id: 'EMP001',
                employee_name: 'Rajesh Kumar',
                loan_amount: '50000',
                loan_type: 'personal',
                application_date: '2025-01-05',
                interest_rate: '12',
                loan_tenure: '12',
                monthly_emi: '4442.44',
                purpose: 'Medical emergency loan',
                status: 'approved',
                approval_date: '2025-01-10',
                disbursement_date: '2025-01-12',
                remarks: 'Loan approved and disbursed',
                created_at: new Date().toISOString()
            },
            {
                id: 2,
                loan_application_number: 'LOAN-2025-002',
                employee_id: 'EMP002',
                employee_name: 'Priya Sharma',
                loan_amount: '30000',
                loan_type: 'emergency',
                application_date: '2025-01-18',
                interest_rate: '10',
                loan_tenure: '6',
                monthly_emi: '5166.67',
                purpose: 'Emergency funds',
                status: 'pending',
                approval_date: '',
                disbursement_date: '',
                remarks: 'Application under review',
                created_at: new Date().toISOString()
            }
        ],
        'loan-installment': [
            {
                id: 1,
                loan_application_number: 'LOAN-2025-001',
                employee_id: 'EMP001',
                employee_name: 'Rajesh Kumar',
                installment_number: '1',
                installment_amount: '4442.44',
                due_date: '2025-02-12',
                payment_date: '2025-02-10',
                principal_amount: '4042.44',
                interest_amount: '400',
                payment_method: 'bank-transfer',
                status: 'paid',
                remarks: 'Payment received on time',
                created_at: new Date().toISOString()
            },
            {
                id: 2,
                loan_application_number: 'LOAN-2025-001',
                employee_id: 'EMP001',
                employee_name: 'Rajesh Kumar',
                installment_number: '2',
                installment_amount: '4442.44',
                due_date: '2025-03-12',
                payment_date: '',
                principal_amount: '',
                interest_amount: '',
                payment_method: '',
                status: 'pending',
                remarks: '',
                created_at: new Date().toISOString()
            }
        ],
        'room-deposit': [
            {
                id: 1,
                employee_id: 'EMP001',
                employee_name: 'Rajesh Kumar',
                deposit_amount: '5000',
                deposit_date: '2024-01-15',
                room_number: '101',
                building_name: 'Block A',
                address: '123 Main Street, Sector 18',
                city: 'Noida',
                state: 'Uttar Pradesh',
                pincode: '201301',
                refund_date: '',
                refund_amount: '',
                status: 'active',
                remarks: 'Security deposit for accommodation',
                created_at: new Date().toISOString()
            },
            {
                id: 2,
                employee_id: 'EMP002',
                employee_name: 'Priya Sharma',
                deposit_amount: '5000',
                deposit_date: '2024-02-01',
                room_number: '102',
                building_name: 'Block A',
                address: '456 Park Avenue',
                city: 'Delhi',
                state: 'Delhi',
                pincode: '110001',
                refund_date: '2024-12-01',
                refund_amount: '5000',
                status: 'refunded',
                remarks: 'Deposit refunded on leaving',
                created_at: new Date().toISOString()
            }
        ],
        'deployment-cost': [
            {
                id: 1,
                site_name: 'TechCorp Main Office',
                site_number: 'TC-001',
                expense_date: '2025-01-20',
                expense_type: 'deployment',
                expense_category: 'one-time',
                amount: '15000',
                vendor_name: 'ABC Suppliers',
                invoice_number: 'INV-2025-001',
                payment_method: 'bank-transfer',
                payment_status: 'paid',
                description: 'Equipment purchase for site security',
                approved_by: 'Manager Name',
                remarks: 'Equipment delivered and installed',
                created_at: new Date().toISOString()
            },
            {
                id: 2,
                site_name: 'Mega Mall',
                site_number: 'MM-001',
                expense_date: '2025-01-25',
                expense_type: 'transportation',
                expense_category: 'recurring',
                amount: '5000',
                vendor_name: 'XYZ Transport',
                invoice_number: 'INV-2025-002',
                payment_method: 'cash',
                payment_status: 'pending',
                description: 'Monthly transportation costs',
                approved_by: '',
                remarks: 'Pending approval',
                created_at: new Date().toISOString()
            }
        ],
        'uniform-issue': [
            {
                id: 1,
                employee_id: 'EMP001',
                employee_name: 'Rajesh Kumar',
                issue_date: '2024-01-15',
                uniform_type: 'full-set',
                size: 'l',
                quantity: '2',
                unit_cost: '1500',
                total_cost: '3000',
                payment_method: 'company-paid',
                condition: 'new',
                remarks: 'Full uniform set issued',
                created_at: new Date().toISOString()
            },
            {
                id: 2,
                employee_id: 'EMP002',
                employee_name: 'Priya Sharma',
                issue_date: '2024-02-01',
                uniform_type: 'shirt',
                size: 'm',
                quantity: '3',
                unit_cost: '800',
                total_cost: '2400',
                payment_method: 'salary-deduction',
                condition: 'new',
                remarks: 'Shirts issued, cost deducted from salary',
                created_at: new Date().toISOString()
            }
        ],
        'penalty-reason': [
            {
                id: 1,
                employee_id: 'EMP001',
                employee_name: 'Rajesh Kumar',
                penalty_date: '2025-01-15',
                penalty_type: 'late-arrival',
                penalty_reason: 'Late arrival, Absence without notice',
                penalty_amount: '500',
                remarks: 'Late arrival by 2 hours',
                created_at: new Date().toISOString()
            },
            {
                id: 2,
                employee_id: 'EMP002',
                employee_name: 'Priya Sharma',
                penalty_date: '2025-01-20',
                penalty_type: 'absence',
                penalty_reason: 'Unauthorized absence',
                penalty_amount: '1000',
                remarks: 'Absent without prior notice',
                created_at: new Date().toISOString()
            }
        ]
    };
    return samples[section] || [];
}

// Date formatting
function formatDate(dateString) {
    if (!dateString || dateString === 'N/A' || dateString === '-' || dateString === '') {
        return 'N/A';
    }
    try {
        if (dateString.includes('-') && dateString.split('-')[0].length <= 2) {
            return dateString;
        }
        const date = new Date(dateString);
        if (isNaN(date.getTime())) {
            return dateString;
        }
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();
        return `${day}-${month}-${year}`;
    } catch (e) {
        return dateString;
    }
}

// Show specific dashboard section
function showSection(sectionName) {
    document.querySelectorAll('.dashboard-section').forEach(s => s.classList.remove('active'));
    const sectionMap = {
        'advance': 'advance-dashboard',
        'loan': 'loan-dashboard',
        'loan-installment': 'loan-installment-dashboard',
        'room-deposit': 'room-deposit-dashboard',
        'deployment-cost': 'deployment-cost-dashboard',
        'uniform-issue': 'uniform-issue-dashboard',
        'penalty-reason': 'penalty-reason-dashboard'
    };
    const dashboardId = sectionMap[sectionName] || 'advance-dashboard';
    const dashboard = document.getElementById(dashboardId);
    if (dashboard) {
        dashboard.classList.add('active');
        currentSection = sectionName;
        updateDashboard(sectionName);
    }
}

// Update dashboard for a section
function updateDashboard(section) {
    updateSummaryCards(section);
    updateTable(section);
}

// Update summary cards
function updateSummaryCards(section) {
    const data = dataStores[section] || [];
    
    // Section-specific summary card updates
    switch(section) {
        case 'advance':
            document.getElementById('advance-totalCount').textContent = data.length;
            document.getElementById('advance-pendingCount').textContent = data.filter(d => d.status === 'pending').length;
            document.getElementById('advance-approvedCount').textContent = data.filter(d => d.status === 'approved').length;
            document.getElementById('advance-repaidCount').textContent = data.filter(d => d.status === 'repaid').length;
            break;
        case 'loan':
            document.getElementById('loan-totalCount').textContent = data.length;
            document.getElementById('loan-pendingCount').textContent = data.filter(d => d.status === 'pending').length;
            document.getElementById('loan-approvedCount').textContent = data.filter(d => d.status === 'approved').length;
            document.getElementById('loan-activeCount').textContent = data.filter(d => d.status === 'disbursed').length;
            break;
        case 'loan-installment':
            document.getElementById('installment-totalCount').textContent = data.length;
            document.getElementById('installment-pendingCount').textContent = data.filter(d => d.status === 'pending').length;
            document.getElementById('installment-paidCount').textContent = data.filter(d => d.status === 'paid').length;
            document.getElementById('installment-overdueCount').textContent = data.filter(d => d.status === 'overdue').length;
            break;
        case 'room-deposit':
            document.getElementById('deposit-totalCount').textContent = data.length;
            document.getElementById('deposit-activeCount').textContent = data.filter(d => d.status === 'active').length;
            document.getElementById('deposit-refundedCount').textContent = data.filter(d => d.status === 'refunded').length;
            document.getElementById('deposit-forfeitedCount').textContent = data.filter(d => d.status === 'forfeited').length;
            break;
        case 'deployment-cost':
            document.getElementById('expense-totalCount').textContent = data.length;
            document.getElementById('expense-pendingCount').textContent = data.filter(d => d.payment_status === 'pending').length;
            document.getElementById('expense-paidCount').textContent = data.filter(d => d.payment_status === 'paid').length;
            const totalAmount = data.reduce((sum, d) => sum + (parseFloat(d.amount) || 0), 0);
            document.getElementById('expense-totalAmount').textContent = `₹${totalAmount.toLocaleString('en-IN')}`;
            break;
        case 'uniform-issue':
            document.getElementById('uniform-totalCount').textContent = data.length;
            document.getElementById('uniform-newCount').textContent = data.filter(d => d.condition === 'new').length;
            document.getElementById('uniform-replacementCount').textContent = data.filter(d => d.condition === 'replacement').length;
            const totalCost = data.reduce((sum, d) => sum + (parseFloat(d.total_cost) || 0), 0);
            document.getElementById('uniform-totalCost').textContent = `₹${totalCost.toLocaleString('en-IN')}`;
            break;
        case 'penalty-reason':
            document.getElementById('penalty-totalCount').textContent = data.length;
            document.getElementById('penalty-pendingCount').textContent = data.filter(d => d.status === 'pending').length;
            document.getElementById('penalty-approvedCount').textContent = data.filter(d => d.status === 'approved').length;
            document.getElementById('penalty-deductedCount').textContent = data.filter(d => d.status === 'deducted').length;
            break;
    }
}

// Update table
function updateTable(section, filteredData = null) {
    const data = filteredData || dataStores[section] || [];
    const tbodyId = section === 'loan-installment' ? 'installment-tableBody' :
                    section === 'room-deposit' ? 'deposit-tableBody' :
                    section === 'deployment-cost' ? 'expense-tableBody' :
                    section === 'uniform-issue' ? 'uniform-tableBody' :
                    section === 'penalty-reason' ? 'penalty-tableBody' :
                    `${section}-tableBody`;
    
    const tbody = document.getElementById(tbodyId);
    if (!tbody) return;
    
    if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="10" class="no-records">No records found</td></tr>';
        return;
    }
    
    // Section-specific table rendering
    let html = '';
    data.forEach(item => {
        switch(section) {
            case 'advance':
                html += `
                    <tr>
                        <td>${item.employee_name || 'N/A'}</td>
                        <td>${item.employee_id || '-'}</td>
                        <td>₹${parseFloat(item.advance_amount || 0).toLocaleString('en-IN')}</td>
                        <td>${formatDate(item.advance_date)}</td>
                        <td>${(item.repayment_method || '-').replace('-', ' ').replace(/\b\w/g, l => l.toUpperCase())}</td>
                        <td><span class="badge badge-status-${item.status || 'pending'}">${(item.status || 'pending').charAt(0).toUpperCase() + (item.status || 'pending').slice(1)}</span></td>
                        <td>
                            <div class="actions">
                                <a class="action-link" onclick="viewRecord('${section}', ${item.id})">View</a>
                                <a class="action-link" onclick="editRecord('${section}', ${item.id})">Edit</a>
                                <a class="action-link delete" onclick="deleteRecord('${section}', ${item.id})">Delete</a>
                            </div>
                        </td>
                    </tr>
                `;
                break;
            case 'loan':
                html += `
                    <tr>
                        <td>${item.loan_application_number || '-'}</td>
                        <td>${item.employee_name || 'N/A'}</td>
                        <td>${(item.loan_type || '-').charAt(0).toUpperCase() + (item.loan_type || '-').slice(1)}</td>
                        <td>₹${parseFloat(item.loan_amount || 0).toLocaleString('en-IN')}</td>
                        <td>${item.loan_tenure || '-'} months</td>
                        <td><span class="badge badge-status-${item.status || 'pending'}">${(item.status || 'pending').charAt(0).toUpperCase() + (item.status || 'pending').slice(1)}</span></td>
                        <td>
                            <div class="actions">
                                <a class="action-link" onclick="viewRecord('${section}', ${item.id})">View</a>
                                <a class="action-link" onclick="editRecord('${section}', ${item.id})">Edit</a>
                                <a class="action-link delete" onclick="deleteRecord('${section}', ${item.id})">Delete</a>
                            </div>
                        </td>
                    </tr>
                `;
                break;
            case 'loan-installment':
                html += `
                    <tr>
                        <td>${item.loan_application_number || '-'}</td>
                        <td>${item.employee_name || 'N/A'}</td>
                        <td>${item.installment_number || '-'}</td>
                        <td>₹${parseFloat(item.installment_amount || 0).toLocaleString('en-IN')}</td>
                        <td>${formatDate(item.due_date)}</td>
                        <td>${formatDate(item.payment_date)}</td>
                        <td><span class="badge badge-status-${item.status || 'pending'}">${(item.status || 'pending').charAt(0).toUpperCase() + (item.status || 'pending').slice(1)}</span></td>
                        <td>
                            <div class="actions">
                                <a class="action-link" onclick="viewRecord('${section}', ${item.id})">View</a>
                                <a class="action-link" onclick="editRecord('${section}', ${item.id})">Edit</a>
                                <a class="action-link delete" onclick="deleteRecord('${section}', ${item.id})">Delete</a>
                            </div>
                        </td>
                    </tr>
                `;
                break;
            case 'room-deposit':
                html += `
                    <tr>
                        <td>${item.employee_name || 'N/A'}</td>
                        <td>${item.employee_id || '-'}</td>
                        <td>${item.room_number || '-'}</td>
                        <td>₹${parseFloat(item.deposit_amount || 0).toLocaleString('en-IN')}</td>
                        <td>${formatDate(item.deposit_date)}</td>
                        <td><span class="badge badge-status-${item.status || 'active'}">${(item.status || 'active').charAt(0).toUpperCase() + (item.status || 'active').slice(1)}</span></td>
                        <td>
                            <div class="actions">
                                <a class="action-link" onclick="viewRecord('${section}', ${item.id})">View</a>
                                <a class="action-link" onclick="editRecord('${section}', ${item.id})">Edit</a>
                                <a class="action-link delete" onclick="deleteRecord('${section}', ${item.id})">Delete</a>
                            </div>
                        </td>
                    </tr>
                `;
                break;
            case 'deployment-cost':
                html += `
                    <tr>
                        <td>${item.site_name || 'N/A'}</td>
                        <td>${(item.expense_type || '-').charAt(0).toUpperCase() + (item.expense_type || '-').slice(1)}</td>
                        <td>₹${parseFloat(item.amount || 0).toLocaleString('en-IN')}</td>
                        <td>${formatDate(item.expense_date)}</td>
                        <td><span class="badge badge-status-${item.payment_status || 'pending'}">${(item.payment_status || 'pending').charAt(0).toUpperCase() + (item.payment_status || 'pending').slice(1)}</span></td>
                        <td>
                            <div class="actions">
                                <a class="action-link" onclick="viewRecord('${section}', ${item.id})">View</a>
                                <a class="action-link" onclick="editRecord('${section}', ${item.id})">Edit</a>
                                <a class="action-link delete" onclick="deleteRecord('${section}', ${item.id})">Delete</a>
                            </div>
                        </td>
                    </tr>
                `;
                break;
            case 'uniform-issue':
                html += `
                    <tr>
                        <td>${item.employee_name || 'N/A'}</td>
                        <td>${item.employee_id || '-'}</td>
                        <td>${(item.uniform_type || '-').charAt(0).toUpperCase() + (item.uniform_type || '-').slice(1)}</td>
                        <td>${(item.size || '-').toUpperCase()}</td>
                        <td>${item.quantity || '-'}</td>
                        <td>₹${parseFloat(item.total_cost || 0).toLocaleString('en-IN')}</td>
                        <td>${formatDate(item.issue_date)}</td>
                        <td>
                            <div class="actions">
                                <a class="action-link" onclick="viewRecord('${section}', ${item.id})">View</a>
                                <a class="action-link" onclick="editRecord('${section}', ${item.id})">Edit</a>
                                <a class="action-link delete" onclick="deleteRecord('${section}', ${item.id})">Delete</a>
                            </div>
                        </td>
                    </tr>
                `;
                break;
            case 'penalty-reason':
                html += `
                    <tr>
                        <td>${item.employee_name || 'N/A'}</td>
                        <td>${item.employee_id || '-'}</td>
                        <td>${(item.penalty_type || '-').replace('-', ' ').replace(/\b\w/g, l => l.toUpperCase())}</td>
                        <td>₹${parseFloat(item.penalty_amount || 0).toLocaleString('en-IN')}</td>
                        <td>${formatDate(item.penalty_date)}</td>
                        <td><span class="badge badge-status-${item.status || 'pending'}">${(item.status || 'pending').charAt(0).toUpperCase() + (item.status || 'pending').slice(1)}</span></td>
                        <td>
                            <div class="actions">
                                <a class="action-link" onclick="viewRecord('${section}', ${item.id})">View</a>
                                <a class="action-link" onclick="editRecord('${section}', ${item.id})">Edit</a>
                                <a class="action-link delete" onclick="deleteRecord('${section}', ${item.id})">Delete</a>
                            </div>
                        </td>
                    </tr>
                `;
                break;
            default:
                html += `<tr><td colspan="10">Table rendering for ${section} not implemented</td></tr>`;
        }
    });
    
    tbody.innerHTML = html;
}

// Initialize theme
document.addEventListener('DOMContentLoaded', function() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const sectionParam = urlParams.get('section');
    const sectionToShow = sectionParam || 'advance';
    showSection(sectionToShow);
});

// Form templates
const formTemplates = {
    'advance': `
        <form id="accountForm" onsubmit="saveRecord(event, 'advance')">
            <div class="form-grid">
                <div class="form-group">
                    <label>Employee ID *</label>
                    <input type="text" name="employee_id" required>
                </div>
                <div class="form-group">
                    <label>Employee Name *</label>
                    <input type="text" name="employee_name" required>
                </div>
                <div class="form-group">
                    <label>Advance Amount (₹) *</label>
                    <input type="number" name="advance_amount" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Advance Date *</label>
                    <input type="date" name="advance_date" required>
                </div>
                <div class="form-group">
                    <label>Purpose *</label>
                    <textarea name="purpose" required></textarea>
                </div>
                <div class="form-group">
                    <label>Repayment Method *</label>
                    <select name="repayment_method" required onchange="toggleInstallmentFields(this.value)">
                        <option value="">Select Method</option>
                        <option value="salary-deduction">Salary Deduction</option>
                        <option value="lump-sum">Lump Sum Payment</option>
                        <option value="installments">Installments</option>
                    </select>
                </div>
                <div class="form-group" id="installmentsGroup" style="display:none;">
                    <label>Number of Installments</label>
                    <input type="number" name="installments" min="1">
                </div>
                <div class="form-group" id="monthlyDeductionGroup" style="display:none;">
                    <label>Monthly Deduction Amount (₹)</label>
                    <input type="number" name="monthly_deduction" min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" required>
                        <option value="">Select Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="repaid">Repaid</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea name="remarks"></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-save">Save</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    `,
    'loan': `
        <form id="accountForm" onsubmit="saveRecord(event, 'loan')">
            <div class="form-grid">
                <div class="form-group">
                    <label>Loan Application Number *</label>
                    <input type="text" name="loan_application_number" required>
                </div>
                <div class="form-group">
                    <label>Employee ID *</label>
                    <input type="text" name="employee_id" required>
                </div>
                <div class="form-group">
                    <label>Employee Name *</label>
                    <input type="text" name="employee_name" required>
                </div>
                <div class="form-group">
                    <label>Loan Amount (₹) *</label>
                    <input type="number" name="loan_amount" min="0" step="0.01" required oninput="calculateLoanEMI()">
                </div>
                <div class="form-group">
                    <label>Loan Type *</label>
                    <select name="loan_type" required>
                        <option value="">Select Loan Type</option>
                        <option value="personal">Personal Loan</option>
                        <option value="emergency">Emergency Loan</option>
                        <option value="medical">Medical Loan</option>
                        <option value="education">Education Loan</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Application Date *</label>
                    <input type="date" name="application_date" required>
                </div>
                <div class="form-group">
                    <label>Interest Rate (%)</label>
                    <input type="number" name="interest_rate" min="0" max="100" step="0.01" oninput="calculateLoanEMI()">
                </div>
                <div class="form-group">
                    <label>Loan Tenure (Months) *</label>
                    <input type="number" name="loan_tenure" min="1" required oninput="calculateLoanEMI()">
                </div>
                <div class="form-group">
                    <label>Monthly EMI (₹)</label>
                    <input type="number" name="monthly_emi" min="0" step="0.01" readonly>
                </div>
                <div class="form-group">
                    <label>Purpose *</label>
                    <textarea name="purpose" required></textarea>
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" required>
                        <option value="">Select Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="disbursed">Disbursed</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Approval Date</label>
                    <input type="date" name="approval_date">
                </div>
                <div class="form-group">
                    <label>Disbursement Date</label>
                    <input type="date" name="disbursement_date">
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea name="remarks"></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-save">Save</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    `,
    'loan-installment': `
        <form id="accountForm" onsubmit="saveRecord(event, 'loan-installment')">
            <div class="form-grid">
                <div class="form-group">
                    <label>Loan Application Number *</label>
                    <input type="text" name="loan_application_number" required>
                </div>
                <div class="form-group">
                    <label>Employee ID *</label>
                    <input type="text" name="employee_id" required>
                </div>
                <div class="form-group">
                    <label>Employee Name *</label>
                    <input type="text" name="employee_name" required>
                </div>
                <div class="form-group">
                    <label>Installment Number *</label>
                    <input type="number" name="installment_number" min="1" required>
                </div>
                <div class="form-group">
                    <label>Installment Amount (₹) *</label>
                    <input type="number" name="installment_amount" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Due Date *</label>
                    <input type="date" name="due_date" required>
                </div>
                <div class="form-group">
                    <label>Payment Date</label>
                    <input type="date" name="payment_date">
                </div>
                <div class="form-group">
                    <label>Principal Amount (₹)</label>
                    <input type="number" name="principal_amount" min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label>Interest Amount (₹)</label>
                    <input type="number" name="interest_amount" min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label>Payment Method</label>
                    <select name="payment_method">
                        <option value="">Select Method</option>
                        <option value="salary-deduction">Salary Deduction</option>
                        <option value="cash">Cash</option>
                        <option value="bank-transfer">Bank Transfer</option>
                        <option value="cheque">Cheque</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" required>
                        <option value="">Select Status</option>
                        <option value="pending">Pending</option>
                        <option value="paid">Paid</option>
                        <option value="overdue">Overdue</option>
                        <option value="partial">Partial</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Penalty Amount (₹)</label>
                    <input type="number" name="penalty_amount" min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea name="remarks"></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-save">Save</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    `,
    'room-deposit': `
        <form id="accountForm" onsubmit="saveRecord(event, 'room-deposit')">
            <div class="form-grid">
                <div class="form-group">
                    <label>Employee ID *</label>
                    <input type="text" name="employee_id" required>
                </div>
                <div class="form-group">
                    <label>Employee Name *</label>
                    <input type="text" name="employee_name" required>
                </div>
                <div class="form-group">
                    <label>Deposit Amount (₹) *</label>
                    <input type="number" name="deposit_amount" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Deposit Date *</label>
                    <input type="date" name="deposit_date" required>
                </div>
                <div class="form-group">
                    <label>Room Number *</label>
                    <input type="text" name="room_number" required>
                </div>
                <div class="form-group">
                    <label>Building/Block Name</label>
                    <input type="text" name="building_name">
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address"></textarea>
                </div>
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city">
                </div>
                <div class="form-group">
                    <label>State</label>
                    <input type="text" name="state">
                </div>
                <div class="form-group">
                    <label>Pincode</label>
                    <input type="text" name="pincode">
                </div>
                <div class="form-group">
                    <label>Refund Date</label>
                    <input type="date" name="refund_date">
                </div>
                <div class="form-group">
                    <label>Refund Amount (₹)</label>
                    <input type="number" name="refund_amount" min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" required>
                        <option value="">Select Status</option>
                        <option value="active">Active</option>
                        <option value="refunded">Refunded</option>
                        <option value="forfeited">Forfeited</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea name="remarks"></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-save">Save</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    `,
    'deployment-cost': `
        <form id="accountForm" onsubmit="saveRecord(event, 'deployment-cost')">
            <div class="form-grid">
                <div class="form-group">
                    <label>Site Name *</label>
                    <input type="text" name="site_name" required>
                </div>
                <div class="form-group">
                    <label>Site Number</label>
                    <input type="text" name="site_number">
                </div>
                <div class="form-group">
                    <label>Expense Date *</label>
                    <input type="date" name="expense_date" required>
                </div>
                <div class="form-group">
                    <label>Expense Type *</label>
                    <select name="expense_type" required>
                        <option value="">Select Type</option>
                        <option value="deployment">Deployment Cost</option>
                        <option value="transportation">Transportation</option>
                        <option value="equipment">Equipment</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="utilities">Utilities</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Expense Category *</label>
                    <select name="expense_category" required>
                        <option value="">Select Category</option>
                        <option value="one-time">One-time</option>
                        <option value="recurring">Recurring</option>
                        <option value="emergency">Emergency</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Amount (₹) *</label>
                    <input type="number" name="amount" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Vendor/Supplier Name</label>
                    <input type="text" name="vendor_name">
                </div>
                <div class="form-group">
                    <label>Invoice Number</label>
                    <input type="text" name="invoice_number">
                </div>
                <div class="form-group">
                    <label>Payment Method *</label>
                    <select name="payment_method" required>
                        <option value="">Select Method</option>
                        <option value="cash">Cash</option>
                        <option value="bank-transfer">Bank Transfer</option>
                        <option value="cheque">Cheque</option>
                        <option value="card">Card</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Payment Status *</label>
                    <select name="payment_status" required>
                        <option value="">Select Status</option>
                        <option value="pending">Pending</option>
                        <option value="paid">Paid</option>
                        <option value="partial">Partial</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="description" required></textarea>
                </div>
                <div class="form-group">
                    <label>Approved By</label>
                    <input type="text" name="approved_by">
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea name="remarks"></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-save">Save</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    `,
    'uniform-issue': `
        <form id="accountForm" onsubmit="saveRecord(event, 'uniform-issue')">
            <div class="form-grid">
                <div class="form-group">
                    <label>Employee ID *</label>
                    <input type="text" name="employee_id" required>
                </div>
                <div class="form-group">
                    <label>Employee Name *</label>
                    <input type="text" name="employee_name" required>
                </div>
                <div class="form-group">
                    <label>Issue Date *</label>
                    <input type="date" name="issue_date" required>
                </div>
                <div class="form-group">
                    <label>Uniform Type *</label>
                    <select name="uniform_type" required>
                        <option value="">Select Type</option>
                        <option value="shirt">Shirt</option>
                        <option value="pant">Pant</option>
                        <option value="full-set">Full Set</option>
                        <option value="jacket">Jacket</option>
                        <option value="cap">Cap</option>
                        <option value="shoes">Shoes</option>
                        <option value="belt">Belt</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Size *</label>
                    <select name="size" required>
                        <option value="">Select Size</option>
                        <option value="xs">XS</option>
                        <option value="s">S</option>
                        <option value="m">M</option>
                        <option value="l">L</option>
                        <option value="xl">XL</option>
                        <option value="xxl">XXL</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Quantity *</label>
                    <input type="number" name="quantity" min="1" required oninput="calculateUniformCost()">
                </div>
                <div class="form-group">
                    <label>Unit Cost (₹)</label>
                    <input type="number" name="unit_cost" min="0" step="0.01" oninput="calculateUniformCost()">
                </div>
                <div class="form-group">
                    <label>Total Cost (₹)</label>
                    <input type="number" name="total_cost" min="0" step="0.01" readonly>
                </div>
                <div class="form-group">
                    <label>Payment Method</label>
                    <select name="payment_method">
                        <option value="">Select Method</option>
                        <option value="company-paid">Company Paid</option>
                        <option value="employee-paid">Employee Paid</option>
                        <option value="salary-deduction">Salary Deduction</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Condition</label>
                    <select name="condition">
                        <option value="">Select Condition</option>
                        <option value="new">New</option>
                        <option value="used">Used</option>
                        <option value="replacement">Replacement</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea name="remarks"></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-save">Save</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    `,
    'penalty-reason': `
        <form id="accountForm" onsubmit="saveRecord(event, 'penalty-reason')">
            <div class="form-grid">
                <div class="form-group">
                    <label>Employee ID *</label>
                    <input type="text" name="employee_id" required>
                </div>
                <div class="form-group">
                    <label>Employee Name *</label>
                    <input type="text" name="employee_name" required>
                </div>
                <div class="form-group">
                    <label>Penalty Date *</label>
                    <input type="date" name="penalty_date" required>
                </div>
                <div class="form-group">
                    <label>Penalty Type *</label>
                    <select name="penalty_type" required>
                        <option value="">Select Type</option>
                        <option value="late-arrival">Late Arrival</option>
                        <option value="early-departure">Early Departure</option>
                        <option value="absent">Absent</option>
                        <option value="misconduct">Misconduct</option>
                        <option value="damage">Damage to Property</option>
                        <option value="violation">Policy Violation</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Penalty Amount (₹) *</label>
                    <input type="number" name="penalty_amount" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Reason *</label>
                    <textarea name="reason" required></textarea>
                </div>
                <div class="form-group">
                    <label>Incident Date</label>
                    <input type="date" name="incident_date">
                </div>
                <div class="form-group">
                    <label>Reported By</label>
                    <input type="text" name="reported_by">
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" required>
                        <option value="">Select Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="deducted">Deducted</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Deduction Month</label>
                    <input type="month" name="deduction_month">
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea name="remarks"></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-save">Save</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    `
};

// Open modal with form
function openModal(section) {
    currentSection = section;
    editingId = null;
    const modal = document.getElementById('accountModal');
    const modalBody = document.getElementById('modalBody');
    const modalTitle = document.getElementById('modalTitle');
    
    const titles = {
        'advance': 'Add New Advance',
        'loan': 'Add New Loan',
        'loan-installment': 'Add New Loan Installment',
        'room-deposit': 'Add New Room Deposit',
        'deployment-cost': 'Add New Expense',
        'uniform-issue': 'Issue Uniform',
        'penalty-reason': 'Add New Penalty'
    };
    
    modalTitle.textContent = titles[section] || 'Add New Record';
    modalBody.innerHTML = formTemplates[section] || '<p>Form not available</p>';
    modal.classList.add('active');
}

// Close modal
function closeModal() {
    document.getElementById('accountModal').classList.remove('active');
    editingId = null;
}

// Save record
function saveRecord(event, section) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    if (editingId) {
        const index = dataStores[section].findIndex(d => d.id === editingId);
        if (index !== -1) {
            dataStores[section][index] = { ...dataStores[section][index], ...data, id: editingId };
        }
    } else {
        const newId = dataStores[section].length > 0 ? Math.max(...dataStores[section].map(d => d.id)) + 1 : 1;
        dataStores[section].push({ ...data, id: newId, created_at: new Date().toISOString() });
    }
    
    localStorage.setItem(dataKeys[section], JSON.stringify(dataStores[section]));
    updateDashboard(section);
    closeModal();
    alert('Record saved successfully!');
}

// Edit record
function editRecord(section, id) {
    const record = dataStores[section].find(d => d.id === id);
    if (!record) return;
    
    editingId = id;
    currentSection = section;
    const modal = document.getElementById('accountModal');
    const modalBody = document.getElementById('modalBody');
    const modalTitle = document.getElementById('modalTitle');
    
    const titles = {
        'advance': 'Edit Advance',
        'loan': 'Edit Loan',
        'loan-installment': 'Edit Loan Installment',
        'room-deposit': 'Edit Room Deposit',
        'deployment-cost': 'Edit Expense',
        'uniform-issue': 'Edit Uniform Issue',
        'penalty-reason': 'Edit Penalty'
    };
    
    modalTitle.textContent = titles[section] || 'Edit Record';
    modalBody.innerHTML = formTemplates[section] || '<p>Form not available</p>';
    
    // Fill form with record data
    setTimeout(() => {
        const form = document.getElementById('accountForm');
        Object.keys(record).forEach(key => {
            const input = form.querySelector(`[name="${key}"]`);
            if (input) {
                input.value = record[key] || '';
            }
        });
        
        // Trigger calculations if needed
        if (section === 'loan') calculateLoanEMI();
        if (section === 'uniform-issue') calculateUniformCost();
        if (section === 'advance') toggleInstallmentFields(record.repayment_method);
    }, 100);
    
    modal.classList.add('active');
}

// View record
function viewRecord(section, id) {
    const record = dataStores[section].find(d => d.id === id);
    if (!record) return;
    
    let content = '<table class="view-popup-table">';
    Object.keys(record).forEach(key => {
        if (key !== 'id' && key !== 'created_at') {
            const label = key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
            let value = record[key] || 'N/A';
            if (key.includes('date') || key.includes('Date')) {
                value = formatDate(value);
            } else if (key.includes('amount') || key.includes('cost') || key.includes('Amount') || key.includes('Cost')) {
                value = value !== 'N/A' ? `₹${parseFloat(value).toLocaleString('en-IN')}` : 'N/A';
            }
            content += `<tr><td>${label}</td><td>${value}</td></tr>`;
        }
    });
    content += '</table>';
    
    document.getElementById('viewPopupContent').innerHTML = content;
    document.getElementById('viewPopup').classList.add('active');
}

// Delete record
function deleteRecord(section, id) {
    const record = dataStores[section].find(d => d.id === id);
    if (!record) return;
    
    deleteSection = section;
    deleteId = id;
    const name = record.employee_name || record.site_name || record.loan_application_number || 'Record';
    document.getElementById('confirmPopupContent').textContent = `Are you sure you want to delete this record? This action cannot be undone.`;
    document.getElementById('confirmPopup').classList.add('active');
}

// Confirm delete
function confirmDelete() { 
    if (deleteSection && deleteId) {
        dataStores[deleteSection] = dataStores[deleteSection].filter(d => d.id !== deleteId);
        localStorage.setItem(dataKeys[deleteSection], JSON.stringify(dataStores[deleteSection]));
        updateDashboard(deleteSection);
        closeConfirmPopup();
    }
}

// Close popups
function closeConfirmPopup() { 
    document.getElementById('confirmPopup').classList.remove('active'); 
    deleteId = null; 
    deleteSection = null; 
}

function closeViewPopup() { 
    document.getElementById('viewPopup').classList.remove('active'); 
}

// Apply filters
function applyFilters(section) {
    const searchInput = document.getElementById(`${section}-searchInput`) || document.getElementById(`${section === 'loan-installment' ? 'installment' : section === 'room-deposit' ? 'deposit' : section === 'deployment-cost' ? 'expense' : section === 'uniform-issue' ? 'uniform' : section === 'penalty-reason' ? 'penalty' : section}-searchInput`);
    const statusFilter = document.getElementById(`${section}-statusFilter`) || document.getElementById(`${section === 'loan-installment' ? 'installment' : section === 'room-deposit' ? 'deposit' : section === 'deployment-cost' ? 'expense' : section === 'uniform-issue' ? 'uniform' : section === 'penalty-reason' ? 'penalty' : section}-statusFilter`);
    
    if (!searchInput || !statusFilter) {
        updateTable(section);
        return;
    }
    
    const search = searchInput.value.trim().toLowerCase();
    const status = statusFilter.value.trim();
    
    let filtered = dataStores[section].filter(item => {
        const matchSearch = !search || Object.values(item).some(val => 
            val && val.toString().toLowerCase().includes(search)
        );
        const matchStatus = !status || (item.status === status || item.payment_status === status);
        return matchSearch && matchStatus;
    });
    
    updateTable(section, filtered);
}

// Clear filters
function clearFilters(section) {
    const searchInput = document.getElementById(`${section}-searchInput`) || document.getElementById(`${section === 'loan-installment' ? 'installment' : section === 'room-deposit' ? 'deposit' : section === 'deployment-cost' ? 'expense' : section === 'uniform-issue' ? 'uniform' : section === 'penalty-reason' ? 'penalty' : section}-searchInput`);
    const statusFilter = document.getElementById(`${section}-statusFilter`) || document.getElementById(`${section === 'loan-installment' ? 'installment' : section === 'room-deposit' ? 'deposit' : section === 'deployment-cost' ? 'expense' : section === 'uniform-issue' ? 'uniform' : section === 'penalty-reason' ? 'penalty' : section}-statusFilter`);
    
    if (searchInput) searchInput.value = '';
    if (statusFilter) statusFilter.value = '';
    
    updateTable(section);
}

// Helper functions
function toggleInstallmentFields(value) {
    const installmentsGroup = document.getElementById('installmentsGroup');
    const monthlyDeductionGroup = document.getElementById('monthlyDeductionGroup');
    if (value === 'installments') {
        if (installmentsGroup) installmentsGroup.style.display = 'block';
        if (monthlyDeductionGroup) monthlyDeductionGroup.style.display = 'block';
    } else {
        if (installmentsGroup) installmentsGroup.style.display = 'none';
        if (monthlyDeductionGroup) monthlyDeductionGroup.style.display = 'none';
    }
}

function calculateLoanEMI() {
    const form = document.getElementById('accountForm');
    if (!form) return;
    const loanAmount = parseFloat(form.querySelector('input[name="loan_amount"]')?.value || 0);
    const interestRate = parseFloat(form.querySelector('input[name="interest_rate"]')?.value || 0);
    const tenure = parseFloat(form.querySelector('input[name="loan_tenure"]')?.value || 0);
    const emiInput = form.querySelector('input[name="monthly_emi"]');
    
    if (loanAmount > 0 && tenure > 0 && emiInput) {
        const monthlyRate = interestRate / 100 / 12;
        let emi = 0;
        if (monthlyRate > 0) {
            emi = (loanAmount * monthlyRate * Math.pow(1 + monthlyRate, tenure)) / 
                  (Math.pow(1 + monthlyRate, tenure) - 1);
        } else {
            emi = loanAmount / tenure;
        }
        emiInput.value = emi.toFixed(2);
    }
}

function calculateUniformCost() {
    const form = document.getElementById('accountForm');
    if (!form) return;
    const quantity = parseFloat(form.querySelector('input[name="quantity"]')?.value || 0);
    const unitCost = parseFloat(form.querySelector('input[name="unit_cost"]')?.value || 0);
    const totalCostInput = form.querySelector('input[name="total_cost"]');
    
    if (totalCostInput) {
        totalCostInput.value = (quantity * unitCost).toFixed(2);
    }
}

// Export to Excel
function exportToExcel(section) {
    const data = dataStores[section] || [];
    if (data.length === 0) {
        alert('No data to export');
        return;
    }
    
    const ws = XLSX.utils.json_to_sheet(data);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, section);
    XLSX.writeFile(wb, `Account_${section}_${new Date().toISOString().split('T')[0]}.xlsx`);
}
</script>
@endsection
