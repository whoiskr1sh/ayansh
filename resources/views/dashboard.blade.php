@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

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
    }
    
    .dashboard-welcome-card {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 2px 10px var(--shadow);
        margin-bottom: 30px;
        transition: background-color 0.3s;
    }
    
    .dashboard-welcome-card h2 {
        color: var(--text-primary);
        margin-bottom: 10px;
        transition: color 0.3s;
    }
    
    .dashboard-welcome-card p {
        color: var(--text-secondary);
        line-height: 1.6;
        margin-bottom: 15px;
        transition: color 0.3s;
    }
    
    .dashboard-welcome-card strong {
        color: var(--text-primary);
        transition: color 0.3s;
    }
    
    .role-badge {
        display: inline-block;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        margin-top: 10px;
        margin-right: 5px;
    }
    
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }
    
    .dashboard-card {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px var(--shadow);
        transition: all 0.3s;
    }
    
    .dashboard-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px var(--shadow);
    }
    
    .dashboard-card h3 {
        color: #667eea;
        margin-bottom: 10px;
        font-size: 18px;
    }
    
    .dashboard-card p {
        color: var(--text-secondary);
        font-size: 14px;
        margin-bottom: 15px;
        transition: color 0.3s;
    }
    
    .dashboard-card a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: opacity 0.3s;
    }
    
    .dashboard-card a:hover {
        opacity: 0.8;
    }
</style>

<div class="dashboard-welcome-card">
    <h2>Welcome to your Dashboard!</h2>
    <p>You are logged in as <strong>{{ Auth::user()->email }}</strong></p>
    <div>
        <strong>Your Roles:</strong>
        @foreach(Auth::user()->roles as $role)
            <span class="role-badge">{{ $role->name }}</span>
        @endforeach
    </div>
</div>

<div class="dashboard-grid">
    @php
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin');
        $userRoles = $user->roles->pluck('slug')->toArray();
    @endphp

    @if($isAdmin || in_array('marketing', $userRoles))
    <div class="dashboard-card">
        <h3>📊 Marketing</h3>
        <p>Manage clients, follow-ups, and deployments</p>
        <a href="{{ route('marketing.index') }}">View Section →</a>
    </div>
    @endif

    @if($isAdmin || in_array('operations', $userRoles))
    <div class="dashboard-card">
        <h3>⚙️ Operations</h3>
        <p>Handle site management and guard assignments</p>
        <a href="{{ route('operations.index') }}">View Section →</a>
    </div>
    @endif

    @if($isAdmin || in_array('hr', $userRoles))
    <div class="dashboard-card">
        <h3>👥 HR</h3>
        <p>Employee enrollment and document management</p>
        <a href="{{ route('hr.index') }}">View Section →</a>
    </div>
    @endif

    @if($isAdmin || in_array('account', $userRoles))
    <div class="dashboard-card">
        <h3>💰 Account</h3>
        <p>Financial management and expense tracking</p>
        <a href="{{ route('account.index') }}">View Section →</a>
    </div>
    @endif

    @if($isAdmin || in_array('field-officer', $userRoles))
    <div class="dashboard-card">
        <h3>🏢 Field Officer</h3>
        <p>Site visits and on-ground operations</p>
        <a href="{{ route('field-officer.index') }}">View Section →</a>
    </div>
    @endif
</div>

<script>
// Initialize theme
document.addEventListener('DOMContentLoaded', function() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
});
</script>
@endsection
