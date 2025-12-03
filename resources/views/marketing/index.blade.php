@extends('layouts.app')

@section('title', 'Marketing')
@section('page-title', 'Marketing')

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
        display: flex;
        align-items: center;
        gap: 15px;
        transition: background-color 0.3s;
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
    .summary-icon.converted { background: #fff9c4; }
    [data-theme="dark"] .summary-icon.total { background: rgba(33, 150, 243, 0.2); }
    [data-theme="dark"] .summary-icon.new { background: rgba(255, 152, 0, 0.2); }
    [data-theme="dark"] .summary-icon.contacted { background: rgba(156, 39, 176, 0.2); }
    [data-theme="dark"] .summary-icon.qualified { background: rgba(76, 175, 80, 0.2); }
    [data-theme="dark"] .summary-icon.converted { background: rgba(255, 235, 59, 0.2); }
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
        margin-bottom: 30px;
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: end;
        transition: background-color 0.3s;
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
        border-radius: 6px;
        font-size: 14px;
        background: var(--input-bg);
        color: var(--text-primary);
        transition: all 0.3s;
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
        overflow-x: auto;
        transition: background-color 0.3s;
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
    .lead-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .lead-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 16px;
    }
    .lead-details h4 {
        margin: 0;
        font-size: 14px;
        color: var(--text-primary);
        font-weight: 600;
        transition: color 0.3s;
    }
    .lead-details p {
        margin: 2px 0 0 0;
        font-size: 12px;
        color: var(--text-tertiary);
        transition: color 0.3s;
    }
    .contact-info {
        font-size: 13px;
        color: var(--text-primary);
    }
    .contact-info div {
        margin-bottom: 3px;
    }
    .badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .badge-source-website { background: #e3f2fd; color: #1976d2; }
    .badge-source-referral { background: #fff3e0; color: #f57c00; }
    .badge-source-coldcall { background: #e3f2fd; color: #1976d2; }
    .badge-source-indiamart { background: #fff3e0; color: #f57c00; }
    .badge-source-meta { background: #f3e5f5; color: #7b1fa2; }
    .badge-source-justdial { background: #e3f2fd; color: #1976d2; }
    .badge-status-converted { background: #e8f5e9; color: #2e7d32; }
    .badge-status-contacted { background: #fff9c4; color: #f57f17; }
    .badge-status-new { background: #e3f2fd; color: #1976d2; }
    .badge-status-qualified { background: #e8f5e9; color: #2e7d32; }
    .badge-status-proposal { background: #f3e5f5; color: #7b1fa2; }
    .badge-status-negotiation { background: #fff3e0; color: #f57c00; }
    .badge-status-lost { background: #ffebee; color: #c62828; }
    .badge-status-deployed { background: #fff9c4; color: #f57f17; }
    .badge-priority-medium { background: #e3f2fd; color: #1976d2; }
    .badge-priority-high { background: #fff3e0; color: #f57c00; }
    .badge-priority-urgent { background: #ffebee; color: #c62828; }
    .badge-priority-low { background: #e8f5e9; color: #2e7d32; }
    .value {
        font-weight: 600;
        color: var(--text-primary);
        transition: color 0.3s;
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
    @media (max-width: 768px) {
        .modal {
            left: 0;
            width: 100%;
        }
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
        border-radius: 8px;
        padding: 25px;
        margin-bottom: 25px;
        transition: background-color 0.3s;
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
        transition: color 0.3s;
        font-size: 14px;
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
    @media (max-width: 768px) {
        .view-popup-grid {
            grid-template-columns: 1fr;
        }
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
</style>

<div class="dashboard-header">
    <div class="header-content" style="display: flex; align-items: center; gap: 15px;">
        <div>
            <h1>Marketing Management</h1>
            <p>Manage your clients, follow-ups, and deployments</p>
        </div>
    </div>
    <div class="header-actions">
        <button class="btn-import" onclick="exportToExcel()">
            <span>📥</span> Export to Excel
        </button>
        <button class="btn-add" onclick="openAddModal()">
            <span>+</span> Add New Client
        </button>
    </div>
</div>

<div class="summary-cards">
    <div class="summary-card">
        <div class="summary-icon total">👥</div>
        <div class="summary-content">
            <h3 id="totalCount">0</h3>
            <p>Total Clients</p>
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
        <div class="summary-icon converted">💰</div>
        <div class="summary-content">
            <h3 id="deployedCount">0</h3>
            <p>Deployed</p>
        </div>
    </div>
</div>

<div class="filters-section">
    <div class="filter-group">
        <label>Search</label>
        <input type="text" id="searchInput" placeholder="Search clients...">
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
    <table id="clientsTable">
        <thead>
            <tr>
                <th>CLIENT</th>
                <th>CONTACT</th>
                <th>SOURCE</th>
                <th>STATUS</th>
                <th>PRIORITY</th>
                <th>FOLLOW UP</th>
                <th>DEPLOYMENT</th>
                <th>SITE</th>
                <th>VALUE</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody id="clientsTableBody">
            <tr>
                <td colspan="10" style="text-align: center; padding: 40px; color: #999;">No clients added yet</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Add/Edit Modal -->
<div id="clientModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h2 id="modalTitle">Add New Client</h2>
                <p style="color: #666; font-size: 14px; margin: 5px 0 0 0;">Create a new client record</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
        </div>
        <div style="flex: 1; overflow-y: auto; padding: 30px; background: #f5f5f5;">
        <form id="clientForm">
            <!-- Client Information Section -->
            <div class="form-section-box">
                <h3 class="section-title-form">Client Information</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Client Name <span style="color: red;">*</span></label>
                        <input type="text" id="client_name" required>
                    </div>
                    <div class="form-group">
                        <label>Contact Number <span style="color: red;">*</span></label>
                        <input type="tel" id="phone_number" required>
                    </div>
                    <div class="form-group">
                        <label>Contact Person <span style="color: red;">*</span></label>
                        <input type="text" id="contact_person" required>
                    </div>
                </div>
            </div>

            <!-- Address Information Section -->
            <div class="form-section-box">
                <h3 class="section-title-form">Address Information</h3>
                <div class="form-grid">
                    <div class="form-group" style="grid-column: span 3;">
                        <label>Address</label>
                        <textarea id="address" rows="3" placeholder="Enter full address"></textarea>
                    </div>
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" id="city">
                    </div>
                    <div class="form-group">
                        <label>State</label>
                        <input type="text" id="state">
                    </div>
                    <div class="form-group">
                        <label>Pincode</label>
                        <input type="text" id="pincode" placeholder="123456" maxlength="6" onblur="fetchCityState(this.value)">
                        <small id="pincode-loading" style="display: none; color: #667eea; font-size: 12px;">Fetching...</small>
                        <small id="pincode-error" style="display: none; color: #e74c3c; font-size: 12px;"></small>
                    </div>
                </div>
            </div>

            <!-- Business Information Section -->
            <div class="form-section-box">
                <h3 class="section-title-form">Business Information</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Industry</label>
                        <select id="industry">
                            <option value="">Select Industry</option>
                            <option value="security">Security Services</option>
                            <option value="retail">Retail</option>
                            <option value="corporate">Corporate</option>
                            <option value="residential">Residential</option>
                            <option value="industrial">Industrial</option>
                            <option value="hospitality">Hospitality</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Estimated Value (₹)</label>
                        <input type="number" id="value" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label>Priority</label>
                        <select id="priority">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Expected Close Date</label>
                        <input type="date" id="expected_close_date">
                    </div>
                </div>
            </div>

            <!-- Follow Up and Date Section -->
            <div class="form-section-box">
                <h3 class="section-title-form">Follow Up and Date</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Follow Up and Date</label>
                        <input type="date" id="followup_date">
                    </div>
                    <div class="form-group" style="grid-column: span 3;">
                        <label>Follow Up Notes</label>
                        <textarea id="followup_notes" rows="3" placeholder="Add any notes about the follow-up"></textarea>
                    </div>
                </div>
            </div>

            <!-- New Deployment Section -->
            <div class="form-section-box">
                <h3 class="section-title-form">New Deployment</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Date of New Deployment</label>
                        <input type="date" id="deployment_date">
                    </div>
                    <div class="form-group">
                        <label>Site Name</label>
                        <input type="text" id="site_name" placeholder="Site Name">
                    </div>
                    <div class="form-group">
                        <label>Number</label>
                        <input type="text" id="site_number" placeholder="Site Number">
                    </div>
                    <div class="form-group">
                        <label>Supervisors </label>
                        <input type="text" id="supervisors" placeholder="Supervisors">
                    </div>
                    <div class="form-group">
                        <label>Guards</label>
                        <input type="text" id="guards" placeholder="Guards">
                    </div>
                </div>
            </div>

            <!-- Additional Information Section -->
            <div class="form-section-box">
                <h3 class="section-title-form">Additional Information</h3>
                <div class="form-grid">
                    <div class="form-group" style="grid-column: span 4;">
                        <label>Notes</label>
                        <textarea id="additional_notes" rows="4" placeholder="Any additional information"></textarea>
                    </div>
                </div>
            </div>

        </form>
        </div>
        <div class="form-actions">
            <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
            <button type="submit" form="clientForm" class="btn-save">Save Client</button>
        </div>
    </div>
</div>

<!-- View Popup Modal -->
<div id="viewPopup" class="view-popup-overlay">
    <div class="view-popup">
        <div class="view-popup-header">
            Client Details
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
let clients = JSON.parse(localStorage.getItem('marketing_clients') || '[]');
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
if (clients.length === 0) {
    const sampleClients = [
        {
            id: 1,
            client_name: 'TechCorp Industries',
            contact_person: 'Rajesh Kumar',
            phone_number: '9876543210',
            email: 'rajesh@techcorp.com',
            address: '123 Business Park, Sector 18',
            city: 'Noida',
            state: 'Uttar Pradesh',
            pincode: '201301',
            industry: 'IT Services',
            source: 'website',
            value: '500000',
            priority: 'High',
            expected_close_date: '2025-01-15',
            followup_date: '2025-01-10',
            followup_notes: 'Initial discussion completed, proposal sent',
            deployment_date: '2025-01-20',
            site_name: 'TechCorp Main Office',
            site_number: 'TC-001',
            supervisors: '2',
            guards: '8',
            additional_notes: '24/7 security required'
        },
        {
            id: 2,
            client_name: 'Mega Mall Pvt Ltd',
            contact_person: 'Priya Sharma',
            phone_number: '9876543211',
            email: 'priya@megamall.com',
            address: '456 Shopping Complex, MG Road',
            city: 'Delhi',
            state: 'Delhi',
            pincode: '110001',
            industry: 'Retail',
            source: 'referral',
            value: '800000',
            priority: 'High',
            expected_close_date: '2025-01-25',
            followup_date: '2025-01-12',
            followup_notes: 'Site visit scheduled',
            deployment_date: '2025-01-25',
            site_name: 'Mega Mall',
            site_number: 'MM-001',
            supervisors: '3',
            guards: '12',
            additional_notes: 'Large area coverage needed'
        },
        {
            id: 3,
            client_name: 'Green Valley Residency',
            contact_person: 'Amit Patel',
            phone_number: '9876543212',
            email: 'amit@greenvalley.com',
            address: '789 Residential Complex, Phase 2',
            city: 'Gurgaon',
            state: 'Haryana',
            pincode: '122002',
            industry: 'Real Estate',
            source: 'coldcall',
            value: '600000',
            priority: 'Medium',
            expected_close_date: '2025-02-01',
            followup_date: '2025-01-15',
            followup_notes: 'Waiting for approval',
            deployment_date: '',
            site_name: 'Green Valley',
            site_number: 'GV-001',
            supervisors: '',
            guards: '',
            additional_notes: 'Residential security services'
        },
        {
            id: 4,
            client_name: 'City Hospital',
            contact_person: 'Dr. Sunita Verma',
            phone_number: '9876543213',
            email: 'sunita@cityhospital.com',
            address: '321 Medical Complex, Sector 44',
            city: 'Noida',
            state: 'Uttar Pradesh',
            pincode: '201301',
            industry: 'Healthcare',
            source: 'website',
            value: '700000',
            priority: 'Urgent',
            expected_close_date: '2025-01-20',
            followup_date: '2025-01-18',
            followup_notes: 'Urgent requirement, need immediate deployment',
            deployment_date: '2025-01-22',
            site_name: 'City Hospital Main',
            site_number: 'CH-001',
            supervisors: '3',
            guards: '12',
            additional_notes: '24/7 security with medical emergency protocols'
        },
        {
            id: 5,
            client_name: 'Industrial Park Ltd',
            contact_person: 'Vikram Singh',
            phone_number: '9876543214',
            email: 'vikram@industrialpark.com',
            address: '654 Industrial Area, Phase 3',
            city: 'Gurgaon',
            state: 'Haryana',
            pincode: '122015',
            industry: 'Manufacturing',
            source: 'indiamart',
            value: '900000',
            priority: 'Medium',
            expected_close_date: '2025-02-10',
            followup_date: '2025-01-20',
            followup_notes: 'Proposal under review',
            deployment_date: '',
            site_name: 'Industrial Park',
            site_number: 'IP-001',
            supervisors: '',
            guards: '',
            additional_notes: 'Multiple entry points, need comprehensive security'
        },
        {
            id: 6,
            client_name: 'Metro Station Complex',
            contact_person: 'Anil Mehta',
            phone_number: '9876543215',
            email: 'anil@metro.com',
            address: '789 Transport Hub, Sector 62',
            city: 'Noida',
            state: 'Uttar Pradesh',
            pincode: '201301',
            industry: 'Transportation',
            source: 'referral',
            value: '750000',
            priority: 'High',
            expected_close_date: '2025-02-05',
            followup_date: '2025-01-22',
            followup_notes: 'Follow-up meeting scheduled',
            deployment_date: '',
            site_name: 'Metro Station',
            site_number: 'MS-001',
            supervisors: '',
            guards: '',
            additional_notes: 'High traffic area, need experienced guards'
        },
        {
            id: 7,
            client_name: 'Educational Institute',
            contact_person: 'Prof. Meera Joshi',
            phone_number: '9876543216',
            email: 'meera@eduinst.com',
            address: '456 Education Campus, Sector 50',
            city: 'Noida',
            state: 'Uttar Pradesh',
            pincode: '201301',
            industry: 'Education',
            source: 'website',
            value: '550000',
            priority: 'Medium',
            expected_close_date: '2025-02-15',
            followup_date: '2025-01-25',
            followup_notes: 'Initial contact made',
            deployment_date: '',
            site_name: 'Education Campus',
            site_number: 'EC-001',
            supervisors: '',
            guards: '',
            additional_notes: 'Student safety is priority'
        },
        {
            id: 8,
            client_name: 'Banking Corporation',
            contact_person: 'Ramesh Agarwal',
            phone_number: '9876543217',
            email: 'ramesh@bankcorp.com',
            address: '123 Financial District, Connaught Place',
            city: 'Delhi',
            state: 'Delhi',
            pincode: '110001',
            industry: 'Banking',
            source: 'referral',
            value: '1000000',
            priority: 'Urgent',
            expected_close_date: '2025-01-30',
            followup_date: '2025-01-28',
            followup_notes: 'High security requirements discussed',
            deployment_date: '2025-02-01',
            site_name: 'Bank Headquarters',
            site_number: 'BH-001',
            supervisors: '4',
            guards: '16',
            additional_notes: 'Maximum security protocols required'
        }
    ];
    localStorage.setItem('marketing_clients', JSON.stringify(sampleClients));
    clients = sampleClients;
}

// Helper function to determine client status
function getClientStatus(client) {
    if (!client) return 'new';
    
    if (client.status && ['new', 'contacted', 'qualified', 'deployed'].includes(client.status)) {
        return client.status;
    }
    
    // Determine status based on data
    if (client.deployment_date && client.supervisors && client.guards) {
        return 'deployed';
    } else if (client.followup_date) {
        return 'contacted';
    } else if (client.value && parseInt(client.value) > 0) {
        return 'qualified';
    }
    return 'new';
}

function updateSummaryCards() {
    // Always count all clients, not filtered ones
    if (!clients || !Array.isArray(clients)) {
        clients = [];
    }
    
    const total = clients.length;
    
    let newCount = 0;
    let contactedCount = 0;
    let qualifiedCount = 0;
    let deployedCount = 0;
    
    clients.forEach(client => {
        if (!client) return;
        const status = getClientStatus(client);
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

function updateTable(filteredClients = null) {
    const tbody = document.getElementById('clientsTableBody');
    if (!tbody) return;
    
    const displayClients = filteredClients || clients;
    
    if (!displayClients || displayClients.length === 0) {
        tbody.innerHTML = '<tr><td colspan="10" style="text-align: center; padding: 40px; color: #999;">No clients found</td></tr>';
        return;
    }
    
    tbody.innerHTML = displayClients.map(client => {
        if (!client || !client.client_name) return '';
        
        const initial = (client.client_name && client.client_name.length > 0) ? client.client_name.charAt(0).toUpperCase() : '?';
        const value = client.value ? `₹${parseInt(client.value).toLocaleString('en-IN')}` : '-';
        const clientStatus = getClientStatus(client);
        
        return `
            <tr>
                <td>
                    <div class="lead-info">
                        <div class="lead-avatar">${initial}</div>
                        <div class="lead-details">
                            <h4>${client.client_name || 'N/A'}</h4>
                            <p>${client.contact_person || '-'}</p>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="contact-info">
                        <div>${client.phone_number || '-'}</div>
                        <div style="color: #999;">${client.email || '-'}</div>
                    </div>
                </td>
                <td><span class="badge badge-source-${client.source || 'website'}">${(client.source || 'website').replace('call', ' Call')}</span></td>
                <td><span class="badge badge-status-${clientStatus}">${clientStatus.charAt(0).toUpperCase() + clientStatus.slice(1)}</span></td>
                <td><span class="badge badge-priority-${client.priority || 'medium'}">${(client.priority || 'medium').charAt(0).toUpperCase() + (client.priority || 'medium').slice(1)}</span></td>
                <td>${formatDate(client.followup_date) || '-'}</td>
                <td>${formatDate(client.deployment_date) || '-'}</td>
                <td>${client.site_name ? `${client.site_name} (${client.site_number || 'N/A'})` : '-'}</td>
                <td class="value">${value}</td>
                <td>
                    <div class="actions">
                        <a class="action-link" onclick="viewClient(${client.id})">View</a>
                        <a class="action-link" onclick="editClient(${client.id})">Edit</a>
                        <a class="action-link delete" onclick="deleteClient(${client.id})">Delete</a>
                    </div>
                </td>
            </tr>
        `;
    }).filter(row => row !== '').join('');
}

function openAddModal() {
    editingId = null;
    document.getElementById('modalTitle').textContent = 'Add New Client';
    document.getElementById('clientForm').reset();
    document.getElementById('clientModal').classList.add('active');
}

function closeModal() {
    document.getElementById('clientModal').classList.remove('active');
    editingId = null;
}

function editClient(id) {
    const client = clients.find(c => c.id === id);
    if (!client) return;
    
    editingId = id;
    document.getElementById('modalTitle').textContent = 'Edit Client';
    document.getElementById('client_name').value = client.client_name || '';
    document.getElementById('contact_person').value = client.contact_person || '';
    document.getElementById('phone_number').value = client.phone_number || '';
    document.getElementById('address').value = client.address || '';
    document.getElementById('city').value = client.city || '';
    document.getElementById('state').value = client.state || '';
    document.getElementById('pincode').value = client.pincode || '';
    document.getElementById('industry').value = client.industry || '';
    document.getElementById('priority').value = client.priority || 'low';
    document.getElementById('value').value = client.value || '';
    document.getElementById('expected_close_date').value = client.expected_close_date || '';
    document.getElementById('followup_date').value = client.followup_date || '';
    document.getElementById('followup_notes').value = client.followup_notes || '';
    document.getElementById('deployment_date').value = client.deployment_date || '';
    document.getElementById('site_name').value = client.site_name || '';
    document.getElementById('site_number').value = client.site_number || '';
    document.getElementById('supervisors').value = client.supervisors || '';
    document.getElementById('guards').value = client.guards || '';
    document.getElementById('additional_notes').value = client.additional_notes || '';
    
    document.getElementById('clientModal').classList.add('active');
}

function viewClient(id) {
    const client = clients.find(c => c.id === id);
    if (!client) return;
    
    const content = document.getElementById('viewPopupContent');
    content.innerHTML = `
        <table class="view-popup-table">
            <tr>
                <td>CLIENT</td>
                <td>${client.client_name || 'N/A'}</td>
            </tr>
            <tr>
                <td>CONTACT</td>
                <td>${client.contact_person || 'N/A'}</td>
            </tr>
            <tr>
                <td>PHONE</td>
                <td>${client.phone_number || 'N/A'}</td>
            </tr>
            <tr>
                <td>EMAIL</td>
                <td>${client.email || 'N/A'}</td>
            </tr>
            <tr>
                <td>ADDRESS</td>
                <td>${client.address || 'N/A'}</td>
            </tr>
            <tr>
                <td>CITY</td>
                <td>${client.city || 'N/A'}</td>
            </tr>
            <tr>
                <td>STATE</td>
                <td>${client.state || 'N/A'}</td>
            </tr>
            <tr>
                <td>PINCODE</td>
                <td>${client.pincode || 'N/A'}</td>
            </tr>
            <tr>
                <td>INDUSTRY</td>
                <td>${client.industry || 'N/A'}</td>
            </tr>
            <tr>
                <td>SOURCE</td>
                <td>${client.source || 'N/A'}</td>
            </tr>
            <tr>
                <td>STATUS</td>
                <td>${client.status || 'N/A'}</td>
            </tr>
            <tr>
                <td>PRIORITY</td>
                <td>${client.priority ? client.priority.charAt(0).toUpperCase() + client.priority.slice(1) : 'N/A'}</td>
            </tr>
            <tr>
                <td>VALUE</td>
                <td>${client.value ? '₹' + parseInt(client.value).toLocaleString('en-IN') : 'N/A'}</td>
            </tr>
            <tr>
                <td>EXPECTED CLOSE DATE</td>
                <td>${formatDate(client.expected_close_date) || 'N/A'}</td>
            </tr>
            <tr>
                <td>FOLLOW UP</td>
                <td>${formatDate(client.followup_date) || 'N/A'}</td>
            </tr>
            <tr>
                <td>NOTES</td>
                <td>${client.followup_notes || 'N/A'}</td>
            </tr>
            <tr>
                <td>DEPLOYMENT</td>
                <td>${formatDate(client.deployment_date) || 'N/A'}</td>
            </tr>
            <tr>
                <td>SITE</td>
                <td>${client.site_name || 'N/A'} ${client.site_number ? '(' + client.site_number + ')' : ''}</td>
            </tr>
            <tr>
                <td>SUPERVISORS</td>
                <td>${client.supervisors || 'N/A'}</td>
            </tr>
            <tr>
                <td>GUARDS</td>
                <td>${client.guards || 'N/A'}</td>
            </tr>
            ${client.additional_notes ? `
            <tr>
                <td>ADDITIONAL NOTES</td>
                <td>${client.additional_notes}</td>
            </tr>
            ` : ''}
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

async function deleteClient(id) {
    const confirmed = await showConfirmDialog('Are you sure you want to delete this client?', 'Delete Client', 'Delete');
    if (confirmed) {
        clients = clients.filter(c => c.id !== id);
        localStorage.setItem('marketing_clients', JSON.stringify(clients));
        // Clear filters and show all data after delete
        document.getElementById('searchInput').value = '';
        document.getElementById('statusFilter').value = '';
        document.getElementById('sourceFilter').value = '';
        updateTable();
        updateSummaryCards();
        customAlert('Client deleted successfully!', 'success');
    }
}

document.getElementById('clientForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const existingClient = editingId ? clients.find(c => c.id === editingId) : null;
    const clientData = {
        id: editingId || Date.now(),
        client_name: document.getElementById('client_name').value,
        contact_person: document.getElementById('contact_person').value,
        phone_number: document.getElementById('phone_number').value,
        email: existingClient?.email || '',
        address: document.getElementById('address').value,
        city: document.getElementById('city').value,
        state: document.getElementById('state').value,
        pincode: document.getElementById('pincode').value,
        industry: document.getElementById('industry').value,
        source: existingClient?.source || 'website',
        priority: document.getElementById('priority').value,
        value: document.getElementById('value').value,
        expected_close_date: document.getElementById('expected_close_date').value,
        followup_date: document.getElementById('followup_date').value,
        followup_notes: document.getElementById('followup_notes').value,
        deployment_date: document.getElementById('deployment_date').value,
        site_name: document.getElementById('site_name').value,
        site_number: document.getElementById('site_number').value,
        supervisors: document.getElementById('supervisors').value,
        guards: document.getElementById('guards').value,
        additional_notes: document.getElementById('additional_notes').value,
        created_at: existingClient?.created_at || new Date().toISOString()
    };
    
    if (editingId) {
        const index = clients.findIndex(c => c.id === editingId);
        clients[index] = clientData;
    } else {
        clients.push(clientData);
    }
    
    localStorage.setItem('marketing_clients', JSON.stringify(clients));
    // Clear filters and show all data after add/edit
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('sourceFilter').value = '';
    updateTable();
    updateSummaryCards();
    closeModal();
});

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
    
    let filtered = clients.filter(client => {
        // Search filter - check multiple fields
        const matchSearch = !search || 
            (client.client_name && client.client_name.toLowerCase().includes(search)) ||
            (client.contact_person && client.contact_person.toLowerCase().includes(search)) ||
            (client.phone_number && client.phone_number.toString().includes(search)) ||
            (client.email && client.email.toLowerCase().includes(search)) ||
            (client.address && client.address.toLowerCase().includes(search)) ||
            (client.city && client.city.toLowerCase().includes(search)) ||
            (client.state && client.state.toLowerCase().includes(search)) ||
            (client.pincode && client.pincode.toString().includes(search)) ||
            (client.industry && client.industry.toLowerCase().includes(search)) ||
            (client.site_name && client.site_name.toLowerCase().includes(search)) ||
            (client.site_number && client.site_number.toLowerCase().includes(search));
        
        // Status filter - use helper function
        const clientStatus = getClientStatus(client);
        const matchStatus = !status || clientStatus === status;
        
        // Source filter - check actual source value
        const clientSource = (client.source || 'website').toLowerCase();
        const matchSource = !source || clientSource === source.toLowerCase();
        
        // Assigned To filter - for now always match (can be extended later)
        const matchAssigned = !assigned || true;
        
        return matchSearch && matchStatus && matchSource && matchAssigned;
    });
    
    updateTable(filtered);
    // Don't update summary cards with filtered data - they should always show all data
}

function exportToExcel() {
    if (clients.length === 0) {
        customAlert('No data to export!', 'info');
        return;
    }

    // Create workbook
    const wb = XLSX.utils.book_new();
    
    // Prepare data for export
    const exportData = clients.map(client => ({
        'Client Name': client.client_name || '',
        'Contact Person': client.contact_person || '',
        'Phone Number': client.phone_number || '',
        'Email': client.email || '',
        'Company': client.company || '',
        'Source': client.source || '',
        'Status': client.status || '',
        'Priority': client.priority || '',
        'Value (₹)': client.value || '',
        'Address': client.address || '',
        'City': client.city || '',
        'State': client.state || '',
        'Pincode': client.pincode || '',
        'Industry': client.industry || '',
        'Expected Close Date': client.expected_close_date || '',
        'Follow Up Date': client.followup_date || '',
        'Follow Up Notes': client.followup_notes || '',
        'Deployment Date': client.deployment_date || '',
        'Site Name': client.site_name || '',
        'Site Number': client.site_number || '',
        'Supervisors': client.supervisors || '',
        'Guards': client.guards || '',
        'Additional Notes': client.additional_notes || ''
    }));

    // Create worksheet
    const ws = XLSX.utils.json_to_sheet(exportData);
    
    // Set column widths
    const colWidths = [
        { wch: 20 }, // Client Name
        { wch: 18 }, // Contact Person
        { wch: 15 }, // Phone Number
        { wch: 25 }, // Email
        { wch: 20 }, // Company
        { wch: 12 }, // Source
        { wch: 12 }, // Status
        { wch: 10 }, // Priority
        { wch: 12 }, // Value
        { wch: 30 }, // Address
        { wch: 15 }, // City
        { wch: 15 }, // State
        { wch: 10 }, // Pincode
        { wch: 15 }, // Industry
        { wch: 18 }, // Expected Close Date
        { wch: 15 }, // Follow Up Date
        { wch: 30 }, // Follow Up Notes
        { wch: 18 }, // Deployment Date
        { wch: 20 }, // Site Name
        { wch: 12 }, // Site Number
        { wch: 20 }, // Supervisors
        { wch: 20 }, // Guards
        { wch: 30 }  // Additional Notes
    ];
    ws['!cols'] = colWidths;

    // Add worksheet to workbook
    XLSX.utils.book_append_sheet(wb, ws, 'Clients');

    // Generate filename with current date
    const filename = `Marketing_Clients_${new Date().toISOString().split('T')[0]}.xlsx`;

    // Write file
    XLSX.writeFile(wb, filename);
    
    customAlert(`Exported ${clients.length} client(s) to Excel successfully!`, 'success');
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

                // Convert imported data to client format
                const importedClients = jsonData.map((row, index) => ({
                    id: Date.now() + index,
                    client_name: row['Client Name'] || '',
                    contact_person: row['Contact Person'] || '',
                    phone_number: row['Phone Number'] || '',
                    email: row['Email'] || '',
                    company: row['Company'] || '',
                    source: row['Source'] || 'website',
                    status: row['Status'] || 'new',
                    priority: row['Priority'] || 'medium',
                    value: row['Value (₹)'] || '',
                    address: row['Address'] || '',
                    city: row['City'] || '',
                    state: row['State'] || '',
                    pincode: row['Pincode'] || '',
                    industry: row['Industry'] || '',
                    expected_close_date: row['Expected Close Date'] || '',
                    followup_date: row['Follow Up Date'] || '',
                    followup_notes: row['Follow Up Notes'] || '',
                    deployment_date: row['Deployment Date'] || '',
                    site_name: row['Site Name'] || '',
                    site_number: row['Site Number'] || '',
                    supervisors: row['Supervisors'] || '',
                    guards: row['Guards'] || '',
                    additional_notes: row['Additional Notes'] || '',
                    created_at: new Date().toISOString()
                }));

                // Add imported clients to existing clients
                clients = [...clients, ...importedClients];
                localStorage.setItem('marketing_clients', JSON.stringify(clients));
                updateTable();
                updateSummaryCards();
                customAlert(`Successfully imported ${importedClients.length} client(s)!`, 'success');
            } catch (error) {
                customAlert('Error importing Excel file: ' + error.message, 'error');
                console.error(error);
            }
        };
        reader.readAsArrayBuffer(file);
    };
    input.click();
}

// Fetch City and State from Pincode
async function fetchCityState(pincode) {
    const cityInput = document.getElementById('city');
    const stateInput = document.getElementById('state');
    const loadingEl = document.getElementById('pincode-loading');
    const errorEl = document.getElementById('pincode-error');
    
    // Reset error message
    errorEl.style.display = 'none';
    errorEl.textContent = '';
    
    // Validate pincode
    if (!pincode || pincode.length !== 6 || !/^\d+$/.test(pincode)) {
        if (pincode.length > 0) {
            errorEl.textContent = 'Please enter a valid 6-digit pincode';
            errorEl.style.display = 'block';
        }
        return;
    }
    
    // Show loading
    loadingEl.style.display = 'block';
    
    try {
        // Using Indian Pincode API
        const response = await fetch(`https://api.postalpincode.in/pincode/${pincode}`);
        const data = await response.json();
        
        loadingEl.style.display = 'none';
        
        if (data && data[0] && data[0].Status === 'Success' && data[0].PostOffice && data[0].PostOffice.length > 0) {
            const postOffice = data[0].PostOffice[0];
            cityInput.value = postOffice.District || postOffice.Name || '';
            stateInput.value = postOffice.State || '';
            errorEl.style.display = 'none';
        } else {
            errorEl.textContent = 'Pincode not found. Please enter manually.';
            errorEl.style.display = 'block';
        }
    } catch (error) {
        loadingEl.style.display = 'none';
        errorEl.textContent = 'Unable to fetch details. Please enter manually.';
        errorEl.style.display = 'block';
        console.error('Error fetching pincode data:', error);
    }
}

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
