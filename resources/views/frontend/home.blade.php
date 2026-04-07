<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} | Clean Architecture</title>
    <style>
        :root {
            --bg: #f4efe6;
            --panel: rgba(255, 251, 245, 0.88);
            --panel-strong: #fffaf3;
            --ink: #1e1c18;
            --muted: #655b4b;
            --line: rgba(30, 28, 24, 0.12);
            --accent: #c6612f;
            --backend: #243b4a;
            --frontend: #7d3c2f;
            --shadow: 0 24px 60px rgba(48, 36, 20, 0.12);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(198, 97, 47, 0.16), transparent 32%),
                radial-gradient(circle at bottom right, rgba(36, 59, 74, 0.16), transparent 28%),
                linear-gradient(135deg, #f7f2e8 0%, #efe6d8 100%);
            min-height: 100vh;
        }

        .shell {
            width: min(1160px, calc(100% - 32px));
            margin: 0 auto;
            padding: 48px 0 72px;
        }

        .hero,
        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 24px;
            box-shadow: var(--shadow);
        }

        .hero-grid,
        .content {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .hero-grid { overflow: hidden; }

        .hero-copy,
        .hero-side,
        .panel {
            padding: 28px;
        }

        .hero-copy { border-right: 1px solid var(--line); }

        .eyebrow,
        .frontend-tag,
        .backend-tag {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 999px;
            font-size: 12px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .eyebrow {
            background: #f2dfc6;
            color: var(--frontend);
        }

        .frontend-tag {
            background: #ecd0c5;
            color: var(--frontend);
        }

        .backend-tag {
            background: #d0e0e9;
            color: var(--backend);
        }

        h1 {
            margin: 18px 0 12px;
            font-size: clamp(2.5rem, 5vw, 4.3rem);
            line-height: 0.98;
        }

        h2 {
            margin: 0;
            font-size: 1.7rem;
        }

        p {
            color: var(--muted);
            line-height: 1.75;
        }

        .quick-links,
        .principles,
        .flow {
            display: grid;
            gap: 12px;
        }

        .quick-links {
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            margin-top: 24px;
        }

        .quick-links a,
        .principles li,
        .flow li {
            text-decoration: none;
            color: var(--ink);
            padding: 14px 16px;
            border-radius: 16px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.62);
        }

        .principles,
        .flow {
            list-style: none;
            margin: 18px 0 0;
            padding: 0;
        }

        .content {
            gap: 22px;
            margin-top: 22px;
        }

        .tree {
            margin-top: 22px;
            white-space: pre-wrap;
            font-family: "Courier New", monospace;
            font-size: 0.95rem;
            line-height: 1.7;
            padding: 18px;
            border-radius: 20px;
            background: #201d18;
            color: #f5eee3;
            overflow: auto;
        }

        @media (max-width: 900px) {
            .hero-grid,
            .content {
                grid-template-columns: 1fr;
            }

            .hero-copy { border-right: 0; border-bottom: 1px solid var(--line); }
        }
    </style>
</head>
<body>
    <div class="shell">
        <section class="hero">
            <div class="hero-grid">
                <div class="hero-copy">
                    <span class="eyebrow">Laravel 11 + Clean Architecture</span>
                    <h1>Frontend va backend tach luong ro rang.</h1>
                    <p>
                        Project nay da duoc chia thanh cac layer <strong>Domain</strong>, <strong>Application</strong>,
                        <strong>Infrastructure</strong> va <strong>Presentation</strong>. Frontend di qua web route va view,
                        backend di qua API route va use case de giu business flow gon va de test.
                    </p>
                    <div class="quick-links">
                        <a href="/api/v1/system/status">API mau: <strong>/api/v1/system/status</strong></a>
                        <a href="/up">Health check: <strong>/up</strong></a>
                    </div>
                </div>
                <div class="hero-side">
                    <h2>Nguyen tac</h2>
                    <ul class="principles">
                        <li>Presentation chi xu ly HTTP, request, response va UI.</li>
                        <li>Application chua use case va dieu phoi luong nghiep vu.</li>
                        <li>Domain giu contract va quy tac cot loi cua he thong.</li>
                        <li>Infrastructure dong vai tro adapter toi DB, queue, mail, cache.</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="content">
            <article class="panel">
                <span class="frontend-tag">Frontend Flow</span>
                <h2>Luong frontend</h2>
                <p>Danh cho SSR, blade, dashboard, auth page va cac man hinh nguoi dung thao tac truc tiep.</p>
                <ul class="flow">
                    @foreach ($frontendFlow as $step)
                        <li>{{ $step }}</li>
                    @endforeach
                </ul>
            </article>
            <article class="panel">
                <span class="backend-tag">Backend Flow</span>
                <h2>Luong backend</h2>
                <p>Danh cho mobile app, SPA, third-party integration va API contract JSON.</p>
                <ul class="flow">
                    @foreach ($backendFlow as $step)
                        <li>{{ $step }}</li>
                    @endforeach
                </ul>
            </article>
        </section>

        <section class="panel" style="margin-top: 22px;">
            <h2>Cau truc thu muc de xuat</h2>
            <p>Moi feature moi co the tiep tuc di theo mau nay de giu codebase on dinh khi project lon dan.</p>
            <div class="tree">app/
|-- Application/
|   `-- System/
|       `-- UseCases/
|           `-- GetSystemStatus.php
|-- Domain/
|   `-- System/
|       `-- Contracts/
|           `-- SystemStatusRepositoryInterface.php
|-- Infrastructure/
|   `-- Persistence/
|       `-- System/
|           `-- LaravelSystemStatusRepository.php
`-- Presentation/
    `-- Http/
        `-- Controllers/
            |-- Api/
            |   `-- V1/
            |       `-- SystemStatusController.php
            `-- Frontend/
                `-- HomeController.php

routes/
|-- web.php
`-- api.php

resources/views/
`-- frontend/
    `-- home.blade.php</div>
        </section>
    </div>
</body>
</html>
