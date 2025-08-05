<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CyberOlympus App')</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            display: flex;
            min-height: 100vh;
            background-color: #f4f4f4;
        }
        .sidebar {
            width: 200px;
            background-color: #2c3e50;
            color: white;
            padding-top: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #ecf0f1;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li {
            margin-bottom: 10px;
        }
        .sidebar ul li a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            transition: background-color 0.3s ease;
        }
        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background-color: #34495e;
        }
        .content {
            flex-grow: 1;
            padding: 20px;
            background-color: #fff;
            margin: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .logout-form {
            padding: 10px 20px;
            border-top: 1px solid #34495e;
            margin-top: auto;
        }
        .logout-form button {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            padding: 10px 0;
            width: 100%;
            text-align: left;
            transition: background-color 0.3s ease;
        }
        .logout-form button:hover {
            background-color: #e74c3c;
        }
        /* General table styles for content pages */
        .content table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .content th, .content td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .content th {
            background-color: #e2e2e2;
        }
        .content .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        .content .pagination button {
            margin: 0 5px;
            padding: 8px 12px;
            border: 1px solid #ddd;
            background-color: #f0f0f0;
            cursor: pointer;
            border-radius: 4px;
        }
        .content .pagination button.active {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
        .content .search-filters, .content .filter-group {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            align-items: flex-end;
        }
        .content .search-filters input, .content .filter-group input {
            flex: 1;
        }
        .content .search-filters button, .content .filter-group button {
            padding: 8px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="sidebar">
        <h2>Menu</h2>
        <ul>
            <li><a href="{{ route('customers.index') }}" class="{{ Request::is('customers*') ? 'active' : '' }}">Customers</a></li>
            <li><a href="{{ route('reports.index') }}" class="{{ Request::is('reports*') ? 'active' : '' }}">Reports</a></li>
        </ul>
        <div class="logout-form">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>
    <div class="content">
        @yield('content')
    </div>
    @yield('scripts')
</body>
</html>