<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - AYANSH INDUSTRIAL SECURITY SERVICES</title>
    <style>
        :root {
            --bg-primary: #f5f5f5;
            --bg-secondary: #ffffff;
            --bg-tertiary: #f8f9fa;
            --text-primary: #333333;
            --text-secondary: #666666;
            --text-tertiary: #999999;
            --border-color: #e0e0e0;
            --shadow: rgba(0,0,0,0.1);
            --sidebar-bg: #ffffff;
            --header-bg: #ffffff;
            --card-bg: #ffffff;
            --input-bg: #ffffff;
            --hover-bg: #f8f9fa;
        }//
        
        [data-theme="dark"] {
            --bg-primary: #1a1a1a;
            --bg-secondary: #2d2d2d;
            --bg-tertiary: #252525;
            --text-primary: #ffffff;
            --text-secondary: #cccccc;
            --text-tertiary: #999999;
            --border-color: #404040;
            --shadow: rgba(0,0,0,0.3);
            --sidebar-bg: #252525;
            --header-bg: #2d2d2d;
            --card-bg: #2d2d2d;
            --input-bg: #252525;
            --hover-bg: #353535;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            display: flex;
            min-height: 100vh;
            transition: background-color 0.3s, color 0.3s;
        }
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            box-shadow: 2px 0 10px var(--shadow);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: background-color 0.3s;
        }
        .sidebar-header {
            padding: 15px 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
        }
        .sidebar-header-content {
            width: 100%;
        }
        .sidebar-header-content h2 {
            font-size: 13px;
            margin-bottom: 2px;
            margin-top: 0;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            word-wrap: break-word;
            color: #ffffff;
        }
        .sidebar-header-content p {
            font-size: 10px;
            margin: 0;
            opacity: 0.9;
            font-weight: 400;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.95);
        }
        .sidebar-menu {
            flex: 1;
            padding: 20px 0;
        }
        .menu-item {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: var(--text-primary);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        .menu-item:hover {
            background: var(--hover-bg);
            border-left-color: #667eea;
        }
        .menu-item.active {
            background: var(--hover-bg);
            border-left-color: #667eea;
            color: #667eea;
            font-weight: 600;
        }
        .menu-item.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }
        .menu-item.has-dropdown {
            cursor: pointer;
        }
        .menu-icon {
            width: 24px;
            height: 24px;
            margin-right: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .menu-text {
            flex: 1;
        }
        .menu-title {
            font-size: 14px;
            font-weight: 500;
        }
        .menu-desc {
            font-size: 11px;
            color: var(--text-secondary);
            margin-top: 2px;
        }
        .menu-arrow {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s;
            font-size: 12px;
        }
        .menu-item.has-dropdown.active .menu-arrow {
            transform: rotate(180deg);
        }
        .dropdown-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
            background: var(--bg-tertiary);
        }
        .menu-item.has-dropdown.active + .dropdown-menu {
            max-height: 500px;
        }
        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 12px 20px 12px 56px;
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
            font-size: 13px;
        }
        .dropdown-item:hover {
            background: var(--hover-bg);
            border-left-color: #667eea;
            color: #667eea;
        }
        .dropdown-item.active {
            background: var(--hover-bg);
            border-left-color: #667eea;
            color: #667eea;
            font-weight: 600;
        }
        .dropdown-icon {
            width: 16px;
            height: 16px;
            margin-right: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid var(--border-color);
        }
        
        .theme-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 15px;
            margin: 10px 20px;
            background: var(--bg-tertiary);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            cursor: pointer;
            color: var(--text-primary);
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .theme-toggle:hover {
            background: var(--hover-bg);
            border-color: #667eea;
        }
        .theme-toggle-icon {
            font-size: 16px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        .user-details {
            flex: 1;
        }
        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
        }
        .user-role {
            font-size: 12px;
            color: var(--text-secondary);
        }
        .logout-btn {
            width: 100%;
            padding: 10px;
            background: var(--bg-tertiary);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            color: var(--text-primary);
            transition: all 0.3s;
        }
        .logout-btn:hover {
            background: var(--hover-bg);
        }
        .main-content {
            flex: 1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
        }
        .header {
            background: var(--header-bg);
            padding: 20px 40px;
            box-shadow: 0 2px 10px var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background-color 0.3s;
        }
        .header-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .header-logo img {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }
        .header h1 {
            font-size: 24px;
            color: var(--text-primary);
        }
        .content-area {
            flex: 1;
            padding: 30px 40px;
            overflow-y: auto;
            background: var(--bg-primary);
            transition: background-color 0.3s;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('logo.webp') }}" alt="AYANSH INDUSTRIAL SECURITY SERVICES Logo" class="logo" onerror="this.style.display='none'">
            <div class="sidebar-header-content">
                <h2>AYANSH INDUSTRIAL SECURITY SERVICES</h2>
                <p>Management System</p>
            </div>
        </div>
        <nav class="sidebar-menu">
            @php
                $user = Auth::user();
                $isAdmin = $user->hasRole('admin');
                $userRoles = $user->roles->pluck('slug')->toArray();
            @endphp

            <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <div class="menu-icon">🏠</div>
                <div class="menu-text">
                    <div class="menu-title">Dashboard</div>
                </div>
            </a>

            @if($isAdmin || in_array('marketing', $userRoles))
            <a href="{{ route('marketing.index') }}" class="menu-item {{ request()->routeIs('marketing.*') ? 'active' : '' }}">
                <div class="menu-icon">📊</div>
                <div class="menu-text">
                    <div class="menu-title">Marketing</div>
                    <div class="menu-desc">Clients & deployments</div>
                </div>
            </a>
            @endif

            @if($isAdmin || in_array('operations', $userRoles))
            <a href="{{ route('operations.index') }}" class="menu-item {{ request()->routeIs('operations.*') ? 'active' : '' }}">
                <div class="menu-icon">⚙️</div>
                <div class="menu-text">
                    <div class="menu-title">Operations</div>
                    <div class="menu-desc">Site management</div>
                </div>
            </a>
            @endif

            @if($isAdmin || in_array('hr', $userRoles))
            <div class="menu-item has-dropdown {{ request()->routeIs('hr.*') ? 'active' : '' }}" onclick="toggleHRDropdown(event)">
                <div class="menu-icon">👥</div>
                <div class="menu-text">
                    <div class="menu-title">HR</div>
                    <div class="menu-desc">Employee management</div>
                </div>
                <div class="menu-arrow">▼</div>
            </div>
            <div class="dropdown-menu">
                <a href="{{ route('hr.index') }}?section=enrollment" class="dropdown-item {{ request()->routeIs('hr.index') && request()->get('section') == 'enrollment' ? 'active' : '' }}" data-section="enrollment">
                    <span class="dropdown-icon">📝</span>
                    <span>Enrollment Form</span>
                </a>
                <a href="{{ route('hr.index') }}?section=document" class="dropdown-item {{ request()->routeIs('hr.index') && request()->get('section') == 'document' ? 'active' : '' }}" data-section="document">
                    <span class="dropdown-icon">📄</span>
                    <span>Document Form</span>
                </a>
                <a href="{{ route('hr.index') }}?section=idcard" class="dropdown-item {{ request()->routeIs('hr.index') && request()->get('section') == 'idcard' ? 'active' : '' }}" data-section="idcard">
                    <span class="dropdown-icon">🆔</span>
                    <span>ID Card Form</span>
                </a>
                <a href="{{ route('hr.index') }}?section=pfesic" class="dropdown-item {{ request()->routeIs('hr.index') && request()->get('section') == 'pfesic' ? 'active' : '' }}" data-section="pfesic">
                    <span class="dropdown-icon">💼</span>
                    <span>PF & ESIC Number</span>
                </a>
                <a href="{{ route('hr.index') }}?section=invoice" class="dropdown-item {{ request()->routeIs('hr.index') && request()->get('section') == 'invoice' ? 'active' : '' }}" data-section="invoice">
                    <span class="dropdown-icon">🧾</span>
                    <span>Invoice</span>
                </a>
                <a href="{{ route('hr.index') }}?section=salary" class="dropdown-item {{ request()->routeIs('hr.index') && request()->get('section') == 'salary' ? 'active' : '' }}" data-section="salary">
                    <span class="dropdown-icon">💰</span>
                    <span>Salary Sheet</span>
                </a>
            </div>
            @endif

            @if($isAdmin || in_array('account', $userRoles))
            <div class="menu-item has-dropdown {{ request()->routeIs('account.*') ? 'active' : '' }}" onclick="toggleAccountDropdown(event)">
                <div class="menu-icon">💰</div>
                <div class="menu-text">
                    <div class="menu-title">Account</div>
                    <div class="menu-desc">Financial management</div>
                </div>
                <div class="menu-arrow">▼</div>
            </div>
            <div class="dropdown-menu">
                <a href="{{ route('account.index') }}?section=advance" class="dropdown-item {{ request()->routeIs('account.index') && request()->get('section') == 'advance' ? 'active' : '' }}" data-section="advance">
                    <span class="dropdown-icon">💵</span>
                    <span>Advance</span>
                </a>
                <a href="{{ route('account.index') }}?section=loan" class="dropdown-item {{ request()->routeIs('account.index') && request()->get('section') == 'loan' ? 'active' : '' }}" data-section="loan">
                    <span class="dropdown-icon">🏦</span>
                    <span>Loan</span>
                </a>
                <a href="{{ route('account.index') }}?section=loan-installment" class="dropdown-item {{ request()->routeIs('account.index') && request()->get('section') == 'loan-installment' ? 'active' : '' }}" data-section="loan-installment">
                    <span class="dropdown-icon">📅</span>
                    <span>Loan Installment</span>
                </a>
                <a href="{{ route('account.index') }}?section=room-deposit" class="dropdown-item {{ request()->routeIs('account.index') && request()->get('section') == 'room-deposit' ? 'active' : '' }}" data-section="room-deposit">
                    <span class="dropdown-icon">🏠</span>
                    <span>Room Deposit</span>
                </a>
                <a href="{{ route('account.index') }}?section=deployment-cost" class="dropdown-item {{ request()->routeIs('account.index') && request()->get('section') == 'deployment-cost' ? 'active' : '' }}" data-section="deployment-cost">
                    <span class="dropdown-icon">🚚</span>
                    <span>Deployment Cost & Site Expenses</span>
                </a>
                <a href="{{ route('account.index') }}?section=uniform-issue" class="dropdown-item {{ request()->routeIs('account.index') && request()->get('section') == 'uniform-issue' ? 'active' : '' }}" data-section="uniform-issue">
                    <span class="dropdown-icon">👔</span>
                    <span>Uniform Issue</span>
                </a>
                <a href="{{ route('account.index') }}?section=penalty-reason" class="dropdown-item {{ request()->routeIs('account.index') && request()->get('section') == 'penalty-reason' ? 'active' : '' }}" data-section="penalty-reason">
                    <span class="dropdown-icon">⚠️</span>
                    <span>Penalty Reason</span>
                </a>
            </div>
            @endif

            @if($isAdmin || in_array('field-officer', $userRoles))
            <div class="menu-item has-dropdown {{ request()->routeIs('field-officer.*') ? 'active' : '' }}" onclick="toggleFieldOfficerDropdown(event)">
                <div class="menu-icon">🏢</div>
                <div class="menu-text">
                    <div class="menu-title">Field Officer</div>
                    <div class="menu-desc">Site visits</div>
                </div>
                <div class="menu-arrow">▼</div>
            </div>
            <div class="dropdown-menu">
                <a href="{{ route('field-officer.index') }}?section=site-name" class="dropdown-item {{ request()->routeIs('field-officer.index') && request()->get('section') == 'site-name' ? 'active' : '' }}" data-section="site-name">
                    <span class="dropdown-icon">🏢</span>
                    <span>Site Name</span>
                </a>
                <a href="{{ route('field-officer.index') }}?section=supervisor-guards" class="dropdown-item {{ request()->routeIs('field-officer.index') && request()->get('section') == 'supervisor-guards' ? 'active' : '' }}" data-section="supervisor-guards">
                    <span class="dropdown-icon">👥</span>
                    <span>Supervisor and Guards on Site</span>
                </a>
                <a href="{{ route('field-officer.index') }}?section=site-start-date" class="dropdown-item {{ request()->routeIs('field-officer.index') && request()->get('section') == 'site-start-date' ? 'active' : '' }}" data-section="site-start-date">
                    <span class="dropdown-icon">📅</span>
                    <span>Site Start Date</span>
                </a>
                <a href="{{ route('field-officer.index') }}?section=new-deployment" class="dropdown-item {{ request()->routeIs('field-officer.index') && request()->get('section') == 'new-deployment' ? 'active' : '' }}" data-section="new-deployment">
                    <span class="dropdown-icon">🚀</span>
                    <span>Date of New Deployment</span>
                </a>
                <a href="{{ route('field-officer.index') }}?section=site-name-number" class="dropdown-item {{ request()->routeIs('field-officer.index') && request()->get('section') == 'site-name-number' ? 'active' : '' }}" data-section="site-name-number">
                    <span class="dropdown-icon">🔢</span>
                    <span>Site Name and Number</span>
                </a>
                <a href="{{ route('field-officer.index') }}?section=supervisors-guards" class="dropdown-item {{ request()->routeIs('field-officer.index') && request()->get('section') == 'supervisors-guards' ? 'active' : '' }}" data-section="supervisors-guards">
                    <span class="dropdown-icon">👔</span>
                    <span>Supervisors and Guards</span>
                </a>
            </div>
            @endif
        </nav>
        <div class="sidebar-footer">
            <div class="theme-toggle" onclick="toggleTheme()">
                <span class="theme-toggle-icon" id="themeIcon">🌙</span>
                <span id="themeText">Dark Mode</span>
            </div>
            <div class="user-info">
                <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div class="user-details">
                    <div class="user-name">{{ $user->name }}</div>
                    <div class="user-role">
                        @foreach($user->roles as $role)
                            {{ $role->name }}@if(!$loop->last), @endif
                        @endforeach
                    </div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <div class="header-logo">
                <img src="{{ asset('logo.webp') }}" alt="AYANSH INDUSTRIAL SECURITY SERVICES Logo" onerror="this.style.display='none'">
                <h1>@yield('page-title', 'Dashboard')</h1>
            </div>
        </div>
        <div class="content-area">
            @yield('content')
        </div>
    </div>

    <script>
        function toggleHRDropdown(event) {
            event.preventDefault();
            const menuItem = event.currentTarget;
            const dropdown = menuItem.nextElementSibling;
            
            // Toggle active class
            menuItem.classList.toggle('active');
            
            // Close other dropdowns if any
            document.querySelectorAll('.menu-item.has-dropdown').forEach(item => {
                if (item !== menuItem) {
                    item.classList.remove('active');
                }
            });
        }

        function toggleAccountDropdown(event) {
            event.preventDefault();
            const menuItem = event.currentTarget;
            const dropdown = menuItem.nextElementSibling;
            
            // Toggle active class
            menuItem.classList.toggle('active');
            
            // Close other dropdowns if any
            document.querySelectorAll('.menu-item.has-dropdown').forEach(item => {
                if (item !== menuItem) {
                    item.classList.remove('active');
                }
            });
        }

        function toggleFieldOfficerDropdown(event) {
            event.preventDefault();
            const menuItem = event.currentTarget;
            const dropdown = menuItem.nextElementSibling;
            
            // Toggle active class
            menuItem.classList.toggle('active');
            
            // Close other dropdowns if any
            document.querySelectorAll('.menu-item.has-dropdown').forEach(item => {
                if (item !== menuItem) {
                    item.classList.remove('active');
                }
            });
        }

        // Handle dropdown and auto-open when on HR or Account page
        document.addEventListener('DOMContentLoaded', function() {
            // If on HR page, open the HR dropdown automatically
            @if(request()->routeIs('hr.*'))
            const hrMenuItems = document.querySelectorAll('.menu-item.has-dropdown');
            hrMenuItems.forEach(item => {
                const nextSibling = item.nextElementSibling;
                if (nextSibling && nextSibling.querySelector('a[href*="hr"]')) {
                    item.classList.add('active');
                }
            });
            @endif
            
            // If on Account page, open the Account dropdown automatically
            @if(request()->routeIs('account.*'))
            const accountMenuItems = document.querySelectorAll('.menu-item.has-dropdown');
            accountMenuItems.forEach(item => {
                const nextSibling = item.nextElementSibling;
                if (nextSibling && nextSibling.querySelector('a[href*="account"]')) {
                    item.classList.add('active');
                }
            });
            @endif
            
            // If on Field Officer page, open the Field Officer dropdown automatically
            @if(request()->routeIs('field-officer.*'))
            const fieldOfficerMenuItems = document.querySelectorAll('.menu-item.has-dropdown');
            fieldOfficerMenuItems.forEach(item => {
                const nextSibling = item.nextElementSibling;
                if (nextSibling && nextSibling.querySelector('a[href*="field-officer"]')) {
                    item.classList.add('active');
                }
            });
            @endif
        });
        
        // Theme toggle functionality
        function toggleTheme() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        }
        
        function updateThemeIcon(theme) {
            const icon = document.getElementById('themeIcon');
            const text = document.getElementById('themeText');
            if (icon && text) {
                if (theme === 'dark') {
                    icon.textContent = '☀️';
                    text.textContent = 'Light Mode';
                } else {
                    icon.textContent = '🌙';
                    text.textContent = 'Dark Mode';
                }
            }
        }
        
        // Initialize theme on page load
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            updateThemeIcon(savedTheme);
        });
    </script>
</body>
</html>

