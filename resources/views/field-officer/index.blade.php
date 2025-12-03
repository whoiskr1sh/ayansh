@extends('layouts.app')

@section('title', 'Field Officer')
@section('page-title', 'Field Officer Management')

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
    .summary-icon.active { background: #e8f5e9; }
    .summary-icon.pending { background: #fff3e0; }
    [data-theme="dark"] .summary-icon.total { background: rgba(33, 150, 243, 0.2); }
    [data-theme="dark"] .summary-icon.active { background: rgba(76, 175, 80, 0.2); }
    [data-theme="dark"] .summary-icon.pending { background: rgba(255, 152, 0, 0.2); }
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
    .btn-clear {
        background: #6c757d !important;
    }
    .btn-clear:hover {
        background: #5a6268 !important;
    }
    .no-records {
        text-align: center;
        padding: 40px;
        color: var(--text-tertiary);
        transition: color 0.3s;
    }
    .filters-section .filter-group input:focus,
    .filters-section .filter-group select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    .filter-active {
        border-color: #667eea !important;
        background: #f0f4ff !important;
    }
    .table-container {
        background: var(--card-bg);
        border-radius: 10px;
        box-shadow: 0 2px 10px var(--shadow);
        overflow: hidden;
        transition: background-color 0.3s;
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
    .badge-status-active { background: #e8f5e9; color: #2e7d32; }
    .badge-status-inactive { background: #ffebee; color: #c62828; }
    [data-theme="dark"] .badge-status-active { background: rgba(76, 175, 80, 0.3); color: #81c784; }
    [data-theme="dark"] .badge-status-inactive { background: rgba(244, 67, 54, 0.3); color: #e57373; }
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

<!-- Site Name Dashboard -->
<div class="dashboard-section active" id="site-name-dashboard">
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Site Name Management</h1>
            <p>Manage site names and information</p>
        </div>
        <div class="header-actions">
            <button class="btn-export" onclick="exportToExcel('site-name')">
                <span>📊</span>
                <span>Export to Excel</span>
            </button>
            <button class="btn-add" onclick="openModal('site-name')">
                <span>+</span>
                <span>Add New Site</span>
            </button>
        </div>
    </div>

    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon total">🏢</div>
            <div class="summary-content">
                <h3 id="site-name-totalCount">0</h3>
                <p>Total Sites</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon active">✅</div>
            <div class="summary-content">
                <h3 id="site-name-activeCount">0</h3>
                <p>Active</p>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filter-group">
            <label>Search</label>
            <input type="text" id="site-name-searchInput" placeholder="Search sites...">
        </div>
        <button class="btn-filter" onclick="applyFilters('site-name')">Filter</button>
        <button class="btn-filter btn-clear" onclick="clearFilters('site-name')">Clear</button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SITE NAME</th>
                    <th>LOCATION</th>
                    <th>CITY</th>
                    <th>STATE</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody id="site-name-tableBody"></tbody>
        </table>
    </div>
</div>

<!-- Supervisor and Guards on Site Dashboard -->
<div class="dashboard-section" id="supervisor-guards-dashboard">
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Supervisor and Guards on Site</h1>
            <p>Track supervisors and guards currently on site</p>
        </div>
        <div class="header-actions">
            <button class="btn-export" onclick="exportToExcel('supervisor-guards')">
                <span>📊</span>
                <span>Export to Excel</span>
            </button>
            <button class="btn-add" onclick="openModal('supervisor-guards')">
                <span>+</span>
                <span>Add New Record</span>
            </button>
        </div>
    </div>

    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon total">👥</div>
            <div class="summary-content">
                <h3 id="supervisor-guards-totalCount">0</h3>
                <p>Total Records</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon total">👔</div>
            <div class="summary-content">
                <h3 id="supervisor-guards-supervisorCount">0</h3>
                <p>Total Supervisors</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon total">🛡️</div>
            <div class="summary-content">
                <h3 id="supervisor-guards-guardCount">0</h3>
                <p>Total Guards</p>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filter-group">
            <label>Search</label>
            <input type="text" id="supervisor-guards-searchInput" placeholder="Search...">
        </div>
        <div class="filter-group">
            <label>Site Name</label>
            <input type="text" id="supervisor-guards-siteFilter" placeholder="Filter by site...">
        </div>
        <button class="btn-filter" onclick="applyFilters('supervisor-guards')">Filter</button>
        <button class="btn-filter btn-clear" onclick="clearFilters('supervisor-guards')">Clear</button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SITE NAME</th>
                    <th>SUPERVISORS</th>
                    <th>GUARDS</th>
                    <th>TOTAL PERSONNEL</th>
                    <th>DATE</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody id="supervisor-guards-tableBody"></tbody>
        </table>
    </div>
</div>

<!-- Site Start Date Dashboard -->
<div class="dashboard-section" id="site-start-date-dashboard">
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Site Start Date Management</h1>
            <p>Track site start dates and operations</p>
        </div>
        <div class="header-actions">
            <button class="btn-export" onclick="exportToExcel('site-start-date')">
                <span>📊</span>
                <span>Export to Excel</span>
            </button>
            <button class="btn-add" onclick="openModal('site-start-date')">
                <span>+</span>
                <span>Add New Record</span>
            </button>
        </div>
    </div>

    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon total">📅</div>
            <div class="summary-content">
                <h3 id="site-start-date-totalCount">0</h3>
                <p>Total Sites</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon active">✅</div>
            <div class="summary-content">
                <h3 id="site-start-date-activeCount">0</h3>
                <p>Active Sites</p>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filter-group">
            <label>Search</label>
            <input type="text" id="site-start-date-searchInput" placeholder="Search sites...">
        </div>
        <div class="filter-group">
            <label>Start Date From</label>
            <input type="date" id="site-start-date-fromFilter">
        </div>
        <div class="filter-group">
            <label>Start Date To</label>
            <input type="date" id="site-start-date-toFilter">
        </div>
        <button class="btn-filter" onclick="applyFilters('site-start-date')">Filter</button>
        <button class="btn-filter btn-clear" onclick="clearFilters('site-start-date')">Clear</button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SITE NAME</th>
                    <th>START DATE</th>
                    <th>STATUS</th>
                    <th>REMARKS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody id="site-start-date-tableBody"></tbody>
        </table>
    </div>
</div>

<!-- Date of New Deployment Dashboard -->
<div class="dashboard-section" id="new-deployment-dashboard">
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Date of New Deployment</h1>
            <p>Track new deployment dates and details</p>
        </div>
        <div class="header-actions">
            <button class="btn-export" onclick="exportToExcel('new-deployment')">
                <span>📊</span>
                <span>Export to Excel</span>
            </button>
            <button class="btn-add" onclick="openModal('new-deployment')">
                <span>+</span>
                <span>Add New Deployment</span>
            </button>
        </div>
    </div>

    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon total">🚀</div>
            <div class="summary-content">
                <h3 id="new-deployment-totalCount">0</h3>
                <p>Total Deployments</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon active">✅</div>
            <div class="summary-content">
                <h3 id="new-deployment-activeCount">0</h3>
                <p>Active Deployments</p>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filter-group">
            <label>Search</label>
            <input type="text" id="new-deployment-searchInput" placeholder="Search deployments...">
        </div>
        <div class="filter-group">
            <label>Deployment Date From</label>
            <input type="date" id="new-deployment-fromFilter">
        </div>
        <div class="filter-group">
            <label>Deployment Date To</label>
            <input type="date" id="new-deployment-toFilter">
        </div>
        <button class="btn-filter" onclick="applyFilters('new-deployment')">Filter</button>
        <button class="btn-filter btn-clear" onclick="clearFilters('new-deployment')">Clear</button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SITE NAME</th>
                    <th>DEPLOYMENT DATE</th>
                    <th>STATUS</th>
                    <th>REMARKS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody id="new-deployment-tableBody"></tbody>
        </table>
    </div>
</div>

<!-- Site Name and Number Dashboard -->
<div class="dashboard-section" id="site-name-number-dashboard">
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Site Name and Number Management</h1>
            <p>Manage site names and their assigned numbers</p>
        </div>
        <div class="header-actions">
            <button class="btn-export" onclick="exportToExcel('site-name-number')">
                <span>📊</span>
                <span>Export to Excel</span>
            </button>
            <button class="btn-add" onclick="openModal('site-name-number')">
                <span>+</span>
                <span>Add New Site</span>
            </button>
        </div>
    </div>

    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon total">🔢</div>
            <div class="summary-content">
                <h3 id="site-name-number-totalCount">0</h3>
                <p>Total Sites</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon active">✅</div>
            <div class="summary-content">
                <h3 id="site-name-number-activeCount">0</h3>
                <p>Active Sites</p>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filter-group">
            <label>Search</label>
            <input type="text" id="site-name-number-searchInput" placeholder="Search sites...">
        </div>
        <div class="filter-group">
            <label>Site Number</label>
            <input type="text" id="site-name-number-numberFilter" placeholder="Filter by number...">
        </div>
        <button class="btn-filter" onclick="applyFilters('site-name-number')">Filter</button>
        <button class="btn-filter btn-clear" onclick="clearFilters('site-name-number')">Clear</button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SITE NAME</th>
                    <th>SITE NUMBER</th>
                    <th>LOCATION</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody id="site-name-number-tableBody"></tbody>
        </table>
    </div>
</div>

<!-- Supervisors and Guards Dashboard -->
<div class="dashboard-section" id="supervisors-guards-dashboard">
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Supervisors and Guards Management</h1>
            <p>Manage supervisors and guards assignments</p>
        </div>
        <div class="header-actions">
            <button class="btn-export" onclick="exportToExcel('supervisors-guards')">
                <span>📊</span>
                <span>Export to Excel</span>
            </button>
            <button class="btn-add" onclick="openModal('supervisors-guards')">
                <span>+</span>
                <span>Add New Assignment</span>
            </button>
        </div>
    </div>

    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon total">👔</div>
            <div class="summary-content">
                <h3 id="supervisors-guards-supervisorCount">0</h3>
                <p>Total Supervisors</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon total">🛡️</div>
            <div class="summary-content">
                <h3 id="supervisors-guards-guardCount">0</h3>
                <p>Total Guards</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon total">👥</div>
            <div class="summary-content">
                <h3 id="supervisors-guards-totalCount">0</h3>
                <p>Total Personnel</p>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filter-group">
            <label>Search</label>
            <input type="text" id="supervisors-guards-searchInput" placeholder="Search...">
        </div>
        <div class="filter-group">
            <label>Site Name</label>
            <input type="text" id="supervisors-guards-siteFilter" placeholder="Filter by site...">
        </div>
        <button class="btn-filter" onclick="applyFilters('supervisors-guards')">Filter</button>
        <button class="btn-filter btn-clear" onclick="clearFilters('supervisors-guards')">Clear</button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SITE NAME</th>
                    <th>SITE NUMBER</th>
                    <th>SUPERVISORS</th>
                    <th>GUARDS</th>
                    <th>TOTAL</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody id="supervisors-guards-tableBody"></tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div id="fieldOfficerModal" class="modal">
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
let currentSection = 'site-name';
let editingId = null;
let deleteId = null;
let deleteSection = null;

// Data storage
const dataKeys = {
    'site-name': 'field_officer_site_names',
    'supervisor-guards': 'field_officer_supervisor_guards',
    'site-start-date': 'field_officer_site_start_dates',
    'new-deployment': 'field_officer_new_deployments',
    'site-name-number': 'field_officer_site_name_numbers',
    'supervisors-guards': 'field_officer_supervisors_guards'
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
        'site-name': [
            {
                id: 1,
                site_name: 'TechCorp Main Office',
                location: 'Sector 18, Noida',
                city: 'Noida',
                state: 'Uttar Pradesh',
                pincode: '201301',
                status: 'active',
                remarks: 'Main corporate office',
                created_at: new Date().toISOString()
            },
            {
                id: 2,
                site_name: 'Mega Mall',
                location: 'MG Road, Delhi',
                city: 'Delhi',
                state: 'Delhi',
                pincode: '110001',
                status: 'active',
                remarks: 'Shopping complex',
                created_at: new Date().toISOString()
            },
            {
                id: 3,
                site_name: 'City Hospital Main',
                location: 'Sector 44, Noida',
                city: 'Noida',
                state: 'Uttar Pradesh',
                pincode: '201301',
                status: 'active',
                remarks: 'Medical facility',
                created_at: new Date().toISOString()
            }
        ],
        'supervisor-guards': [
            {
                id: 1,
                site_name: 'TechCorp Main Office',
                date: '2025-01-20',
                supervisors: '2',
                guards: '8',
                remarks: 'Deployment completed',
                created_at: new Date().toISOString()
            },
            {
                id: 2,
                site_name: 'Mega Mall',
                date: '2025-01-25',
                supervisors: '3',
                guards: '12',
                remarks: 'Full deployment',
                created_at: new Date().toISOString()
            }
        ],
        'site-start-date': [
            {
                id: 1,
                site_name: 'TechCorp Main Office',
                start_date: '2025-01-20',
                status: 'active',
                remarks: 'Site operations started',
                created_at: new Date().toISOString()
            },
            {
                id: 2,
                site_name: 'Mega Mall',
                start_date: '2025-01-25',
                status: 'active',
                remarks: 'Site operations started',
                created_at: new Date().toISOString()
            }
        ],
        'new-deployment': [
            {
                id: 1,
                site_name: 'City Hospital Main',
                deployment_date: '2025-01-22',
                status: 'active',
                remarks: 'New deployment completed',
                created_at: new Date().toISOString()
            },
            {
                id: 2,
                site_name: 'Bank Headquarters',
                deployment_date: '2025-02-01',
                status: 'active',
                remarks: 'New deployment completed',
                created_at: new Date().toISOString()
            }
        ],
        'site-name-number': [
            {
                id: 1,
                site_name: 'TechCorp Main Office',
                site_number: 'TC-001',
                location: 'Sector 18, Noida',
                city: 'Noida',
                state: 'Uttar Pradesh',
                status: 'active',
                remarks: 'Main corporate office',
                created_at: new Date().toISOString()
            },
            {
                id: 2,
                site_name: 'Mega Mall',
                site_number: 'MM-001',
                location: 'MG Road, Delhi',
                city: 'Delhi',
                state: 'Delhi',
                status: 'active',
                remarks: 'Shopping complex',
                created_at: new Date().toISOString()
            }
        ],
        'supervisors-guards': [
            {
                id: 1,
                site_name: 'TechCorp Main Office',
                site_number: 'TC-001',
                supervisors: '2',
                guards: '8',
                remarks: 'Current deployment',
                created_at: new Date().toISOString()
            },
            {
                id: 2,
                site_name: 'Mega Mall',
                site_number: 'MM-001',
                supervisors: '3',
                guards: '12',
                remarks: 'Current deployment',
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
        'site-name': 'site-name-dashboard',
        'supervisor-guards': 'supervisor-guards-dashboard',
        'site-start-date': 'site-start-date-dashboard',
        'new-deployment': 'new-deployment-dashboard',
        'site-name-number': 'site-name-number-dashboard',
        'supervisors-guards': 'supervisors-guards-dashboard'
    };
    const dashboardId = sectionMap[sectionName] || 'site-name-dashboard';
    const dashboard = document.getElementById(dashboardId);
    if (dashboard) {
        dashboard.classList.add('active');
        currentSection = sectionName;
        updateDashboard(sectionName);
    }
}

// Update dashboard
function updateDashboard(section) {
    updateSummaryCards(section);
    updateTable(section);
}

// Update summary cards
function updateSummaryCards(section) {
    const data = dataStores[section] || [];
    
    switch(section) {
        case 'site-name':
            document.getElementById('site-name-totalCount').textContent = data.length;
            document.getElementById('site-name-activeCount').textContent = data.filter(d => d.status === 'active').length;
            break;
        case 'supervisor-guards':
            document.getElementById('supervisor-guards-totalCount').textContent = data.length;
            const totalSupervisors = data.reduce((sum, d) => sum + (parseInt(d.supervisors) || 0), 0);
            const totalGuards = data.reduce((sum, d) => sum + (parseInt(d.guards) || 0), 0);
            document.getElementById('supervisor-guards-supervisorCount').textContent = totalSupervisors;
            document.getElementById('supervisor-guards-guardCount').textContent = totalGuards;
            break;
        case 'site-start-date':
            document.getElementById('site-start-date-totalCount').textContent = data.length;
            document.getElementById('site-start-date-activeCount').textContent = data.filter(d => d.status === 'active').length;
            break;
        case 'new-deployment':
            document.getElementById('new-deployment-totalCount').textContent = data.length;
            document.getElementById('new-deployment-activeCount').textContent = data.filter(d => d.status === 'active').length;
            break;
        case 'site-name-number':
            document.getElementById('site-name-number-totalCount').textContent = data.length;
            document.getElementById('site-name-number-activeCount').textContent = data.filter(d => d.status === 'active').length;
            break;
        case 'supervisors-guards':
            const supTotal = data.reduce((sum, d) => sum + (parseInt(d.supervisors) || 0), 0);
            const guardTotal = data.reduce((sum, d) => sum + (parseInt(d.guards) || 0), 0);
            document.getElementById('supervisors-guards-supervisorCount').textContent = supTotal;
            document.getElementById('supervisors-guards-guardCount').textContent = guardTotal;
            document.getElementById('supervisors-guards-totalCount').textContent = supTotal + guardTotal;
            break;
    }
}

// Update table
function updateTable(section, filteredData = null) {
    const data = filteredData || dataStores[section] || [];
    const tbodyId = `${section}-tableBody`;
    const tbody = document.getElementById(tbodyId);
    if (!tbody) return;
    
    if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="10" class="no-records">No records found</td></tr>';
        return;
    }
    
    let html = '';
    data.forEach(item => {
        switch(section) {
            case 'site-name':
                html += `
                    <tr>
                        <td>${item.site_name || 'N/A'}</td>
                        <td>${item.location || '-'}</td>
                        <td>${item.city || '-'}</td>
                        <td>${item.state || '-'}</td>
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
            case 'supervisor-guards':
                const total = (parseInt(item.supervisors) || 0) + (parseInt(item.guards) || 0);
                html += `
                    <tr>
                        <td>${item.site_name || 'N/A'}</td>
                        <td>${item.supervisors || '0'}</td>
                        <td>${item.guards || '0'}</td>
                        <td>${total}</td>
                        <td>${formatDate(item.date)}</td>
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
            case 'site-start-date':
                html += `
                    <tr>
                        <td>${item.site_name || 'N/A'}</td>
                        <td>${formatDate(item.start_date)}</td>
                        <td><span class="badge badge-status-${item.status || 'active'}">${(item.status || 'active').charAt(0).toUpperCase() + (item.status || 'active').slice(1)}</span></td>
                        <td>${item.remarks || '-'}</td>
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
            case 'new-deployment':
                html += `
                    <tr>
                        <td>${item.site_name || 'N/A'}</td>
                        <td>${formatDate(item.deployment_date)}</td>
                        <td><span class="badge badge-status-${item.status || 'active'}">${(item.status || 'active').charAt(0).toUpperCase() + (item.status || 'active').slice(1)}</span></td>
                        <td>${item.remarks || '-'}</td>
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
            case 'site-name-number':
                html += `
                    <tr>
                        <td>${item.site_name || 'N/A'}</td>
                        <td>${item.site_number || '-'}</td>
                        <td>${item.location || '-'}</td>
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
            case 'supervisors-guards':
                const totalPersonnel = (parseInt(item.supervisors) || 0) + (parseInt(item.guards) || 0);
                html += `
                    <tr>
                        <td>${item.site_name || 'N/A'}</td>
                        <td>${item.site_number || '-'}</td>
                        <td>${item.supervisors || '0'}</td>
                        <td>${item.guards || '0'}</td>
                        <td>${totalPersonnel}</td>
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
        }
    });
    
    tbody.innerHTML = html;
}

// Form templates
const formTemplates = {
    'site-name': `
        <form id="fieldOfficerForm" onsubmit="saveRecord(event, 'site-name')">
            <div class="form-grid">
                <div class="form-group">
                    <label>Site Name *</label>
                    <input type="text" name="site_name" required>
                </div>
                <div class="form-group">
                    <label>Location *</label>
                    <input type="text" name="location" required>
                </div>
                <div class="form-group">
                    <label>City *</label>
                    <input type="text" name="city" required>
                </div>
                <div class="form-group">
                    <label>State *</label>
                    <input type="text" name="state" required>
                </div>
                <div class="form-group">
                    <label>Pincode</label>
                    <input type="text" name="pincode">
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" required>
                        <option value="">Select Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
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
    'supervisor-guards': `
        <form id="fieldOfficerForm" onsubmit="saveRecord(event, 'supervisor-guards')">
            <div class="form-grid">
                <div class="form-group">
                    <label>Site Name *</label>
                    <input type="text" name="site_name" required>
                </div>
                <div class="form-group">
                    <label>Date *</label>
                    <input type="date" name="date" required>
                </div>
                <div class="form-group">
                    <label>Number of Supervisors *</label>
                    <input type="number" name="supervisors" min="0" required>
                </div>
                <div class="form-group">
                    <label>Number of Guards *</label>
                    <input type="number" name="guards" min="0" required>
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
    'site-start-date': `
        <form id="fieldOfficerForm" onsubmit="saveRecord(event, 'site-start-date')">
            <div class="form-grid">
                <div class="form-group">
                    <label>Site Name *</label>
                    <input type="text" name="site_name" required>
                </div>
                <div class="form-group">
                    <label>Start Date *</label>
                    <input type="date" name="start_date" required>
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" required>
                        <option value="">Select Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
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
    'new-deployment': `
        <form id="fieldOfficerForm" onsubmit="saveRecord(event, 'new-deployment')">
            <div class="form-grid">
                <div class="form-group">
                    <label>Site Name *</label>
                    <input type="text" name="site_name" required>
                </div>
                <div class="form-group">
                    <label>Deployment Date *</label>
                    <input type="date" name="deployment_date" required>
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" required>
                        <option value="">Select Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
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
    'site-name-number': `
        <form id="fieldOfficerForm" onsubmit="saveRecord(event, 'site-name-number')">
            <div class="form-grid">
                <div class="form-group">
                    <label>Site Name *</label>
                    <input type="text" name="site_name" required>
                </div>
                <div class="form-group">
                    <label>Site Number *</label>
                    <input type="text" name="site_number" required>
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" placeholder="e.g., Sector 18, Noida">
                </div>
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" placeholder="e.g., Noida">
                </div>
                <div class="form-group">
                    <label>State</label>
                    <input type="text" name="state" placeholder="e.g., Uttar Pradesh">
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" required>
                        <option value="">Select Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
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
    'supervisors-guards': `
        <form id="fieldOfficerForm" onsubmit="saveRecord(event, 'supervisors-guards')">
            <div class="form-grid">
                <div class="form-group">
                    <label>Site Name *</label>
                    <input type="text" name="site_name" required>
                </div>
                <div class="form-group">
                    <label>Site Number</label>
                    <input type="text" name="site_number" placeholder="e.g., TC-001">
                </div>
                <div class="form-group">
                    <label>Number of Supervisors *</label>
                    <input type="number" name="supervisors" min="0" required>
                </div>
                <div class="form-group">
                    <label>Number of Guards *</label>
                    <input type="number" name="guards" min="0" required>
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

// Open modal
function openModal(section) {
    currentSection = section;
    editingId = null;
    const modal = document.getElementById('fieldOfficerModal');
    const modalBody = document.getElementById('modalBody');
    const modalTitle = document.getElementById('modalTitle');
    
    const titles = {
        'site-name': 'Add New Site',
        'supervisor-guards': 'Add Supervisor and Guards on Site',
        'site-start-date': 'Add Site Start Date',
        'new-deployment': 'Add New Deployment',
        'site-name-number': 'Add Site Name and Number',
        'supervisors-guards': 'Add Supervisors and Guards'
    };
    
    modalTitle.textContent = titles[section] || 'Add New Record';
    modalBody.innerHTML = formTemplates[section] || '<p>Form not available</p>';
    modal.classList.add('active');
}

// Close modal
function closeModal() {
    document.getElementById('fieldOfficerModal').classList.remove('active');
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
    const modal = document.getElementById('fieldOfficerModal');
    const modalBody = document.getElementById('modalBody');
    const modalTitle = document.getElementById('modalTitle');
    
    const titles = {
        'site-name': 'Edit Site',
        'supervisor-guards': 'Edit Supervisor and Guards',
        'site-start-date': 'Edit Site Start Date',
        'new-deployment': 'Edit Deployment',
        'site-name-number': 'Edit Site Name and Number',
        'supervisors-guards': 'Edit Supervisors and Guards'
    };
    
    modalTitle.textContent = titles[section] || 'Edit Record';
    modalBody.innerHTML = formTemplates[section] || '<p>Form not available</p>';
    
    setTimeout(() => {
        const form = document.getElementById('fieldOfficerForm');
        Object.keys(record).forEach(key => {
            const input = form.querySelector(`[name="${key}"]`);
            if (input) {
                input.value = record[key] || '';
            }
        });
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
    const name = record.site_name || 'Record';
    document.getElementById('confirmPopupContent').textContent = `Are you sure you want to delete "${name}"? This action cannot be undone.`;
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
    const searchInput = document.getElementById(`${section}-searchInput`);
    if (!searchInput) {
        updateTable(section);
        return;
    }
    
    const search = searchInput.value.trim().toLowerCase();
    
    let filtered = dataStores[section].filter(item => {
        return !search || Object.values(item).some(val => 
            val && val.toString().toLowerCase().includes(search)
        );
    });
    
    updateTable(section, filtered);
}

// Clear filters
function clearFilters(section) {
    const searchInput = document.getElementById(`${section}-searchInput`);
    if (searchInput) searchInput.value = '';
    updateTable(section);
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
    XLSX.writeFile(wb, `FieldOfficer_${section}_${new Date().toISOString().split('T')[0]}.xlsx`);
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
    const sectionToShow = sectionParam || 'site-name';
    showSection(sectionToShow);
});
</script>
@endsection
