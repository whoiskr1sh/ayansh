@extends('layouts.app')

@section('title', 'Operations')
@section('page-title', 'Operations')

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
    .btn-import {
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
    .btn-import:hover {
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
    .summary-icon.new { background: #fff3e0; }
    .summary-icon.contacted { background: #f3e5f5; }
    .summary-icon.qualified { background: #e8f5e9; }
    .summary-icon.deployed { background: #fff9c4; }
    [data-theme="dark"] .summary-icon.total { background: rgba(33, 150, 243, 0.2); }
    [data-theme="dark"] .summary-icon.new { background: rgba(255, 152, 0, 0.2); }
    [data-theme="dark"] .summary-icon.contacted { background: rgba(156, 39, 176, 0.2); }
    [data-theme="dark"] .summary-icon.qualified { background: rgba(76, 175, 80, 0.2); }
    [data-theme="dark"] .summary-icon.deployed { background: rgba(255, 235, 59, 0.2); }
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
        background-color: rgba(102, 126, 234, 0.1) !important;
    }
    .table-container {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px var(--shadow);
        transition: background-color 0.3s;
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th {
        background: var(--hover-bg);
        color: var(--text-secondary);
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        padding: 15px;
        text-align: left;
        border-bottom: 2px solid var(--border-color);
        transition: all 0.3s;
    }
    td {
        padding: 15px;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
        color: var(--text-secondary);
        transition: color 0.3s;
    }
    tr:hover {
        background: var(--hover-bg);
    }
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
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 30px;
        background: var(--card-bg);
        border-bottom: 1px solid var(--border-color);
        transition: background-color 0.3s;
    }
    .modal-header h2 {
        margin: 0;
        color: var(--text-primary);
        font-size: 24px;
        font-weight: 600;
        transition: color 0.3s;
    }
    .close-btn {
        background: none;
        border: none;
        font-size: 32px;
        cursor: pointer;
        color: var(--text-tertiary);
        padding: 0;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s;
    }
    .close-btn:hover {
        background: var(--hover-bg);
        color: var(--text-primary);
    }
    .form-section-box {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        transition: background-color 0.3s;
        border-radius: 8px;
        padding: 25px;
        margin-bottom: 25px;
    }
    .section-title-form {
        color: var(--text-primary);
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--border-color);
        transition: color 0.3s;
    }
    .form-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    .form-group {
        margin-bottom: 0;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: var(--text-primary);
        font-weight: 500;
        font-size: 14px;
        transition: color 0.3s;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--border-color);
        border-radius: 4px;
        font-size: 14px;
        background: var(--input-bg);
        color: var(--text-primary);
        transition: all 0.3s;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #667eea;
    }
    .form-group textarea {
        resize: vertical;
    }
    .form-actions {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        padding: 20px 30px;
        background: var(--card-bg);
        border-top: 1px solid var(--border-color);
        position: sticky;
        bottom: 0;
        margin-top: auto;
        transition: background-color 0.3s;
    }
    .btn-cancel {
        background: var(--hover-bg);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
    }
    .btn-save {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
    }
    /* View Popup Modal */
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
        border-bottom: 1px solid #e0e0e0;
        color: white;
        font-size: 20px;
        font-weight: 600;
    }
    .view-popup-content {
        padding: 30px;
        color: var(--text-primary);
        overflow-y: auto;
        flex: 1;
        background: var(--card-bg);
        transition: all 0.3s;
    }
    .view-popup-table {
        width: 100%;
        border-collapse: collapse;
    }
    .view-popup-table tr {
        border-bottom: 1px solid var(--border-color);
    }
    .view-popup-table tr:last-child {
        border-bottom: none;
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
        letter-spacing: 0.5px;
        transition: color 0.3s;
    }
    .view-popup-table td:last-child {
        color: var(--text-primary);
        font-size: 14px;
        word-wrap: break-word;
        transition: color 0.3s;
    }
    .view-popup-actions {
        padding: 20px 30px;
        background: var(--card-bg);
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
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
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-popup-ok:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    /* Confirmation and Alert Popups */
    .custom-dialog-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 3000;
        align-items: center;
        justify-content: center;
    }
    .custom-dialog-overlay.active {
        display: flex;
    }
    .custom-dialog {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 0;
        width: 90%;
        max-width: 450px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        transition: background-color 0.3s;
    }
    .custom-dialog-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 20px 25px;
        color: white;
        font-size: 18px;
        font-weight: 600;
    }
    .custom-dialog-body {
        padding: 25px;
        color: var(--text-primary);
        font-size: 14px;
        line-height: 1.6;
        transition: color 0.3s;
    }
    .custom-dialog-actions {
        padding: 15px 25px;
        background: var(--hover-bg);
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        transition: background-color 0.3s;
    }
    .btn-dialog-cancel {
        background: var(--card-bg);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
        padding: 10px 25px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s;
    }
    .btn-dialog-cancel:hover {
        background: var(--hover-bg);
        border-color: #667eea;
    }
    .btn-dialog-ok {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-dialog-ok:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    .btn-dialog-danger {
        background: #e74c3c;
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: background 0.3s;
    }
    .btn-dialog-danger:hover {
        background: #c0392b;
    }
    /* Notification/Alert Toast */
    .notification-toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        border-radius: 8px;
        padding: 15px 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        z-index: 4000;
        display: none;
        align-items: center;
        gap: 12px;
        min-width: 300px;
        max-width: 400px;
        animation: slideInRight 0.3s ease-out;
    }
    .notification-toast.active {
        display: flex;
    }
    .notification-toast.success {
        border-left: 4px solid #28a745;
    }
    .notification-toast.error {
        border-left: 4px solid #e74c3c;
    }
    .notification-toast.info {
        border-left: 4px solid #3498db;
    }
    .notification-icon {
        font-size: 20px;
    }
    .notification-toast.success .notification-icon {
        color: #28a745;
    }
    .notification-toast.error .notification-icon {
        color: #e74c3c;
    }
    .notification-toast.info .notification-icon {
        color: #3498db;
    }
    .notification-content {
        flex: 1;
        color: #333;
        font-size: 14px;
    }
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    @media (max-width: 768px) {
        .modal {
            left: 0;
            width: 100%;
        }
    }
</style>

<div class="dashboard-header">
    <div class="header-content" style="display: flex; align-items: center; gap: 15px;">
        <div>
            <h1>Operations Management</h1>
            <p>Handle site management and guard assignments</p>
        </div>
    </div>
    <div class="header-actions">
        <button class="btn-import" onclick="exportToExcel()">
            <span>📥</span> Export to Excel
        </button>
        <button class="btn-add" onclick="openAddModal()">
            <span>+</span> Add New Site
        </button>
    </div>
</div>

<div class="summary-cards">
    <div class="summary-card">
        <div class="summary-icon total">👥</div>
        <div class="summary-content">
            <h3 id="totalCount">0</h3>
            <p>Total Sites</p>
        </div>
    </div>
    <div class="summary-card">
        <div class="summary-icon new">🕐</div>
        <div class="summary-content">
            <h3 id="newCount">0</h3>
            <p>New</p>
        </div>
    </div>
    <div class="summary-card">
        <div class="summary-icon contacted">💬</div>
        <div class="summary-content">
            <h3 id="contactedCount">0</h3>
            <p>Contacted</p>
        </div>
    </div>
    <div class="summary-card">
        <div class="summary-icon qualified">✓</div>
        <div class="summary-content">
            <h3 id="qualifiedCount">0</h3>
            <p>Qualified</p>
        </div>
    </div>
    <div class="summary-card">
        <div class="summary-icon deployed">💰</div>
        <div class="summary-content">
            <h3 id="deployedCount">0</h3>
            <p>Deployed</p>
        </div>
    </div>
</div>

<div class="filters-section">
    <div class="filter-group">
        <label>Search</label>
        <input type="text" id="searchInput" placeholder="Search sites...">
    </div>
    <div class="filter-group">
        <label>Status</label>
        <select id="statusFilter">
            <option value="">All Status</option>
            <option value="new">New</option>
            <option value="contacted">Contacted</option>
            <option value="qualified">Qualified</option>
            <option value="deployed">Deployed</option>
        </select>
    </div>
    <div class="filter-group">
        <label>Source</label>
        <select id="sourceFilter">
            <option value="">All Sources</option>
            <option value="website">Website</option>
            <option value="referral">Referral</option>
            <option value="coldcall">Cold Call</option>
            <option value="indiamart">Indiamart</option>
            <option value="meta">Meta Ads</option>
            <option value="justdial">Justdial</option>
        </select>
    </div>
    <div class="filter-group">
        <label>Assigned To</label>
        <select id="assignedFilter">
            <option value="">All Users</option>
        </select>
    </div>
    <button class="btn-filter" onclick="applyFilters()">Filter</button>
    <button class="btn-filter" onclick="clearFilters()" style="background: #6c757d;">Clear</button>
</div>

<div class="table-container">
    <table id="sitesTable">
        <thead>
            <tr>
                <th>SITE NAME</th>
                <th>NUMBER OF SUPERVISOR AND GUARDS</th>
                <th>DATE OF NEW DEPLOYMENT</th>
                <th>SITE NUMBER</th>
                <th>SUPERVISORS</th>
                <th>GUARDS</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody id="sitesTableBody">
            <tr>
                <td colspan="7" style="text-align: center; padding: 40px; color: #999;">No sites added yet</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Add/Edit Modal -->
<div id="siteModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h2 id="modalTitle">Add New Site</h2>
                <p style="color: #666; font-size: 14px; margin: 5px 0 0 0;">Create a new site record</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
        </div>
        <div style="flex: 1; overflow-y: auto; padding: 30px; background: #f5f5f5;">
        <form id="siteForm">
            <!-- Site Information Section -->
            <div class="form-section-box">
                <h3 class="section-title-form">Site Information</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Site Name <span style="color: red;">*</span></label>
                        <input type="text" id="site_name" required>
                    </div>
                    <div class="form-group">
                        <label>Site Number</label>
                        <input type="text" id="site_number">
                    </div>
                    <div class="form-group">
                        <label>Number of Supervisor and Guards <span style="color: red;">*</span></label>
                        <input type="number" id="number_of_supervisor_guards" min="0" required>
                    </div>
                </div>
            </div>

            <!-- Deployment Information Section -->
            <div class="form-section-box">
                <h3 class="section-title-form">Deployment Information</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Date of New Deployment <span style="color: red;">*</span></label>
                        <input type="date" id="deployment_date" required>
                    </div>
                    <div class="form-group">
                        <label>Supervisors <span style="color: red;">*</span></label>
                        <input type="text" id="supervisors" placeholder="Enter supervisor names" required>
                    </div>
                    <div class="form-group">
                        <label>Guards <span style="color: red;">*</span></label>
                        <input type="text" id="guards" placeholder="Enter guard names" required>
                    </div>
                </div>
            </div>
        </form>
        </div>
        <div class="form-actions">
            <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
            <button type="submit" form="siteForm" class="btn-save">Save Site</button>
        </div>
    </div>
</div>

<!-- View Popup Modal -->
<div id="viewPopup" class="view-popup-overlay">
    <div class="view-popup">
        <div class="view-popup-header">
            Site Details
        </div>
        <div class="view-popup-content" id="viewPopupContent">
            <!-- Content will be populated by JavaScript -->
        </div>
        <div class="view-popup-actions">
            <button class="btn-popup-ok" onclick="closeViewPopup()">OK</button>
        </div>
    </div>
</div>

<!-- Confirmation Dialog -->
<div id="confirmDialog" class="custom-dialog-overlay">
    <div class="custom-dialog">
        <div class="custom-dialog-header" id="confirmDialogTitle">Confirm</div>
        <div class="custom-dialog-body" id="confirmDialogMessage"></div>
        <div class="custom-dialog-actions">
            <button class="btn-dialog-cancel" onclick="closeConfirmDialog(false)">Cancel</button>
            <button class="btn-dialog-danger" onclick="closeConfirmDialog(true)" id="confirmDialogOkBtn">OK</button>
        </div>
    </div>
</div>

<!-- Notification Toast -->
<div id="notificationToast" class="notification-toast">
    <div class="notification-icon" id="notificationIcon">ℹ️</div>
    <div class="notification-content" id="notificationMessage"></div>
</div>

<script>
let sites = JSON.parse(localStorage.getItem('operations_sites') || '[]');
let editingId = null;

// Date formatting function - converts YYYY-MM-DD to DD-MM-YYYY
function formatDate(dateString) {
    if (!dateString || dateString === 'N/A' || dateString === '-' || dateString === '') {
        return 'N/A';
    }
    try {
        // If already in DD-MM-YYYY format, return as is
        if (dateString.includes('-') && dateString.split('-')[0].length <= 2) {
            return dateString;
        }
        // Parse YYYY-MM-DD format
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

// Initialize with sample data if empty
if (sites.length === 0) {
    const sampleSites = [
        {
            id: 1,
            site_name: 'TechCorp Main Office',
            site_number: 'TC-001',
            number_of_supervisor_guards: '10',
            deployment_date: '2025-01-20',
            supervisors: '2',
            guards: '8'
        },
        {
            id: 2,
            site_name: 'Mega Mall',
            site_number: 'MM-001',
            number_of_supervisor_guards: '15',
            deployment_date: '2025-01-25',
            supervisors: '3',
            guards: '12'
        },
        {
            id: 3,
            site_name: 'City Hospital Main',
            site_number: 'CH-001',
            number_of_supervisor_guards: '15',
            deployment_date: '2025-01-22',
            supervisors: '3',
            guards: '12'
        },
        {
            id: 4,
            site_name: 'Bank Headquarters',
            site_number: 'BH-001',
            number_of_supervisor_guards: '20',
            deployment_date: '2025-02-01',
            supervisors: '4',
            guards: '16'
        },
        {
            id: 5,
            site_name: 'Industrial Park',
            site_number: 'IP-001',
            number_of_supervisor_guards: '18',
            deployment_date: '2025-02-10',
            supervisors: '3',
            guards: '15'
        },
        {
            id: 6,
            site_name: 'Metro Station',
            site_number: 'MS-001',
            number_of_supervisor_guards: '12',
            deployment_date: '2025-02-05',
            supervisors: '2',
            guards: '10'
        },
        {
            id: 3,
            site_name: 'Green Valley Residency',
            site_number: 'GV-001',
            number_of_supervisor_guards: '8',
            deployment_date: '2025-02-01',
            supervisors: '2',
            guards: '6'
        },
        {
            id: 4,
            site_name: 'Corporate Tower',
            site_number: 'CT-002',
            number_of_supervisor_guards: '12',
            deployment_date: '',
            supervisors: '',
            guards: ''
        }
    ];
    localStorage.setItem('operations_sites', JSON.stringify(sampleSites));
    sites = sampleSites;
}

function updateTable(filteredSites = null) {
    const tbody = document.getElementById('sitesTableBody');
    if (!tbody) return;
    
    const displaySites = filteredSites || sites;
    
    if (!displaySites || displaySites.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 40px; color: #999;">No sites found</td></tr>';
        return;
    }
    
    tbody.innerHTML = displaySites.map(site => {
        if (!site || !site.site_name) return '';
        
        return `
            <tr>
                <td>${site.site_name || '-'}</td>
                <td>${site.number_of_supervisor_guards || '-'}</td>
                <td>${formatDate(site.deployment_date) || '-'}</td>
                <td>${site.site_number || '-'}</td>
                <td>${site.supervisors || '-'}</td>
                <td>${site.guards || '-'}</td>
                <td>
                    <div class="actions">
                        <a class="action-link" onclick="viewSite(${site.id})">View</a>
                        <a class="action-link" onclick="editSite(${site.id})">Edit</a>
                        <a class="action-link delete" onclick="deleteSite(${site.id})">Delete</a>
                    </div>
                </td>
            </tr>
        `;
    }).filter(row => row !== '').join('');
}

function openAddModal() {
    editingId = null;
    document.getElementById('modalTitle').textContent = 'Add New Site';
    document.getElementById('siteForm').reset();
    document.getElementById('siteModal').classList.add('active');
}

function closeModal() {
    document.getElementById('siteModal').classList.remove('active');
    editingId = null;
}

function editSite(id) {
    const site = sites.find(s => s.id === id);
    if (!site) return;
    
    editingId = id;
    document.getElementById('modalTitle').textContent = 'Edit Site';
    document.getElementById('site_name').value = site.site_name || '';
    document.getElementById('site_number').value = site.site_number || '';
    document.getElementById('number_of_supervisor_guards').value = site.number_of_supervisor_guards || '';
    document.getElementById('deployment_date').value = site.deployment_date || '';
    document.getElementById('supervisors').value = site.supervisors || '';
    document.getElementById('guards').value = site.guards || '';
    
    document.getElementById('siteModal').classList.add('active');
}

function viewSite(id) {
    const site = sites.find(s => s.id === id);
    if (!site) return;
    
    const content = document.getElementById('viewPopupContent');
    content.innerHTML = `
        <table class="view-popup-table">
            <tr>
                <td>SITE NAME</td>
                <td>${site.site_name || 'N/A'}</td>
            </tr>
            <tr>
                <td>SITE NUMBER</td>
                <td>${site.site_number || 'N/A'}</td>
            </tr>
            <tr>
                <td>NUMBER OF SUPERVISOR AND GUARDS</td>
                <td>${site.number_of_supervisor_guards || 'N/A'}</td>
            </tr>
            <tr>
                <td>DATE OF NEW DEPLOYMENT</td>
                <td>${formatDate(site.deployment_date) || 'N/A'}</td>
            </tr>
            <tr>
                <td>SUPERVISORS</td>
                <td>${site.supervisors || 'N/A'}</td>
            </tr>
            <tr>
                <td>GUARDS</td>
                <td>${site.guards || 'N/A'}</td>
            </tr>
        </table>
    `;
    
    document.getElementById('viewPopup').classList.add('active');
}

function closeViewPopup() {
    document.getElementById('viewPopup').classList.remove('active');
}

// Close popup when clicking outside
document.getElementById('viewPopup').addEventListener('click', function(e) {
    if (e.target === this) {
        closeViewPopup();
    }
});

// Custom Confirmation Dialog
let confirmCallback = null;

function showConfirmDialog(message, title = 'Confirm', okText = 'OK') {
    return new Promise((resolve) => {
        document.getElementById('confirmDialogTitle').textContent = title;
        document.getElementById('confirmDialogMessage').textContent = message;
        document.getElementById('confirmDialogOkBtn').textContent = okText;
        document.getElementById('confirmDialog').classList.add('active');
        confirmCallback = resolve;
    });
}

function closeConfirmDialog(result) {
    document.getElementById('confirmDialog').classList.remove('active');
    if (confirmCallback) {
        confirmCallback(result);
        confirmCallback = null;
    }
}

// Close confirmation dialog when clicking outside
document.getElementById('confirmDialog').addEventListener('click', function(e) {
    if (e.target === this) {
        closeConfirmDialog(false);
    }
});

// Custom Notification/Alert
function showNotification(message, type = 'info') {
    const toast = document.getElementById('notificationToast');
    const messageEl = document.getElementById('notificationMessage');
    const iconEl = document.getElementById('notificationIcon');
    
    messageEl.textContent = message;
    toast.className = `notification-toast ${type} active`;
    
    // Set icon based on type
    if (type === 'success') {
        iconEl.textContent = '✓';
    } else if (type === 'error') {
        iconEl.textContent = '✕';
    } else {
        iconEl.textContent = 'ℹ️';
    }
    
    // Auto-hide after 3 seconds
    setTimeout(() => {
        toast.classList.remove('active');
    }, 3000);
}

// Replace browser alert with custom notification
function customAlert(message, type = 'info') {
    showNotification(message, type);
}

async function deleteSite(id) {
    const confirmed = await showConfirmDialog('Are you sure you want to delete this site?', 'Delete Site', 'Delete');
    if (confirmed) {
        sites = sites.filter(s => s.id !== id);
        localStorage.setItem('operations_sites', JSON.stringify(sites));
        // Clear filters and show all data after delete
        document.getElementById('searchInput').value = '';
        document.getElementById('statusFilter').value = '';
        document.getElementById('sourceFilter').value = '';
        document.getElementById('assignedFilter').value = '';
        updateTable();
        updateSummaryCards();
        customAlert('Site deleted successfully!', 'success');
    }
}

// Helper function to determine site status
function getSiteStatus(site) {
    if (!site) return 'new';
    
    if (site.deployment_date && site.supervisors && site.guards) {
        return 'deployed';
    } else if (site.deployment_date) {
        return 'contacted';
    } else if (site.supervisors || site.guards) {
        return 'qualified';
    }
    return 'new';
}

function updateSummaryCards() {
    // Always count all sites, not filtered ones
    if (!sites || !Array.isArray(sites)) {
        sites = [];
    }
    
    const total = sites.length;
    
    let newCount = 0;
    let contactedCount = 0;
    let qualifiedCount = 0;
    let deployedCount = 0;
    
    sites.forEach(site => {
        if (!site) return;
        const status = getSiteStatus(site);
        switch(status) {
            case 'new':
                newCount++;
                break;
            case 'contacted':
                contactedCount++;
                break;
            case 'qualified':
                qualifiedCount++;
                break;
            case 'deployed':
                deployedCount++;
                break;
        }
    });
    
    const totalEl = document.getElementById('totalCount');
    const newEl = document.getElementById('newCount');
    const contactedEl = document.getElementById('contactedCount');
    const qualifiedEl = document.getElementById('qualifiedCount');
    const deployedEl = document.getElementById('deployedCount');
    
    if (totalEl) totalEl.textContent = total;
    if (newEl) newEl.textContent = newCount;
    if (contactedEl) contactedEl.textContent = contactedCount;
    if (qualifiedEl) qualifiedEl.textContent = qualifiedCount;
    if (deployedEl) deployedEl.textContent = deployedCount;
}

function clearFilters() {
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const sourceFilter = document.getElementById('sourceFilter');
    const assignedFilter = document.getElementById('assignedFilter');
    
    searchInput.value = '';
    statusFilter.value = '';
    sourceFilter.value = '';
    assignedFilter.value = '';
    
    // Remove active filter styling
    searchInput.classList.remove('filter-active');
    statusFilter.classList.remove('filter-active');
    sourceFilter.classList.remove('filter-active');
    assignedFilter.classList.remove('filter-active');
    
    updateTable();
    updateSummaryCards();
}

function applyFilters() {
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const sourceFilter = document.getElementById('sourceFilter');
    const assignedFilter = document.getElementById('assignedFilter');
    
    const search = searchInput.value.trim().toLowerCase();
    const status = statusFilter.value.trim();
    const source = sourceFilter.value.trim();
    const assigned = assignedFilter.value.trim();
    
    // Visual feedback for active filters
    if (search) {
        searchInput.classList.add('filter-active');
    } else {
        searchInput.classList.remove('filter-active');
    }
    if (status) {
        statusFilter.classList.add('filter-active');
    } else {
        statusFilter.classList.remove('filter-active');
    }
    if (source) {
        sourceFilter.classList.add('filter-active');
    } else {
        sourceFilter.classList.remove('filter-active');
    }
    if (assigned) {
        assignedFilter.classList.add('filter-active');
    } else {
        assignedFilter.classList.remove('filter-active');
    }
    
    let filtered = sites.filter(site => {
        // Search filter - check multiple fields
        const matchSearch = !search || 
            (site.site_name && site.site_name.toLowerCase().includes(search)) ||
            (site.site_number && site.site_number.toLowerCase().includes(search)) ||
            (site.number_of_supervisor_guards && site.number_of_supervisor_guards.toString().includes(search)) ||
            (site.supervisors && site.supervisors.toLowerCase().includes(search)) ||
            (site.guards && site.guards.toLowerCase().includes(search)) ||
            (site.deployment_date && site.deployment_date.includes(search));
        
        // Status filter - use helper function
        const siteStatus = getSiteStatus(site);
        const matchStatus = !status || siteStatus === status;
        
        // Source filter - not applicable for operations, always match
        const matchSource = !source || true;
        
        // Assigned To filter - for now always match (can be extended later)
        const matchAssigned = !assigned || true;
        
        return matchSearch && matchStatus && matchSource && matchAssigned;
    });
    
    updateTable(filtered);
    // Don't update summary cards with filtered data - they should always show all data
}

function exportToExcel() {
    if (sites.length === 0) {
        customAlert('No data to export!', 'info');
        return;
    }

    // Create workbook
    const wb = XLSX.utils.book_new();
    
    // Prepare data for export
    const exportData = sites.map(site => ({
        'Site Name': site.site_name || '',
        'Site Number': site.site_number || '',
        'Number of Supervisor and Guards': site.number_of_supervisor_guards || '',
        'Date of New Deployment': site.deployment_date || '',
        'Supervisors': site.supervisors || '',
        'Guards': site.guards || ''
    }));

    // Create worksheet
    const ws = XLSX.utils.json_to_sheet(exportData);
    
    // Set column widths
    const colWidths = [
        { wch: 20 }, // Site Name
        { wch: 15 }, // Site Number
        { wch: 30 }, // Number of Supervisor and Guards
        { wch: 22 }, // Date of New Deployment
        { wch: 25 }, // Supervisors
        { wch: 25 }  // Guards
    ];
    ws['!cols'] = colWidths;

    // Add worksheet to workbook
    XLSX.utils.book_append_sheet(wb, ws, 'Sites');

    // Generate filename with current date
    const filename = `Operations_Sites_${new Date().toISOString().split('T')[0]}.xlsx`;

    // Write file
    XLSX.writeFile(wb, filename);
    
    customAlert(`Exported ${sites.length} site(s) to Excel successfully!`, 'success');
}

function importExcel() {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = '.xlsx,.xls';
    input.onchange = function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            try {
                const data = new Uint8Array(e.target.result);
                const workbook = XLSX.read(data, { type: 'array' });
                const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
                const jsonData = XLSX.utils.sheet_to_json(firstSheet);

                if (jsonData.length === 0) {
                    customAlert('No data found in the Excel file!', 'info');
                    return;
                }

                // Convert imported data to site format
                const importedSites = jsonData.map((row, index) => ({
                    id: Date.now() + index,
                    site_name: row['Site Name'] || '',
                    site_number: row['Site Number'] || '',
                    number_of_supervisor_guards: row['Number of Supervisor and Guards'] || '',
                    deployment_date: row['Date of New Deployment'] || '',
                    supervisors: row['Supervisors'] || '',
                    guards: row['Guards'] || '',
                    created_at: new Date().toISOString()
                }));

                // Add imported sites to existing sites
                sites = [...sites, ...importedSites];
                localStorage.setItem('operations_sites', JSON.stringify(sites));
                updateTable();
                updateSummaryCards();
                customAlert(`Successfully imported ${importedSites.length} site(s)!`, 'success');
            } catch (error) {
                customAlert('Error importing Excel file: ' + error.message, 'error');
                console.error(error);
            }
        };
        reader.readAsArrayBuffer(file);
    };
    input.click();
}

document.getElementById('siteForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const siteData = {
        id: editingId || Date.now(),
        site_name: document.getElementById('site_name').value,
        site_number: document.getElementById('site_number').value,
        number_of_supervisor_guards: document.getElementById('number_of_supervisor_guards').value,
        deployment_date: document.getElementById('deployment_date').value,
        supervisors: document.getElementById('supervisors').value,
        guards: document.getElementById('guards').value,
        created_at: editingId ? sites.find(s => s.id === editingId).created_at : new Date().toISOString()
    };
    
    if (editingId) {
        const index = sites.findIndex(s => s.id === editingId);
        sites[index] = siteData;
    } else {
        sites.push(siteData);
    }
    
    localStorage.setItem('operations_sites', JSON.stringify(sites));
    // Clear filters and show all data after add/edit
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('sourceFilter').value = '';
    document.getElementById('assignedFilter').value = '';
    updateTable();
    updateSummaryCards();
    closeModal();
    customAlert(editingId ? 'Site updated successfully!' : 'Site added successfully!', 'success');
});

// Debounce function for search input
let searchTimeout;
function debounceSearch() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(applyFilters, 300);
}

// Initialize event listeners and data
function initializePage() {
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const sourceFilter = document.getElementById('sourceFilter');
    const assignedFilter = document.getElementById('assignedFilter');
    
    if (searchInput) {
        searchInput.addEventListener('input', debounceSearch);
        searchInput.addEventListener('keyup', debounceSearch);
    }
    if (statusFilter) {
        statusFilter.addEventListener('change', applyFilters);
    }
    if (sourceFilter) {
        sourceFilter.addEventListener('change', applyFilters);
    }
    if (assignedFilter) {
        assignedFilter.addEventListener('change', applyFilters);
    }
    
    // Initialize on page load
    updateTable();
    updateSummaryCards();
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializePage);
} else {
    // DOM is already loaded
    initializePage();
}

// Initialize theme
document.addEventListener('DOMContentLoaded', function() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
});
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
@endsection
