@extends('layouts.app')

@section('title', 'HR')
@section('page-title', 'HR Management')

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
    .summary-icon.onleave { background: #fff3e0; }
    .summary-icon.new { background: #f3e5f5; }
    .summary-icon.terminated { background: #ffebee; }
    [data-theme="dark"] .summary-icon.total { background: rgba(33, 150, 243, 0.2); }
    [data-theme="dark"] .summary-icon.active { background: rgba(76, 175, 80, 0.2); }
    [data-theme="dark"] .summary-icon.onleave { background: rgba(255, 152, 0, 0.2); }
    [data-theme="dark"] .summary-icon.new { background: rgba(156, 39, 176, 0.2); }
    [data-theme="dark"] .summary-icon.terminated { background: rgba(244, 67, 54, 0.2); }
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
    .employee-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .employee-avatar {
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
    .employee-details h4 {
        margin: 0;
        font-size: 14px;
        color: var(--text-primary);
        font-weight: 600;
        transition: color 0.3s;
    }
    .employee-details p {
        margin: 2px 0 0 0;
        font-size: 12px;
        color: var(--text-tertiary);
        transition: color 0.3s;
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
    .badge-status-onleave { background: #fff3e0; color: #f57c00; }
    .badge-status-new { background: #f3e5f5; color: #7b1fa2; }
    .badge-status-terminated { background: #ffebee; color: #c62828; }
    .badge-status-pending { background: #fff3e0; color: #f57c00; }
    .badge-status-approved { background: #e8f5e9; color: #2e7d32; }
    .badge-status-paid { background: #e3f2fd; color: #1976d2; }
    .badge-department-security { background: #e3f2fd; color: #1976d2; }
    .badge-department-supervision { background: #fff3e0; color: #f57c00; }
    .badge-department-management { background: #f3e5f5; color: #7b1fa2; }
    .badge-department-admin { background: #e8f5e9; color: #2e7d32; }
    [data-theme="dark"] .badge-status-active { background: rgba(76, 175, 80, 0.3); color: #81c784; }
    [data-theme="dark"] .badge-status-onleave { background: rgba(255, 152, 0, 0.3); color: #ffb74d; }
    [data-theme="dark"] .badge-status-new { background: rgba(156, 39, 176, 0.3); color: #ba68c8; }
    [data-theme="dark"] .badge-status-terminated { background: rgba(244, 67, 54, 0.3); color: #e57373; }
    [data-theme="dark"] .badge-status-pending { background: rgba(255, 152, 0, 0.3); color: #ffb74d; }
    [data-theme="dark"] .badge-status-approved { background: rgba(76, 175, 80, 0.3); color: #81c784; }
    [data-theme="dark"] .badge-status-paid { background: rgba(33, 150, 243, 0.3); color: #64b5f6; }
    [data-theme="dark"] .badge-department-security { background: rgba(33, 150, 243, 0.3); color: #64b5f6; }
    [data-theme="dark"] .badge-department-supervision { background: rgba(255, 152, 0, 0.3); color: #ffb74d; }
    [data-theme="dark"] .badge-department-management { background: rgba(156, 39, 176, 0.3); color: #ba68c8; }
    [data-theme="dark"] .badge-department-admin { background: rgba(76, 175, 80, 0.3); color: #81c784; }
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
    .action-link.edit {
        color: #28a745;
    }
    .action-link.edit:hover {
        color: #218838;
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
    .modal-close:hover {
        background: rgba(255,255,255,0.3);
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
    
    /* Salary Sheet Styles */
    .salary-sheet-container {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 2px 10px var(--shadow);
        transition: all 0.3s ease;
        animation: fadeIn 0.5s ease-in;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .salary-controls {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
        flex-wrap: wrap;
        align-items: flex-end;
        animation: slideDown 0.4s ease-out;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .control-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 180px;
    }
    
    .control-group label {
        font-size: 13px;
        font-weight: 500;
        color: var(--text-secondary);
        transition: color 0.3s;
    }
    
    .control-group input,
    .control-group select {
        padding: 10px 15px;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        background: var(--input-bg);
        color: var(--text-primary);
        font-size: 14px;
        transition: all 0.3s ease;
    }
    
    .control-group input:focus,
    .control-group select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-1px);
    }
    
    .btn-generate {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(102, 126, 234, 0.3);
    }
    
    .btn-generate:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    
    .btn-generate:active {
        transform: translateY(0);
    }
    
    .btn-export-salary {
        background: #28a745;
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(40, 167, 69, 0.3);
    }
    
    .btn-export-salary:hover {
        background: #218838;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
    }
    
    .btn-export-salary:active {
        transform: translateY(0);
    }
    
    #salarySheetResults {
        animation: fadeIn 0.6s ease-in;
    }
    
    .salary-card {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px var(--shadow);
        transition: all 0.3s ease;
        animation: slideUp 0.5s ease-out;
        border: 1px solid var(--border-color);
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .salary-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px var(--shadow);
    }
    
    .salary-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 2px solid var(--border-color);
        transition: border-color 0.3s;
    }
    
    .salary-card-header h3 {
        color: var(--text-primary);
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        transition: color 0.3s;
    }
    
    .salary-card-header .employee-id {
        color: var(--text-secondary);
        font-size: 14px;
        margin-top: 5px;
        transition: color 0.3s;
    }
    
    .salary-breakdown {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 20px;
    }
    
    @media (max-width: 768px) {
        .salary-breakdown {
            grid-template-columns: 1fr;
        }
    }
    
    .salary-earnings,
    .salary-deductions {
        background: var(--hover-bg);
        padding: 15px;
        border-radius: 8px;
        transition: background-color 0.3s;
    }
    
    .salary-earnings h4,
    .salary-deductions h4 {
        color: var(--text-primary);
        margin: 0 0 15px 0;
        font-size: 16px;
        font-weight: 600;
        transition: color 0.3s;
    }
    
    .salary-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid var(--border-color);
        transition: all 0.2s ease;
    }
    
    .salary-item:last-child {
        border-bottom: none;
    }
    
    .salary-item:hover {
        background: var(--card-bg);
        padding-left: 5px;
        padding-right: 5px;
        border-radius: 4px;
    }
    
    .salary-item-label {
        color: var(--text-secondary);
        transition: color 0.3s;
    }
    
    .salary-item-value {
        color: var(--text-primary);
        font-weight: 600;
        transition: color 0.3s;
    }
    
    .salary-total {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 2px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: border-color 0.3s;
        animation: highlight 0.5s ease-in;
    }
    
    @keyframes highlight {
        0% {
            background: transparent;
        }
        50% {
            background: rgba(102, 126, 234, 0.1);
        }
        100% {
            background: transparent;
        }
    }
    
    .salary-total-label {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-primary);
        transition: color 0.3s;
    }
    
    .salary-total-value {
        font-size: 24px;
        font-weight: 700;
        color: #28a745;
        transition: all 0.3s ease;
    }
    
    .salary-total-value.negative {
        color: #dc3545;
    }
    
    @media (max-width: 768px) {
        .salary-controls {
            flex-direction: column;
        }
        
        .control-group {
            width: 100%;
        }
        
        .btn-generate,
        .btn-export-salary {
            width: 100%;
        }
    }
</style>

<div class="dashboard-header">
    <div class="header-content">
        <h1 id="pageTitle">HR Management</h1>
        <p id="pageDescription">Manage your employees, documents, and HR operations</p>
    </div>
    <div class="header-actions" id="headerActions">
        <button class="btn-export" onclick="exportToExcel()">
            <span>📊</span>
            <span>Export to Excel</span>
        </button>
        <button class="btn-add" onclick="openModal()">
            <span>+</span>
            <span>Add New Employee</span>
        </button>
    </div>
</div>

<!-- Salary Sheet Section -->
<div id="salarySheetSection" style="display: none;">
    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon total">👥</div>
            <div class="summary-content">
                <h3 id="salaryTotalEmployees">0</h3>
                <p>Total Employees</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon active">💰</div>
            <div class="summary-content">
                <h3 id="salaryTotalAmount">₹0</h3>
                <p>Total Salary</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon onleave">📉</div>
            <div class="summary-content">
                <h3 id="salaryTotalDeductions">₹0</h3>
                <p>Total Deductions</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon terminated">📊</div>
            <div class="summary-content">
                <h3 id="salaryAvgAmount">₹0</h3>
                <p>Average Salary</p>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filter-group">
            <label>Search</label>
            <input type="text" id="salarySearchInput" placeholder="Search employees...">
        </div>
        <div class="filter-group">
            <label>Select Month & Year</label>
            <input type="month" id="salaryMonth" value="<?php echo date('Y-m'); ?>" onchange="generateSalarySheet()">
        </div>
        <div class="filter-group">
            <label>Select Employee</label>
            <select id="salaryEmployee" onchange="generateSalarySheet()">
                <option value="">All Employees</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Base Salary (₹)</label>
            <input type="number" id="baseSalary" placeholder="Enter base salary" value="20000" onchange="generateSalarySheet()">
        </div>
        <button class="btn-filter" onclick="generateSalarySheet()">Filter</button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>EMPLOYEE</th>
                    <th>EMPLOYEE ID</th>
                    <th>BASE SALARY</th>
                    <th>DEDUCTIONS</th>
                    <th>NET SALARY</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody id="salaryTableBody">
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-secondary);">
                        Select month/year and click Filter to view salary sheet
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Employee Dashboard Section -->
<div id="employeeDashboardSection">

<div class="summary-cards">
    <div class="summary-card">
        <div class="summary-icon total">👥</div>
        <div class="summary-content">
            <h3 id="totalCount">0</h3>
            <p>Total Employees</p>
        </div>
    </div>
    <div class="summary-card">
        <div class="summary-icon active">✅</div>
        <div class="summary-content">
            <h3 id="activeCount">0</h3>
            <p>Active</p>
        </div>
    </div>
    <div class="summary-card">
        <div class="summary-icon onleave">🏖️</div>
        <div class="summary-content">
            <h3 id="onLeaveCount">0</h3>
            <p>On Leave</p>
        </div>
    </div>
    <div class="summary-card">
        <div class="summary-icon new">🆕</div>
        <div class="summary-content">
            <h3 id="newCount">0</h3>
            <p>New</p>
        </div>
    </div>
    <div class="summary-card">
        <div class="summary-icon terminated">❌</div>
        <div class="summary-content">
            <h3 id="terminatedCount">0</h3>
            <p>Terminated</p>
        </div>
    </div>
</div>

<div class="filters-section">
    <div class="filter-group">
        <label>Search</label>
        <input type="text" id="searchInput" placeholder="Search employees...">
    </div>
    <div class="filter-group">
        <label>Status</label>
        <select id="statusFilter">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="onleave">On Leave</option>
            <option value="new">New</option>
            <option value="terminated">Terminated</option>
        </select>
    </div>
    <div class="filter-group">
        <label>Department</label>
        <select id="departmentFilter">
            <option value="">All Departments</option>
            <option value="security">Security</option>
            <option value="supervision">Supervision</option>
            <option value="management">Management</option>
            <option value="admin">Administration</option>
        </select>
    </div>
    <div class="filter-group">
        <label>Designation</label>
        <select id="designationFilter">
            <option value="">All Designations</option>
            <option value="guard">Guard</option>
            <option value="supervisor">Supervisor</option>
            <option value="manager">Manager</option>
            <option value="admin">Admin</option>
        </select>
    </div>
    <button class="btn-filter" onclick="applyFilters()">Filter</button>
    <button class="btn-filter" onclick="clearFilters()" style="background: #6c757d;">Clear</button>
</div>

<div class="table-container" id="employeeTableContainer">
    <table>
        <thead>
            <tr>
                <th>EMPLOYEE</th>
                <th>EMPLOYEE ID</th>
                <th>DEPARTMENT</th>
                <th>DESIGNATION</th>
                <th>STATUS</th>
                <th>JOINING DATE</th>
                <th>CONTACT</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody id="employeesTableBody">
            <!-- Table rows will be populated by JavaScript -->
        </tbody>
    </table>
</div>
</div>
<!-- End Employee Dashboard Section -->

<!-- Add/Edit Modal -->
<div id="employeeModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Add New Employee</h2>
            <button class="modal-close" onclick="closeModal()">×</button>
        </div>
        <div class="modal-body">
            <form id="employeeForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Employee ID *</label>
                        <input type="text" name="employee_id" required>
                    </div>
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="full_name" required>
                    </div>
                    <div class="form-group">
                        <label>Date of Birth *</label>
                        <input type="date" name="date_of_birth" required>
                    </div>
                    <div class="form-group">
                        <label>Gender *</label>
                        <select name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="tel" name="phone_number" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email">
                    </div>
                    <div class="form-group">
                        <label>Address *</label>
                        <textarea name="address" required></textarea>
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
                        <label>Pincode *</label>
                        <input type="text" name="pincode" required>
                    </div>
                    <div class="form-group">
                        <label>Designation *</label>
                        <select name="designation" required>
                            <option value="">Select Designation</option>
                            <option value="guard">Guard</option>
                            <option value="supervisor">Supervisor</option>
                            <option value="manager">Manager</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Department *</label>
                        <select name="department" required>
                            <option value="">Select Department</option>
                            <option value="security">Security</option>
                            <option value="supervision">Supervision</option>
                            <option value="management">Management</option>
                            <option value="admin">Administration</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date of Joining *</label>
                        <input type="date" name="date_of_joining" required>
                    </div>
                    <div class="form-group">
                        <label>Employment Type *</label>
                        <select name="employment_type" required>
                            <option value="">Select Type</option>
                            <option value="full-time">Full Time</option>
                            <option value="part-time">Part Time</option>
                            <option value="contract">Contract</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" required>
                            <option value="">Select Status</option>
                            <option value="active">Active</option>
                            <option value="onleave">On Leave</option>
                            <option value="new">New</option>
                            <option value="terminated">Terminated</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Emergency Contact Name *</label>
                        <input type="text" name="emergency_contact_name" required>
                    </div>
                    <div class="form-group">
                        <label>Emergency Contact Number *</label>
                        <input type="tel" name="emergency_contact_number" required>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-save">Save Employee</button>
                    <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Salary Add/Edit Modal -->
<div id="salaryModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="salaryModalTitle">Add New Salary</h2>
            <button class="modal-close" onclick="closeSalaryModal()">×</button>
        </div>
        <div class="modal-body">
            <form id="salaryForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Employee *</label>
                        <select name="employee_id" id="salaryFormEmployee" required>
                            <option value="">Select Employee</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Month & Year *</label>
                        <input type="month" name="month_year" id="salaryFormMonth" required>
                    </div>
                    <div class="form-group">
                        <label>Base Salary (₹) *</label>
                        <input type="number" name="base_salary" id="salaryFormBaseSalary" min="0" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label>Allowances (₹)</label>
                        <input type="number" name="allowances" id="salaryFormAllowances" min="0" step="0.01" value="0">
                    </div>
                    <div class="form-group">
                        <label>Bonus (₹)</label>
                        <input type="number" name="bonus" id="salaryFormBonus" min="0" step="0.01" value="0">
                    </div>
                    <div class="form-group">
                        <label>Overtime (₹)</label>
                        <input type="number" name="overtime" id="salaryFormOvertime" min="0" step="0.01" value="0">
                    </div>
                    <div class="form-group">
                        <label>Advance Deduction (₹)</label>
                        <input type="number" name="advance_deduction" id="salaryFormAdvance" min="0" step="0.01" value="0">
                    </div>
                    <div class="form-group">
                        <label>Loan Deduction (₹)</label>
                        <input type="number" name="loan_deduction" id="salaryFormLoan" min="0" step="0.01" value="0">
                    </div>
                    <div class="form-group">
                        <label>Penalty Deduction (₹)</label>
                        <input type="number" name="penalty_deduction" id="salaryFormPenalty" min="0" step="0.01" value="0">
                    </div>
                    <div class="form-group">
                        <label>Uniform Deduction (₹)</label>
                        <input type="number" name="uniform_deduction" id="salaryFormUniform" min="0" step="0.01" value="0">
                    </div>
                    <div class="form-group">
                        <label>Other Deductions (₹)</label>
                        <input type="number" name="other_deduction" id="salaryFormOther" min="0" step="0.01" value="0">
                    </div>
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" id="salaryFormStatus" required>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="paid">Paid</option>
                        </select>
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Remarks</label>
                        <textarea name="remarks" id="salaryFormRemarks" rows="3"></textarea>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-save">Save Salary</button>
                    <button type="button" class="btn-cancel" onclick="closeSalaryModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Popup -->
<div id="viewPopup" class="view-popup-overlay">
    <div class="view-popup">
        <div class="view-popup-header">Employee Details</div>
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
let employees = JSON.parse(localStorage.getItem('hr_employees') || '[]');
let salaryRecords = JSON.parse(localStorage.getItem('hr_salary_records') || '[]');
let editingId = null;
let editingSalaryId = null;
let currentSalaryData = []; // Store current salary data for search filtering

// Date formatting function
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

// Initialize with sample data if empty
if (employees.length === 0) {
    const sampleEmployees = [
        {
            id: 1,
            employee_id: 'EMP001',
            full_name: 'Rajesh Kumar',
            date_of_birth: '1990-05-15',
            gender: 'male',
            phone_number: '9876543210',
            email: 'rajesh.kumar@example.com',
            address: '123 Main Street, Sector 18',
            city: 'Noida',
            state: 'Uttar Pradesh',
            pincode: '201301',
            designation: 'supervisor',
            department: 'supervision',
            date_of_joining: '2024-01-15',
            employment_type: 'full-time',
            status: 'active',
            emergency_contact_name: 'Priya Kumar',
            emergency_contact_number: '9876543211',
            created_at: new Date().toISOString()
        },
        {
            id: 2,
            employee_id: 'EMP002',
            full_name: 'Priya Sharma',
            date_of_birth: '1992-08-20',
            gender: 'female',
            phone_number: '9876543212',
            email: 'priya.sharma@example.com',
            address: '456 Park Avenue',
            city: 'Delhi',
            state: 'Delhi',
            pincode: '110001',
            designation: 'guard',
            department: 'security',
            date_of_joining: '2024-02-01',
            employment_type: 'full-time',
            status: 'active',
            emergency_contact_name: 'Amit Sharma',
            emergency_contact_number: '9876543213',
            created_at: new Date().toISOString()
        },
        {
            id: 3,
            employee_id: 'EMP003',
            full_name: 'Amit Singh',
            date_of_birth: '1988-11-25',
            gender: 'male',
            phone_number: '9876543214',
            email: 'amit.singh@example.com',
            address: '789 Residential Complex, Phase 2',
            city: 'Gurgaon',
            state: 'Haryana',
            pincode: '122002',
            designation: 'guard',
            department: 'security',
            date_of_joining: '2024-12-01',
            employment_type: 'full-time',
            status: 'new',
            emergency_contact_name: 'Sunita Singh',
            emergency_contact_number: '9876543215',
            created_at: new Date().toISOString()
        },
        {
            id: 4,
            employee_id: 'EMP004',
            full_name: 'Sunita Verma',
            date_of_birth: '1993-07-18',
            gender: 'female',
            phone_number: '9876543216',
            email: 'sunita.verma@example.com',
            address: '321 Medical Complex, Sector 44',
            city: 'Noida',
            state: 'Uttar Pradesh',
            pincode: '201301',
            designation: 'supervisor',
            department: 'supervision',
            date_of_joining: '2024-06-15',
            employment_type: 'full-time',
            status: 'onleave',
            emergency_contact_name: 'Raj Verma',
            emergency_contact_number: '9876543217',
            created_at: new Date().toISOString()
        },
        {
            id: 5,
            employee_id: 'EMP005',
            full_name: 'Vikram Patel',
            date_of_birth: '1991-03-10',
            gender: 'male',
            phone_number: '9876543218',
            email: 'vikram.patel@example.com',
            address: '654 Industrial Area, Phase 3',
            city: 'Gurgaon',
            state: 'Haryana',
            pincode: '122015',
            designation: 'manager',
            department: 'management',
            date_of_joining: '2023-12-01',
            employment_type: 'full-time',
            status: 'active',
            emergency_contact_name: 'Meera Patel',
            emergency_contact_number: '9876543219',
            created_at: new Date().toISOString()
        },
        {
            id: 6,
            employee_id: 'EMP006',
            full_name: 'Anil Mehta',
            date_of_birth: '1989-09-22',
            gender: 'male',
            phone_number: '9876543220',
            email: 'anil.mehta@example.com',
            address: '789 Transport Hub, Sector 62',
            city: 'Noida',
            state: 'Uttar Pradesh',
            pincode: '201301',
            designation: 'guard',
            department: 'security',
            date_of_joining: '2024-03-10',
            employment_type: 'full-time',
            status: 'active',
            emergency_contact_name: 'Kavita Mehta',
            emergency_contact_number: '9876543221',
            created_at: new Date().toISOString()
        },
        {
            id: 7,
            employee_id: 'EMP007',
            full_name: 'Meera Joshi',
            date_of_birth: '1994-04-05',
            gender: 'female',
            phone_number: '9876543222',
            email: 'meera.joshi@example.com',
            address: '456 Education Campus, Sector 50',
            city: 'Noida',
            state: 'Uttar Pradesh',
            pincode: '201301',
            designation: 'admin',
            department: 'admin',
            date_of_joining: '2024-05-20',
            employment_type: 'full-time',
            status: 'active',
            emergency_contact_name: 'Ravi Joshi',
            emergency_contact_number: '9876543223',
            created_at: new Date().toISOString()
        },
        {
            id: 8,
            employee_id: 'EMP008',
            full_name: 'Ramesh Agarwal',
            date_of_birth: '1987-12-30',
            gender: 'male',
            phone_number: '9876543224',
            email: 'ramesh.agarwal@example.com',
            address: '123 Financial District, Connaught Place',
            city: 'Delhi',
            state: 'Delhi',
            pincode: '110001',
            designation: 'supervisor',
            department: 'supervision',
            date_of_joining: '2023-11-15',
            employment_type: 'full-time',
            status: 'terminated',
            emergency_contact_name: 'Sita Agarwal',
            emergency_contact_number: '9876543225',
            created_at: new Date().toISOString()
        },
        {
            id: 3,
            employee_id: 'EMP003',
            full_name: 'Amit Patel',
            date_of_birth: '1988-12-10',
            gender: 'male',
            phone_number: '9876543214',
            email: 'amit.patel@example.com',
            address: '789 Business Road',
            city: 'Ahmedabad',
            state: 'Gujarat',
            pincode: '380001',
            designation: 'manager',
            department: 'management',
            date_of_joining: '2023-11-01',
            employment_type: 'full-time',
            status: 'onleave',
            emergency_contact_name: 'Sita Patel',
            emergency_contact_number: '9876543215',
            created_at: new Date().toISOString()
        },
        {
            id: 4,
            employee_id: 'EMP004',
            full_name: 'Sneha Reddy',
            date_of_birth: '1995-03-25',
            gender: 'female',
            phone_number: '9876543216',
            email: 'sneha.reddy@example.com',
            address: '321 Tech Park',
            city: 'Bangalore',
            state: 'Karnataka',
            pincode: '560001',
            designation: 'guard',
            department: 'security',
            date_of_joining: '2025-01-10',
            employment_type: 'full-time',
            status: 'new',
            emergency_contact_name: 'Ravi Reddy',
            emergency_contact_number: '9876543217',
            created_at: new Date().toISOString()
        }
    ];
    employees = sampleEmployees;
    localStorage.setItem('hr_employees', JSON.stringify(employees));
}

function updateSummaryCards() {
    if (!employees || !Array.isArray(employees)) {
        employees = [];
    }
    
    const total = employees.length;
    let activeCount = 0;
    let onLeaveCount = 0;
    let newCount = 0;
    let terminatedCount = 0;
    
    employees.forEach(emp => {
        if (!emp) return;
        switch(emp.status) {
            case 'active':
                activeCount++;
                break;
            case 'onleave':
                onLeaveCount++;
                break;
            case 'new':
                newCount++;
                break;
            case 'terminated':
                terminatedCount++;
                break;
        }
    });
    
    const totalEl = document.getElementById('totalCount');
    const activeEl = document.getElementById('activeCount');
    const onLeaveEl = document.getElementById('onLeaveCount');
    const newEl = document.getElementById('newCount');
    const terminatedEl = document.getElementById('terminatedCount');
    
    if (totalEl) totalEl.textContent = total;
    if (activeEl) activeEl.textContent = activeCount;
    if (onLeaveEl) onLeaveEl.textContent = onLeaveCount;
    if (newEl) newEl.textContent = newCount;
    if (terminatedEl) terminatedEl.textContent = terminatedCount;
}

function updateTable(filteredEmployees = null) {
    const tbody = document.getElementById('employeesTableBody');
    if (!tbody) return;
    
    const displayEmployees = filteredEmployees || employees;
    
    if (!displayEmployees || displayEmployees.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 40px; color: #999;">No employees found</td></tr>';
        return;
    }
    
    tbody.innerHTML = displayEmployees.map(emp => {
        if (!emp || !emp.full_name) return '';
        
        const initial = emp.full_name.charAt(0).toUpperCase();
        const status = emp.status || 'active';
        const department = emp.department || 'security';
        
        return `
            <tr>
                <td>
                    <div class="employee-info">
                        <div class="employee-avatar">${initial}</div>
                        <div class="employee-details">
                            <h4>${emp.full_name || 'N/A'}</h4>
                            <p>${emp.email || '-'}</p>
                        </div>
                    </div>
                </td>
                <td>${emp.employee_id || '-'}</td>
                <td><span class="badge badge-department-${department}">${(department || 'security').charAt(0).toUpperCase() + (department || 'security').slice(1)}</span></td>
                <td>${(emp.designation || '-').charAt(0).toUpperCase() + (emp.designation || '-').slice(1)}</td>
                <td><span class="badge badge-status-${status}">${(status || 'active').charAt(0).toUpperCase() + (status || 'active').slice(1)}</span></td>
                <td>${formatDate(emp.date_of_joining) || '-'}</td>
                <td>${emp.phone_number || '-'}</td>
                <td>
                    <div class="actions">
                        <a class="action-link" onclick="viewEmployee(${emp.id})">View</a>
                        <a class="action-link edit" onclick="editEmployee(${emp.id})">Edit</a>
                        <a class="action-link delete" onclick="deleteEmployee(${emp.id})">Delete</a>
                    </div>
                </td>
            </tr>
        `;
    }).filter(row => row !== '').join('');
}

function openModal() {
    editingId = null;
    document.getElementById('employeeForm').reset();
    document.getElementById('modalTitle').textContent = 'Add New Employee';
    document.getElementById('employeeModal').classList.add('active');
}

function closeModal() {
    document.getElementById('employeeModal').classList.remove('active');
    editingId = null;
    document.getElementById('employeeForm').reset();
}

function viewEmployee(id) {
    const emp = employees.find(e => e.id === id);
    if (!emp) return;
    
    const content = `
        <table class="view-popup-table">
            <tr><td>Employee ID</td><td>${emp.employee_id || 'N/A'}</td></tr>
            <tr><td>Full Name</td><td>${emp.full_name || 'N/A'}</td></tr>
            <tr><td>Date of Birth</td><td>${formatDate(emp.date_of_birth) || 'N/A'}</td></tr>
            <tr><td>Gender</td><td>${(emp.gender || 'N/A').charAt(0).toUpperCase() + (emp.gender || 'N/A').slice(1)}</td></tr>
            <tr><td>Phone Number</td><td>${emp.phone_number || 'N/A'}</td></tr>
            <tr><td>Email</td><td>${emp.email || 'N/A'}</td></tr>
            <tr><td>Address</td><td>${emp.address || 'N/A'}</td></tr>
            <tr><td>City</td><td>${emp.city || 'N/A'}</td></tr>
            <tr><td>State</td><td>${emp.state || 'N/A'}</td></tr>
            <tr><td>Pincode</td><td>${emp.pincode || 'N/A'}</td></tr>
            <tr><td>Designation</td><td>${(emp.designation || 'N/A').charAt(0).toUpperCase() + (emp.designation || 'N/A').slice(1)}</td></tr>
            <tr><td>Department</td><td>${(emp.department || 'N/A').charAt(0).toUpperCase() + (emp.department || 'N/A').slice(1)}</td></tr>
            <tr><td>Date of Joining</td><td>${formatDate(emp.date_of_joining) || 'N/A'}</td></tr>
            <tr><td>Employment Type</td><td>${(emp.employment_type || 'N/A').charAt(0).toUpperCase() + (emp.employment_type || 'N/A').slice(1)}</td></tr>
            <tr><td>Status</td><td>${(emp.status || 'N/A').charAt(0).toUpperCase() + (emp.status || 'N/A').slice(1)}</td></tr>
            <tr><td>Emergency Contact Name</td><td>${emp.emergency_contact_name || 'N/A'}</td></tr>
            <tr><td>Emergency Contact Number</td><td>${emp.emergency_contact_number || 'N/A'}</td></tr>
        </table>
    `;
    
    document.getElementById('viewPopupContent').innerHTML = content;
    document.getElementById('viewPopup').classList.add('active');
}

function closeViewPopup() {
    document.getElementById('viewPopup').classList.remove('active');
}

let deleteEmployeeId = null;

function deleteEmployee(id) {
    deleteEmployeeId = id;
    const emp = employees.find(e => e.id === id);
    if (!emp) return;
    
    document.getElementById('confirmPopupContent').textContent = `Are you sure you want to delete employee "${emp.full_name}" (${emp.employee_id})? This action cannot be undone.`;
    document.getElementById('confirmPopup').classList.add('active');
}

function closeConfirmPopup() {
    document.getElementById('confirmPopup').classList.remove('active');
    deleteEmployeeId = null;
}

function confirmDelete() {
    if (deleteEmployeeId) {
        employees = employees.filter(e => e.id !== deleteEmployeeId);
        localStorage.setItem('hr_employees', JSON.stringify(employees));
        updateTable();
        updateSummaryCards();
        closeConfirmPopup();
    } else if (window.deleteSalaryId) {
        confirmDeleteSalary();
    }
}

function editEmployee(id) {
    const emp = employees.find(e => e.id === id);
    if (!emp) return;
    
    editingId = id;
    const form = document.getElementById('employeeForm');
    Object.keys(emp).forEach(key => {
        const input = form.querySelector(`[name="${key}"]`);
        if (input) {
            input.value = emp[key] || '';
        }
    });
    
    document.getElementById('modalTitle').textContent = 'Edit Employee';
    document.getElementById('employeeModal').classList.add('active');
}

document.getElementById('employeeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    if (editingId) {
        const index = employees.findIndex(e => e.id === editingId);
        if (index !== -1) {
            employees[index] = { ...employees[index], ...data, id: editingId };
        }
    } else {
        const newEmployee = {
            ...data,
            id: employees.length > 0 ? Math.max(...employees.map(e => e.id)) + 1 : 1,
            created_at: new Date().toISOString()
        };
        employees.push(newEmployee);
    }
    
    localStorage.setItem('hr_employees', JSON.stringify(employees));
    updateTable();
    updateSummaryCards();
    closeModal();
});

function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('departmentFilter').value = '';
    document.getElementById('designationFilter').value = '';
    
    document.getElementById('searchInput').classList.remove('filter-active');
    document.getElementById('statusFilter').classList.remove('filter-active');
    document.getElementById('departmentFilter').classList.remove('filter-active');
    document.getElementById('designationFilter').classList.remove('filter-active');
    
    updateTable();
    updateSummaryCards();
}

function applyFilters() {
    const search = document.getElementById('searchInput').value.trim().toLowerCase();
    const status = document.getElementById('statusFilter').value.trim();
    const department = document.getElementById('departmentFilter').value.trim();
    const designation = document.getElementById('designationFilter').value.trim();
    
    // Visual feedback
    document.getElementById('searchInput').classList.toggle('filter-active', !!search);
    document.getElementById('statusFilter').classList.toggle('filter-active', !!status);
    document.getElementById('departmentFilter').classList.toggle('filter-active', !!department);
    document.getElementById('designationFilter').classList.toggle('filter-active', !!designation);
    
    let filtered = employees.filter(emp => {
        const matchSearch = !search || 
            (emp.full_name && emp.full_name.toLowerCase().includes(search)) ||
            (emp.employee_id && emp.employee_id.toLowerCase().includes(search)) ||
            (emp.phone_number && emp.phone_number.toString().includes(search)) ||
            (emp.email && emp.email.toLowerCase().includes(search)) ||
            (emp.designation && emp.designation.toLowerCase().includes(search)) ||
            (emp.department && emp.department.toLowerCase().includes(search));
        
        const matchStatus = !status || emp.status === status;
        const matchDepartment = !department || emp.department === department;
        const matchDesignation = !designation || emp.designation === designation;
        
        return matchSearch && matchStatus && matchDepartment && matchDesignation;
    });
    
    updateTable(filtered);
}

function exportToExcel() {
    if (employees.length === 0) {
        alert('No employees to export');
        return;
    }
    
    const data = employees.map(emp => ({
        'Employee ID': emp.employee_id,
        'Full Name': emp.full_name,
        'Date of Birth': formatDate(emp.date_of_birth),
        'Gender': emp.gender,
        'Phone Number': emp.phone_number,
        'Email': emp.email,
        'Address': emp.address,
        'City': emp.city,
        'State': emp.state,
        'Pincode': emp.pincode,
        'Designation': emp.designation,
        'Department': emp.department,
        'Date of Joining': formatDate(emp.date_of_joining),
        'Employment Type': emp.employment_type,
        'Status': emp.status,
        'Emergency Contact Name': emp.emergency_contact_name,
        'Emergency Contact Number': emp.emergency_contact_number
    }));
    
    const ws = XLSX.utils.json_to_sheet(data);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Employees');
    XLSX.writeFile(wb, 'HR_Employees.xlsx');
}

// Initialize event listeners
function initializePage() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(applyFilters, 300);
        });
    }
    
    document.getElementById('statusFilter')?.addEventListener('change', applyFilters);
    document.getElementById('departmentFilter')?.addEventListener('change', applyFilters);
    document.getElementById('designationFilter')?.addEventListener('change', applyFilters);
    
    updateTable();
    updateSummaryCards();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializePage);
} else {
    initializePage();
}

// Check URL parameter for section
const urlParams = new URLSearchParams(window.location.search);
const section = urlParams.get('section');

// Show appropriate section
if (section === 'salary') {
    document.getElementById('employeeDashboardSection').style.display = 'none';
    document.getElementById('salarySheetSection').style.display = 'block';
    const pageTitle = document.getElementById('pageTitle');
    const pageDescription = document.getElementById('pageDescription');
    const headerActions = document.getElementById('headerActions');
    if (pageTitle) pageTitle.textContent = 'Salary Sheet';
    if (pageDescription) pageDescription.textContent = 'Generate and manage employee salary sheets';
    if (headerActions) {
        headerActions.style.display = 'flex';
        // Update header actions for salary section
        headerActions.innerHTML = `
            <button class="btn-export" onclick="exportSalarySheet()">
                <span>📊</span>
                <span>Export to Excel</span>
            </button>
            <button class="btn-add" onclick="openSalaryModal()">
                <span>+</span>
                <span>Add New Salary</span>
            </button>
        `;
    }
    loadEmployeesForSalary();
} else {
    document.getElementById('employeeDashboardSection').style.display = 'block';
    document.getElementById('salarySheetSection').style.display = 'none';
    const pageTitle = document.getElementById('pageTitle');
    const pageDescription = document.getElementById('pageDescription');
    const headerActions = document.getElementById('headerActions');
    if (pageTitle) pageTitle.textContent = 'HR Management';
    if (pageDescription) pageDescription.textContent = 'Manage your employees, documents, and HR operations';
    if (headerActions) {
        headerActions.style.display = 'flex';
        // Restore original header actions for employee section
        headerActions.innerHTML = `
            <button class="btn-export" onclick="exportToExcel()">
                <span>📊</span>
                <span>Export to Excel</span>
            </button>
            <button class="btn-add" onclick="openModal()">
                <span>+</span>
                <span>Add New Employee</span>
            </button>
        `;
    }
}

// Load employees for salary sheet dropdown
function loadEmployeesForSalary() {
    const employeeSelect = document.getElementById('salaryEmployee');
    const formEmployeeSelect = document.getElementById('salaryFormEmployee');
    
    const activeEmployees = employees.filter(emp => emp.status === 'active');
    
    // Populate filter dropdown
    if (employeeSelect) {
        employeeSelect.innerHTML = '<option value="">All Employees</option>';
        activeEmployees.forEach(emp => {
            const option = document.createElement('option');
            option.value = emp.id;
            option.textContent = `${emp.employee_id} - ${emp.full_name}`;
            employeeSelect.appendChild(option);
        });
    }
    
    // Populate form dropdown
    if (formEmployeeSelect) {
        formEmployeeSelect.innerHTML = '<option value="">Select Employee</option>';
        activeEmployees.forEach(emp => {
            const option = document.createElement('option');
            option.value = emp.employee_id;
            option.textContent = `${emp.employee_id} - ${emp.full_name}`;
            formEmployeeSelect.appendChild(option);
        });
    }
    
    // Add search input listener
    const searchInput = document.getElementById('salarySearchInput');
    if (searchInput) {
        // Remove existing listeners by cloning the element
        const newSearchInput = searchInput.cloneNode(true);
        searchInput.parentNode.replaceChild(newSearchInput, searchInput);
        
        let searchTimeout;
        newSearchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                // If we have current data, just filter it; otherwise regenerate
                if (currentSalaryData && currentSalaryData.length > 0) {
                    updateSalaryTable(currentSalaryData);
                } else {
                    const monthYear = document.getElementById('salaryMonth').value;
                    if (monthYear) {
                        generateSalarySheet();
                    }
                }
            }, 300);
        });
    }
}

// Open Salary Modal
function openSalaryModal() {
    editingSalaryId = null;
    const form = document.getElementById('salaryForm');
    if (form) {
        form.reset();
        // Set default month to current month
        const monthInput = document.getElementById('salaryFormMonth');
        if (monthInput) {
            monthInput.value = new Date().toISOString().slice(0, 7);
        }
        // Set default base salary from filter
        const baseSalaryInput = document.getElementById('baseSalary');
        const formBaseSalary = document.getElementById('salaryFormBaseSalary');
        if (baseSalaryInput && formBaseSalary) {
            formBaseSalary.value = baseSalaryInput.value || 20000;
        }
    }
    const modalTitle = document.getElementById('salaryModalTitle');
    if (modalTitle) modalTitle.textContent = 'Add New Salary';
    const modal = document.getElementById('salaryModal');
    if (modal) modal.classList.add('active');
    loadEmployeesForSalary();
}

// Close Salary Modal
function closeSalaryModal() {
    const modal = document.getElementById('salaryModal');
    if (modal) modal.classList.remove('active');
    editingSalaryId = null;
    const form = document.getElementById('salaryForm');
    if (form) form.reset();
}

// Edit Salary Record from Table (handles both existing records and new ones)
function editSalaryRecordFromTable(employeeId, employeeIdStr, recordId, totalEarnings, totalDeductions, netSalary, status) {
    const monthYear = document.getElementById('salaryMonth').value;
    if (!monthYear) {
        showNotification('Please select a month and year first', 'error');
        return;
    }
    
    // If recordId exists, use the existing edit function
    if (recordId) {
        editSalaryRecord(parseInt(recordId));
        return;
    }
    
    // Otherwise, create a new record with calculated values
    editingSalaryId = null;
    const form = document.getElementById('salaryForm');
    if (!form) return;
    
    // Get the employee
    const employee = employees.find(e => e.id == employeeId || e.employee_id === employeeIdStr);
    if (!employee) {
        showNotification('Employee not found', 'error');
        return;
    }
    
    // Try to get calculated values from currentSalaryData
    let salaryData = null;
    if (currentSalaryData && currentSalaryData.length > 0) {
        salaryData = currentSalaryData.find(item => 
            (item.employee.id == employeeId || item.employee.employee_id === employeeIdStr)
        );
    }
    
    // Get base salary from filter or use calculated value
    const baseSalaryValue = parseFloat(document.getElementById('baseSalary').value) || 20000;
    let baseSalary, allowances, bonus, overtime, advanceDeduction, loanDeduction, penaltyDeduction, uniformDeduction, otherDeduction;
    
    if (salaryData) {
        // Use values from current salary data
        baseSalary = salaryData.salary.baseSalary;
        allowances = salaryData.salary.allowances;
        bonus = salaryData.salary.bonus;
        overtime = salaryData.salary.overtime;
        advanceDeduction = salaryData.salary.advanceDeduction;
        loanDeduction = salaryData.salary.loanDeduction;
        penaltyDeduction = salaryData.salary.penaltyDeduction;
        uniformDeduction = salaryData.salary.uniformDeduction;
        otherDeduction = salaryData.salary.otherDeduction;
    } else {
        // Calculate from account data
        const [year, month] = monthYear.split('-');
        const calculated = calculateSalary(employee, year, month, baseSalaryValue);
        baseSalary = calculated.baseSalary;
        allowances = 0;
        bonus = 0;
        overtime = 0;
        advanceDeduction = calculated.totalAdvanceDeduction;
        loanDeduction = calculated.totalLoanDeduction;
        penaltyDeduction = calculated.totalPenaltyDeduction;
        uniformDeduction = calculated.totalUniformDeduction;
        otherDeduction = 0;
    }
    
    // Populate form with current values
    const employeeSelect = document.getElementById('salaryFormEmployee');
    const monthInput = document.getElementById('salaryFormMonth');
    const baseSalaryInput = document.getElementById('salaryFormBaseSalary');
    const allowancesInput = document.getElementById('salaryFormAllowances');
    const bonusInput = document.getElementById('salaryFormBonus');
    const overtimeInput = document.getElementById('salaryFormOvertime');
    const advanceInput = document.getElementById('salaryFormAdvance');
    const loanInput = document.getElementById('salaryFormLoan');
    const penaltyInput = document.getElementById('salaryFormPenalty');
    const uniformInput = document.getElementById('salaryFormUniform');
    const otherInput = document.getElementById('salaryFormOther');
    const statusSelect = document.getElementById('salaryFormStatus');
    const remarksInput = document.getElementById('salaryFormRemarks');
    
    if (employeeSelect) employeeSelect.value = employee.employee_id || '';
    if (monthInput) monthInput.value = monthYear;
    if (baseSalaryInput) baseSalaryInput.value = baseSalary;
    if (allowancesInput) allowancesInput.value = allowances;
    if (bonusInput) bonusInput.value = bonus;
    if (overtimeInput) overtimeInput.value = overtime;
    if (advanceInput) advanceInput.value = advanceDeduction;
    if (loanInput) loanInput.value = loanDeduction;
    if (penaltyInput) penaltyInput.value = penaltyDeduction;
    if (uniformInput) uniformInput.value = uniformDeduction;
    if (otherInput) otherInput.value = otherDeduction;
    if (statusSelect) statusSelect.value = status || 'pending';
    if (remarksInput) remarksInput.value = '';
    
    const modalTitle = document.getElementById('salaryModalTitle');
    if (modalTitle) modalTitle.textContent = 'Edit Salary';
    const modal = document.getElementById('salaryModal');
    if (modal) modal.classList.add('active');
    loadEmployeesForSalary();
}

// Edit Salary Record
function editSalaryRecord(id) {
    const salaryRecord = salaryRecords.find(s => s.id == id);
    if (!salaryRecord) return;
    
    editingSalaryId = id;
    const form = document.getElementById('salaryForm');
    if (!form) return;
    
    // Populate form
    const employeeSelect = document.getElementById('salaryFormEmployee');
    const monthInput = document.getElementById('salaryFormMonth');
    const baseSalaryInput = document.getElementById('salaryFormBaseSalary');
    const allowancesInput = document.getElementById('salaryFormAllowances');
    const bonusInput = document.getElementById('salaryFormBonus');
    const overtimeInput = document.getElementById('salaryFormOvertime');
    const advanceInput = document.getElementById('salaryFormAdvance');
    const loanInput = document.getElementById('salaryFormLoan');
    const penaltyInput = document.getElementById('salaryFormPenalty');
    const uniformInput = document.getElementById('salaryFormUniform');
    const otherInput = document.getElementById('salaryFormOther');
    const statusSelect = document.getElementById('salaryFormStatus');
    const remarksInput = document.getElementById('salaryFormRemarks');
    
    if (employeeSelect) employeeSelect.value = salaryRecord.employee_id || '';
    if (monthInput) monthInput.value = salaryRecord.month_year || '';
    if (baseSalaryInput) baseSalaryInput.value = parseFloat(salaryRecord.base_salary || 0);
    if (allowancesInput) allowancesInput.value = parseFloat(salaryRecord.allowances || 0);
    if (bonusInput) bonusInput.value = parseFloat(salaryRecord.bonus || 0);
    if (overtimeInput) overtimeInput.value = parseFloat(salaryRecord.overtime || 0);
    if (advanceInput) advanceInput.value = parseFloat(salaryRecord.advance_deduction || 0);
    if (loanInput) loanInput.value = parseFloat(salaryRecord.loan_deduction || 0);
    if (penaltyInput) penaltyInput.value = parseFloat(salaryRecord.penalty_deduction || 0);
    if (uniformInput) uniformInput.value = parseFloat(salaryRecord.uniform_deduction || 0);
    if (otherInput) otherInput.value = parseFloat(salaryRecord.other_deduction || 0);
    if (statusSelect) statusSelect.value = salaryRecord.status || 'pending';
    if (remarksInput) remarksInput.value = salaryRecord.remarks || '';
    
    const modalTitle = document.getElementById('salaryModalTitle');
    if (modalTitle) modalTitle.textContent = 'Edit Salary';
    const modal = document.getElementById('salaryModal');
    if (modal) modal.classList.add('active');
    loadEmployeesForSalary();
}

// Delete Salary Record
function deleteSalaryRecord(id) {
    const salaryRecord = salaryRecords.find(s => s.id == id);
    if (!salaryRecord) return;
    
    const employee = employees.find(e => e.employee_id === salaryRecord.employee_id);
    const employeeName = employee ? employee.full_name : salaryRecord.employee_id;
    
    document.getElementById('confirmPopupContent').textContent = `Are you sure you want to delete salary record for "${employeeName}" (${salaryRecord.month_year})? This action cannot be undone.`;
    document.getElementById('confirmPopup').classList.add('active');
    
    // Store delete ID
    window.deleteSalaryId = id;
}

// Confirm Delete Salary
function confirmDeleteSalary() {
    if (window.deleteSalaryId) {
        salaryRecords = salaryRecords.filter(s => s.id !== window.deleteSalaryId);
        localStorage.setItem('hr_salary_records', JSON.stringify(salaryRecords));
        generateSalarySheet();
        closeConfirmPopup();
        window.deleteSalaryId = null;
        showNotification('Salary record deleted successfully!', 'success');
    }
}

// Generate Salary Sheet
function generateSalarySheet() {
    const monthYear = document.getElementById('salaryMonth').value;
    const employeeId = document.getElementById('salaryEmployee').value;
    const baseSalary = parseFloat(document.getElementById('baseSalary').value) || 20000;
    
    if (!monthYear) {
        showNotification('Please select a month and year', 'error');
        return;
    }
    
    const [year, month] = monthYear.split('-');
    
    // Get saved salary records for this month
    const monthSalaryRecords = salaryRecords.filter(record => {
        if (record.month_year !== monthYear) return false;
        return true;
    });
    
    // Get all active employees (or filtered by employeeId if selected)
    const selectedEmployees = employeeId ? 
        employees.filter(emp => emp.id == employeeId && emp.status === 'active') :
        employees.filter(emp => emp.status === 'active');
    
    if (selectedEmployees.length === 0) {
        const tbody = document.getElementById('salaryTableBody');
        if (tbody) {
            tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 40px; color: var(--text-secondary);">No active employees found</td></tr>';
        }
        updateSalarySummaryCards(0, 0, 0, 0);
        return;
    }
    
    // Build salary data list - combine saved records with calculated ones
    // This ensures ALL employees are shown, with saved records taking precedence
    let salaryDataList = selectedEmployees.map(employee => {
        // Check if there's a saved record for this employee
        const savedRecord = monthSalaryRecords.find(record => record.employee_id === employee.employee_id);
        
        if (savedRecord) {
            // Use saved salary record
            const totalEarnings = parseFloat(savedRecord.base_salary || 0) + 
                                 parseFloat(savedRecord.allowances || 0) + 
                                 parseFloat(savedRecord.bonus || 0) + 
                                 parseFloat(savedRecord.overtime || 0);
            
            const totalDeductions = parseFloat(savedRecord.advance_deduction || 0) + 
                                   parseFloat(savedRecord.loan_deduction || 0) + 
                                   parseFloat(savedRecord.penalty_deduction || 0) + 
                                   parseFloat(savedRecord.uniform_deduction || 0) + 
                                   parseFloat(savedRecord.other_deduction || 0);
            
            const netSalary = totalEarnings - totalDeductions;
            
            return {
                employee,
                salary: {
                    baseSalary: parseFloat(savedRecord.base_salary || 0),
                    allowances: parseFloat(savedRecord.allowances || 0),
                    bonus: parseFloat(savedRecord.bonus || 0),
                    overtime: parseFloat(savedRecord.overtime || 0),
                    totalEarnings,
                    advanceDeduction: parseFloat(savedRecord.advance_deduction || 0),
                    loanDeduction: parseFloat(savedRecord.loan_deduction || 0),
                    penaltyDeduction: parseFloat(savedRecord.penalty_deduction || 0),
                    uniformDeduction: parseFloat(savedRecord.uniform_deduction || 0),
                    otherDeduction: parseFloat(savedRecord.other_deduction || 0),
                    totalDeductions,
                    netSalary
                },
                recordId: savedRecord.id,
                status: savedRecord.status || 'pending'
            };
        } else {
            // Calculate from account data
            const calculated = calculateSalary(employee, year, month, baseSalary);
            return {
                employee,
                salary: {
                    baseSalary: calculated.baseSalary,
                    allowances: 0,
                    bonus: 0,
                    overtime: 0,
                    totalEarnings: calculated.baseSalary,
                    advanceDeduction: calculated.totalAdvanceDeduction,
                    loanDeduction: calculated.totalLoanDeduction,
                    penaltyDeduction: calculated.totalPenaltyDeduction,
                    uniformDeduction: calculated.totalUniformDeduction,
                    otherDeduction: 0,
                    totalDeductions: calculated.totalDeductions,
                    netSalary: calculated.netSalary
                },
                recordId: null,
                status: 'pending'
            };
        }
    });
    
    // Store current data for search filtering
    currentSalaryData = salaryDataList;
    
    // Update table (will apply search filter internally)
    updateSalaryTable(salaryDataList);
    
    // Update summary cards (use full data, not filtered)
    const totalEmployees = salaryDataList.length;
    const totalSalary = salaryDataList.reduce((sum, item) => sum + item.salary.totalEarnings, 0);
    const totalDeductions = salaryDataList.reduce((sum, item) => sum + item.salary.totalDeductions, 0);
    const netSalary = salaryDataList.reduce((sum, item) => sum + item.salary.netSalary, 0);
    const avgSalary = totalEmployees > 0 ? netSalary / totalEmployees : 0;
    
    updateSalarySummaryCards(totalEmployees, totalSalary, totalDeductions, avgSalary);
}

// Update Salary Table
function updateSalaryTable(salaryDataList) {
    const tbody = document.getElementById('salaryTableBody');
    if (!tbody) return;
    
    // Apply search filter if exists
    const searchInput = document.getElementById('salarySearchInput');
    const searchTerm = searchInput ? searchInput.value.trim().toLowerCase() : '';
    
    let filteredList = salaryDataList;
    if (searchTerm) {
        filteredList = salaryDataList.filter(item => {
            const emp = item.employee;
            return (emp.full_name && emp.full_name.toLowerCase().includes(searchTerm)) ||
                   (emp.employee_id && emp.employee_id.toLowerCase().includes(searchTerm)) ||
                   (emp.email && emp.email.toLowerCase().includes(searchTerm));
        });
    }
    
    if (filteredList.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 40px; color: var(--text-secondary);">No salary data found</td></tr>';
        return;
    }
    
    tbody.innerHTML = filteredList.map(item => {
        const { employee, salary, recordId, status } = item;
        const initial = employee.full_name ? employee.full_name.charAt(0).toUpperCase() : '?';
        const salaryStatus = status || 'pending';
        
        return `
            <tr>
                <td>
                    <div class="employee-info">
                        <div class="employee-avatar">${initial}</div>
                        <div class="employee-details">
                            <h4>${employee.full_name || 'N/A'}</h4>
                            <p>${employee.email || '-'}</p>
                        </div>
                    </div>
                </td>
                <td>${employee.employee_id || '-'}</td>
                <td>₹${salary.totalEarnings.toLocaleString('en-IN')}</td>
                <td>₹${salary.totalDeductions.toLocaleString('en-IN')}</td>
                <td><strong style="color: ${salary.netSalary >= 0 ? '#28a745' : '#dc3545'}">₹${salary.netSalary.toLocaleString('en-IN')}</strong></td>
                <td><span class="badge badge-status-${salaryStatus}">${(salaryStatus || 'pending').charAt(0).toUpperCase() + (salaryStatus || 'pending').slice(1)}</span></td>
                <td>
                    <div class="actions">
                        <a class="action-link" onclick="viewSalaryDetails('${employee.id}', '${salary.totalEarnings}', '${salary.totalDeductions}', '${salary.netSalary}')">View</a>
                        <a class="action-link edit" onclick="editSalaryRecordFromTable('${employee.id}', '${employee.employee_id}', '${recordId || ''}', ${salary.totalEarnings}, ${salary.totalDeductions}, ${salary.netSalary}, '${salaryStatus}')">Edit</a>
                        ${recordId ? `<a class="action-link delete" onclick="deleteSalaryRecord(${recordId})">Delete</a>` : ''}
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

// Update Salary Summary Cards
function updateSalarySummaryCards(totalEmployees, totalSalary, totalDeductions, avgSalary) {
    const totalEmpEl = document.getElementById('salaryTotalEmployees');
    const totalAmountEl = document.getElementById('salaryTotalAmount');
    const totalDeductionsEl = document.getElementById('salaryTotalDeductions');
    const avgAmountEl = document.getElementById('salaryAvgAmount');
    
    if (totalEmpEl) totalEmpEl.textContent = totalEmployees;
    if (totalAmountEl) totalAmountEl.textContent = `₹${totalSalary.toLocaleString('en-IN')}`;
    if (totalDeductionsEl) totalDeductionsEl.textContent = `₹${totalDeductions.toLocaleString('en-IN')}`;
    if (avgAmountEl) avgAmountEl.textContent = `₹${Math.round(avgSalary).toLocaleString('en-IN')}`;
}

// Initialize salary summary cards
function initializeSalarySummaryCards() {
    updateSalarySummaryCards(0, 0, 0, 0);
}

// View Salary Details
function viewSalaryDetails(employeeId, totalEarnings, totalDeductions, netSalary) {
    const employee = employees.find(e => e.id == employeeId);
    if (!employee) return;
    
    const monthYear = document.getElementById('salaryMonth').value;
    const [year, month] = monthYear.split('-');
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 
                       'July', 'August', 'September', 'October', 'November', 'December'];
    const monthName = monthNames[parseInt(month) - 1];
    
    // Try to get saved record data first
    const savedRecord = salaryRecords.find(record => 
        record.employee_id === employee.employee_id && record.month_year === monthYear
    );
    
    let baseSalary, allowances, bonus, overtime, advanceDeduction, loanDeduction, penaltyDeduction, uniformDeduction, otherDeduction;
    
    if (savedRecord) {
        // Use saved record data
        baseSalary = parseFloat(savedRecord.base_salary || 0);
        allowances = parseFloat(savedRecord.allowances || 0);
        bonus = parseFloat(savedRecord.bonus || 0);
        overtime = parseFloat(savedRecord.overtime || 0);
        advanceDeduction = parseFloat(savedRecord.advance_deduction || 0);
        loanDeduction = parseFloat(savedRecord.loan_deduction || 0);
        penaltyDeduction = parseFloat(savedRecord.penalty_deduction || 0);
        uniformDeduction = parseFloat(savedRecord.uniform_deduction || 0);
        otherDeduction = parseFloat(savedRecord.other_deduction || 0);
    } else {
        // Calculate from account data
        const baseSalaryValue = parseFloat(document.getElementById('baseSalary').value) || 20000;
        const calculated = calculateSalary(employee, year, month, baseSalaryValue);
        baseSalary = calculated.baseSalary;
        allowances = 0;
        bonus = 0;
        overtime = 0;
        advanceDeduction = calculated.totalAdvanceDeduction;
        loanDeduction = calculated.totalLoanDeduction;
        penaltyDeduction = calculated.totalPenaltyDeduction;
        uniformDeduction = calculated.totalUniformDeduction;
        otherDeduction = 0;
    }
    
    const totalEarningsCalc = baseSalary + allowances + bonus + overtime;
    const totalDeductionsCalc = advanceDeduction + loanDeduction + penaltyDeduction + uniformDeduction + otherDeduction;
    const netSalaryCalc = totalEarningsCalc - totalDeductionsCalc;
    
    const content = `
        <table class="view-popup-table">
            <tr><td>Employee ID</td><td>${employee.employee_id || 'N/A'}</td></tr>
            <tr><td>Employee Name</td><td>${employee.full_name || 'N/A'}</td></tr>
            <tr><td>Month/Year</td><td>${monthName} ${year}</td></tr>
            <tr><td colspan="2"><strong style="color: var(--text-primary);">Earnings</strong></td></tr>
            <tr><td>Base Salary</td><td>₹${baseSalary.toLocaleString('en-IN')}</td></tr>
            ${allowances > 0 ? `<tr><td>Allowances</td><td>₹${allowances.toLocaleString('en-IN')}</td></tr>` : ''}
            ${bonus > 0 ? `<tr><td>Bonus</td><td>₹${bonus.toLocaleString('en-IN')}</td></tr>` : ''}
            ${overtime > 0 ? `<tr><td>Overtime</td><td>₹${overtime.toLocaleString('en-IN')}</td></tr>` : ''}
            <tr><td><strong>Total Earnings</strong></td><td><strong>₹${totalEarningsCalc.toLocaleString('en-IN')}</strong></td></tr>
            <tr><td colspan="2"><strong style="color: var(--text-primary);">Deductions</strong></td></tr>
            ${advanceDeduction > 0 ? `<tr><td>Advance Deduction</td><td>₹${advanceDeduction.toLocaleString('en-IN')}</td></tr>` : ''}
            ${loanDeduction > 0 ? `<tr><td>Loan Deduction</td><td>₹${loanDeduction.toLocaleString('en-IN')}</td></tr>` : ''}
            ${penaltyDeduction > 0 ? `<tr><td>Penalty Deduction</td><td>₹${penaltyDeduction.toLocaleString('en-IN')}</td></tr>` : ''}
            ${uniformDeduction > 0 ? `<tr><td>Uniform Deduction</td><td>₹${uniformDeduction.toLocaleString('en-IN')}</td></tr>` : ''}
            ${otherDeduction > 0 ? `<tr><td>Other Deduction</td><td>₹${otherDeduction.toLocaleString('en-IN')}</td></tr>` : ''}
            <tr><td><strong>Total Deductions</strong></td><td><strong>₹${totalDeductionsCalc.toLocaleString('en-IN')}</strong></td></tr>
            <tr><td colspan="2"><strong style="color: var(--text-primary);">Net Salary</strong></td></tr>
            <tr><td><strong>Net Salary</strong></td><td><strong style="color: ${netSalaryCalc >= 0 ? '#28a745' : '#dc3545'}">₹${netSalaryCalc.toLocaleString('en-IN')}</strong></td></tr>
        </table>
    `;
    
    document.getElementById('viewPopupContent').innerHTML = content;
    document.getElementById('viewPopup').classList.add('active');
}

// Calculate Salary for an employee
function calculateSalary(employee, year, month, baseSalary) {
    // Get advances for this month
    const advances = JSON.parse(localStorage.getItem('account_advances') || '[]');
    const monthAdvances = advances.filter(adv => {
        if (adv.employee_id !== employee.employee_id) return false;
        if (adv.status !== 'approved') return false;
        const advDate = new Date(adv.advance_date);
        return advDate.getFullYear() == year && advDate.getMonth() + 1 == month;
    });
    
    // Get loan installments for this month
    const loanInstallments = JSON.parse(localStorage.getItem('account_loan_installments') || '[]');
    const monthLoanDeductions = loanInstallments.filter(inst => {
        if (inst.employee_id !== employee.employee_id) return false;
        if (inst.status !== 'paid' && inst.status !== 'pending') return false;
        const dueDate = new Date(inst.due_date);
        return dueDate.getFullYear() == year && dueDate.getMonth() + 1 == month;
    });
    
    // Get penalties for this month
    const penalties = JSON.parse(localStorage.getItem('account_penalty_reasons') || '[]');
    const monthPenalties = penalties.filter(pen => {
        if (pen.employee_id !== employee.employee_id) return false;
        const penDate = new Date(pen.penalty_date);
        return penDate.getFullYear() == year && penDate.getMonth() + 1 == month;
    });
    
    // Get uniform deductions for this month
    const uniforms = JSON.parse(localStorage.getItem('account_uniform_issues') || '[]');
    const monthUniformDeductions = uniforms.filter(unif => {
        if (unif.employee_id !== employee.employee_id) return false;
        if (unif.payment_method !== 'salary-deduction') return false;
        const issueDate = new Date(unif.issue_date);
        return issueDate.getFullYear() == year && issueDate.getMonth() + 1 == month;
    });
    
    // Calculate totals
    let totalAdvanceDeduction = 0;
    monthAdvances.forEach(adv => {
        if (adv.repayment_method === 'salary-deduction') {
            totalAdvanceDeduction += parseFloat(adv.monthly_deduction || 0);
        } else if (adv.repayment_method === 'lump-sum') {
            totalAdvanceDeduction += parseFloat(adv.advance_amount || 0);
        }
    });
    
    let totalLoanDeduction = 0;
    monthLoanDeductions.forEach(inst => {
        totalLoanDeduction += parseFloat(inst.installment_amount || 0);
    });
    
    let totalPenaltyDeduction = 0;
    monthPenalties.forEach(pen => {
        totalPenaltyDeduction += parseFloat(pen.penalty_amount || 0);
    });
    
    let totalUniformDeduction = 0;
    monthUniformDeductions.forEach(unif => {
        totalUniformDeduction += parseFloat(unif.total_cost || 0);
    });
    
    const totalDeductions = totalAdvanceDeduction + totalLoanDeduction + totalPenaltyDeduction + totalUniformDeduction;
    const netSalary = baseSalary - totalDeductions;
    
    return {
        baseSalary,
        advances: monthAdvances,
        loanInstallments: monthLoanDeductions,
        penalties: monthPenalties,
        uniforms: monthUniformDeductions,
        totalAdvanceDeduction,
        totalLoanDeduction,
        totalPenaltyDeduction,
        totalUniformDeduction,
        totalDeductions,
        netSalary
    };
}

// Create Salary Card HTML
function createSalaryCard(employee, salaryData, monthYear) {
    const card = document.createElement('div');
    card.className = 'salary-card';
    
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 
                       'July', 'August', 'September', 'October', 'November', 'December'];
    const [year, month] = monthYear.split('-');
    const monthName = monthNames[parseInt(month) - 1];
    
    card.innerHTML = `
        <div class="salary-card-header">
            <div>
                <h3>${employee.full_name}</h3>
                <span class="employee-id">${employee.employee_id}</span>
            </div>
            <div>
                <strong>${monthName} ${year}</strong>
            </div>
        </div>
        <div class="salary-breakdown">
            <div class="salary-earnings">
                <h4>Earnings</h4>
                <div class="salary-item">
                    <span class="salary-item-label">Base Salary</span>
                    <span class="salary-item-value">₹${salaryData.baseSalary.toLocaleString('en-IN')}</span>
                </div>
            </div>
            <div class="salary-deductions">
                <h4>Deductions</h4>
                ${salaryData.totalAdvanceDeduction > 0 ? `
                <div class="salary-item">
                    <span class="salary-item-label">Advance</span>
                    <span class="salary-item-value">₹${salaryData.totalAdvanceDeduction.toLocaleString('en-IN')}</span>
                </div>
                ` : ''}
                ${salaryData.totalLoanDeduction > 0 ? `
                <div class="salary-item">
                    <span class="salary-item-label">Loan Installment</span>
                    <span class="salary-item-value">₹${salaryData.totalLoanDeduction.toLocaleString('en-IN')}</span>
                </div>
                ` : ''}
                ${salaryData.totalPenaltyDeduction > 0 ? `
                <div class="salary-item">
                    <span class="salary-item-label">Penalty</span>
                    <span class="salary-item-value">₹${salaryData.totalPenaltyDeduction.toLocaleString('en-IN')}</span>
                </div>
                ` : ''}
                ${salaryData.totalUniformDeduction > 0 ? `
                <div class="salary-item">
                    <span class="salary-item-label">Uniform</span>
                    <span class="salary-item-value">₹${salaryData.totalUniformDeduction.toLocaleString('en-IN')}</span>
                </div>
                ` : ''}
                ${salaryData.totalDeductions === 0 ? `
                <div class="salary-item">
                    <span class="salary-item-label">No Deductions</span>
                    <span class="salary-item-value">₹0</span>
                </div>
                ` : ''}
            </div>
        </div>
        <div class="salary-total">
            <span class="salary-total-label">Net Salary</span>
            <span class="salary-total-value ${salaryData.netSalary < 0 ? 'negative' : ''}">
                ₹${salaryData.netSalary.toLocaleString('en-IN')}
            </span>
        </div>
    `;
    
    return card;
}

// Export Salary Sheet to Excel
function exportSalarySheet() {
    const monthYear = document.getElementById('salaryMonth').value;
    
    if (!monthYear) {
        showNotification('Please select a month and year', 'error');
        return;
    }
    
    // Get current table data
    const tbody = document.getElementById('salaryTableBody');
    if (!tbody || tbody.children.length === 0) {
        showNotification('No salary data to export', 'error');
        return;
    }
    
    // Extract data from displayed table rows
    const salaryData = [];
    Array.from(tbody.querySelectorAll('tr')).forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length >= 6) {
            const employeeText = cells[0].querySelector('h4')?.textContent || '';
            const employeeId = cells[1].textContent.trim();
            const baseSalary = cells[2].textContent.replace('₹', '').replace(/,/g, '').trim();
            const deductions = cells[3].textContent.replace('₹', '').replace(/,/g, '').trim();
            const netSalary = cells[4].textContent.replace('₹', '').replace(/,/g, '').trim();
            const status = cells[5].textContent.trim();
            
            if (employeeId && employeeId !== '-') {
                salaryData.push({
                    'Employee ID': employeeId,
                    'Employee Name': employeeText,
                    'Base Salary': baseSalary,
                    'Total Deductions': deductions,
                    'Net Salary': netSalary,
                    'Status': status
                });
            }
        }
    });
    
    if (salaryData.length === 0) {
        showNotification('No salary data to export', 'error');
        return;
    }
    
    const ws = XLSX.utils.json_to_sheet(salaryData);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Salary Sheet');
    XLSX.writeFile(wb, `Salary_Sheet_${monthYear}_${new Date().toISOString().split('T')[0]}.xlsx`);
    showNotification('Salary sheet exported successfully!', 'success');
}

// Salary Form Submission Handler
const salaryForm = document.getElementById('salaryForm');
if (salaryForm) {
    salaryForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        
        // Convert numeric fields
        data.base_salary = parseFloat(data.base_salary) || 0;
        data.allowances = parseFloat(data.allowances) || 0;
        data.bonus = parseFloat(data.bonus) || 0;
        data.overtime = parseFloat(data.overtime) || 0;
        data.advance_deduction = parseFloat(data.advance_deduction) || 0;
        data.loan_deduction = parseFloat(data.loan_deduction) || 0;
        data.penalty_deduction = parseFloat(data.penalty_deduction) || 0;
        data.uniform_deduction = parseFloat(data.uniform_deduction) || 0;
        data.other_deduction = parseFloat(data.other_deduction) || 0;
        
        // Ensure month_year is set
        if (!data.month_year) {
            const monthInput = document.getElementById('salaryFormMonth');
            if (monthInput) {
                data.month_year = monthInput.value;
            }
        }
        
        // Ensure status is set
        if (!data.status) {
            data.status = 'pending';
        }
        
        if (editingSalaryId) {
            // Update existing record
            const index = salaryRecords.findIndex(s => s.id === editingSalaryId);
            if (index !== -1) {
                salaryRecords[index] = { ...salaryRecords[index], ...data, id: editingSalaryId };
            }
        } else {
            // Create new record
            const newRecord = {
                ...data,
                id: salaryRecords.length > 0 ? Math.max(...salaryRecords.map(s => s.id)) + 1 : 1,
                created_at: new Date().toISOString()
            };
            salaryRecords.push(newRecord);
        }
        
        localStorage.setItem('hr_salary_records', JSON.stringify(salaryRecords));
        
        // Clear employee filter to show all employees after saving
        const employeeFilter = document.getElementById('salaryEmployee');
        if (employeeFilter) {
            employeeFilter.value = '';
        }
        
        generateSalarySheet();
        closeSalaryModal();
        showNotification(editingSalaryId ? 'Salary record updated successfully!' : 'Salary record added successfully!', 'success');
    });
}

// Show notification function
function showNotification(message, type = 'success') {
    // Create notification element
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${type === 'success' ? '#28a745' : '#dc3545'};
        color: white;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        font-size: 14px;
        font-weight: 500;
        animation: slideIn 0.3s ease-out;
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Add animation styles
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Initialize theme
document.addEventListener('DOMContentLoaded', function() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    
    // Initialize salary section
    if (section === 'salary') {
        initializeSalarySummaryCards();
        loadEmployeesForSalary();
        // Auto-generate salary sheet after a short delay
        setTimeout(() => generateSalarySheet(), 500);
    }
});
</script>
@endsection
