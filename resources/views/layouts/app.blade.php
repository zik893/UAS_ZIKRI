<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | PSB SMK Jaya ZIKRI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-dark: #0f172a;    /* Navy gelap profesional */
            --accent-blue: #3b82f6;     /* Biru aksen cerah */
            --bg-soft: #f8fafc;         /* Background abu-abu sangat muda */
        }

        html, body {
            height: 100%;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-soft);
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR - Dibikin Dark & Clean */
        .topbar {
            background: var(--primary-dark);
            padding: 14px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-bottom: 3px solid var(--accent-blue);
        }

        .app-title {
            font-weight: 700;
            font-size: 20px;
            color: #ffffff;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .app-title span {
            color: var(--accent-blue);
        }

        .content-wrapper {
            flex: 1;
        }

        /* Tombol Logout - Lebih Elegan */
        .btn-logout {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 13px;
            padding: 6px 16px;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
        }

        /* Footer - Minimalis */
        footer {
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="app-title">
            PSB <span>SMK</span> Jaya ZIKRI
        </div>

        <form action="/logout" method="POST" class="m-0">
            @csrf
            <button class="btn btn-logout fw-semibold">
                Logout
            </button>
        </form>
    </div>
</div>

<div class="content-wrapper">
    <div class="container my-4">
        @yield('content')
    </div>
</div>

<footer class="text-center py-3">
    © 2026 PSB SMK Jaya
</footer>

</body>
</html>