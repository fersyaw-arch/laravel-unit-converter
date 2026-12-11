<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Unit Converter – Aplikasi Konversi Satuan')</title>
    <style>
        :root {
            --bg-page: #f8fafc;
            --bg-surface: #ffffff;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --border-color: #cbd5e1;
            --accent: #1d4ed8;
            --accent-hover: #1e40af;
            --error-bg: #fef2f2;
            --error-border: #dc2626;
            --error-text: #991b1b;
            --success-bg: #eff6ff;
            --success-border: #2563eb;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-primary);
            line-height: 1.6;
        }
        .container {
            max-width: 760px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        .site-header {
            background-color: var(--bg-surface);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 0;
        }
        .brand-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        .brand-title {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
            text-decoration: none;
            color: var(--text-primary);
        }
        .category-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.875rem;
        }
        .nav-link {
            display: inline-block;
            padding: 0.45rem 0.9rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            text-decoration: none;
            color: var(--text-primary);
            background-color: var(--bg-surface);
            font-size: 0.95rem;
            font-weight: 500;
        }
        .nav-link:hover {
            border-color: var(--accent);
            color: var(--accent);
        }
        .nav-link.is-active {
            background-color: var(--accent);
            border-color: var(--accent);
            color: #ffffff;
        }
        .main-content {
            padding: 1.75rem 0 2.5rem;
        }
        .card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.25rem;
        }
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 1rem;
            margin-top: 1.25rem;
        }
        .category-card {
            display: block;
            padding: 1.25rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            text-decoration: none;
            color: var(--text-primary);
            background-color: var(--bg-surface);
        }
        .category-card:hover {
            border-color: var(--accent);
        }
        .form-group {
            margin-bottom: 1.1rem;
        }
        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.35rem;
        }
        .form-control {
            width: 100%;
            padding: 0.6rem 0.75rem;
            font-size: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background-color: #ffffff;
        }
        .form-control[aria-invalid="true"] {
            border-color: var(--error-border);
            background-color: var(--error-bg);
        }
        .field-error {
            margin: 0.35rem 0 0;
            font-size: 0.875rem;
            color: var(--error-text);
            font-weight: 500;
        }
        .alert-error {
            padding: 0.85rem 1rem;
            margin-bottom: 1rem;
            border: 1px solid var(--error-border);
            background-color: var(--error-bg);
            color: var(--error-text);
            border-radius: 6px;
        }
        .btn-primary {
            display: inline-block;
            padding: 0.65rem 1.35rem;
            font-size: 1rem;
            font-weight: 600;
            color: #ffffff;
            background-color: var(--accent);
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn-primary:hover {
            background-color: var(--accent-hover);
        }
        .result-box {
            padding: 1.25rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background-color: var(--bg-surface);
        }
        .result-box.has-result {
            border-color: var(--success-border);
            background-color: var(--success-bg);
        }
        .result-value {
            font-size: 1.35rem;
            font-weight: 700;
            margin: 0.35rem 0;
        }
        .text-muted {
            color: var(--text-secondary);
            font-size: 0.925rem;
        }
        .site-footer {
            border-top: 1px solid var(--border-color);
            padding: 1.25rem 0;
            color: var(--text-secondary);
            font-size: 0.875rem;
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="brand-row">
                <a href="{{ route('converter.index') }}" class="brand-title">
                    Unit Converter
                </a>
                <span class="text-muted">Konversi Satuan Presisi Tinggi</span>
            </div>

            <x-category-nav
                :categories="$categories ?? []"
                :active-category="$activeCategory ?? null"
            />
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            Unit Converter &mdash; Dibangun dengan Laravel &amp; Blade Template Engine.
        </div>
    </footer>
</body>
</html>
