<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Bimbel Nazwa</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            color: #333;
        }

        header {
            background: #6c63ff;
            color: white;
            padding: 20px 35px;
        }

        header h2 {
            margin: 0;
        }

        nav {
            background: white;
            padding: 15px 35px;
            box-shadow: 0 2px 5px #ddd;
        }

        nav a {
            text-decoration: none;
            color: #555;
            margin-right: 25px;
            font-weight: bold;
        }

        nav a:hover {
            color: #6c63ff;
        }

        main {
            padding: 30px;
            max-width: 1200px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #e5e5e5;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            background: #6c63ff;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-danger {
            background: #e74c3c;
        }

        .btn-edit {
            background: #f39c12;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            margin: 8px 0 16px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        label {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #6c63ff;
            color: white;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        .error {
            color: red;
            font-size: 13px;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
        }

        @media(max-width: 700px) {
            main {
                padding: 15px;
                overflow-x: auto;
            }

            nav, header {
                padding: 15px;
            }

            table {
                min-width: 700px;
            }
        }
    </style>
</head>
<body>

<header>
    <h2>🎓 BIMBEL NAZWA</h2>
    <p>Tempat Belajar Anak Menjadi Lebih Pintar</p>
</header>

<nav>
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('siswa.index') }}">Data Siswa</a>
</nav>

<main>
    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</main>

<footer>
    &copy; {{ date('Y') }} Bimbel Nazwa
</footer>
@auth
<div style="text-align:right; padding:15px 25px;">

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit"
            style="
                background:#dc2626;
                color:white;
                padding:10px 20px;
                border:none;
                border-radius:8px;
                cursor:pointer;
                font-size:14px;
            ">
            Logout
        </button>
    </form>

</div>
@endauth
</body>
</html>