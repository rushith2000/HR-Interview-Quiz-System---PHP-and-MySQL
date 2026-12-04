<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Smart Interview System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Sinhala:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f4f7fb;
            --ink: #142033;
            --muted: #617089;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --panel: #ffffff;
            --line: #d9e3f0;
            --success: #16a34a;
            --warning: #f59e0b;
            --shadow: 0 22px 55px rgba(20, 32, 51, 0.14);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Noto Sans Sinhala", "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background:
                linear-gradient(120deg, rgba(37, 99, 235, 0.1), transparent 34%),
                linear-gradient(320deg, rgba(22, 163, 74, 0.1), transparent 34%),
                var(--bg);
        }

        .page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            width: min(1120px, calc(100% - 32px));
            margin: 0 auto;
            padding: 24px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            font-size: 1.05rem;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--success));
            box-shadow: 0 12px 25px rgba(37, 99, 235, 0.28);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .hero {
            width: min(1120px, calc(100% - 32px));
            margin: auto;
            padding: 28px 0 56px;
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(320px, 0.9fr);
            gap: 36px;
            align-items: center;
        }

        .hero-copy {
            max-width: 650px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 18px;
            color: var(--primary-dark);
            font-weight: 700;
            font-size: 0.94rem;
        }

        .eyebrow::before {
            content: "";
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--success);
        }

        h1 {
            margin: 0;
            font-size: clamp(2.2rem, 5vw, 4.5rem);
            line-height: 1.03;
            letter-spacing: 0;
        }

        .lead {
            margin: 22px 0 0;
            max-width: 590px;
            color: var(--muted);
            font-size: 1.08rem;
            line-height: 1.8;
        }

        .actions {
            margin-top: 30px;
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn {
            min-height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 18px;
            border-radius: 12px;
            border: 1px solid transparent;
            text-decoration: none;
            font-weight: 800;
            transition: transform 160ms ease, box-shadow 160ms ease, background 160ms ease;
        }

        .btn:hover,
        .btn:focus {
            transform: translateY(-1px);
        }

        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.28);
        }

        .btn-secondary {
            color: var(--ink);
            background: #fff;
            border-color: var(--line);
        }

        .panel {
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid rgba(217, 227, 240, 0.85);
            border-radius: 18px;
            box-shadow: var(--shadow);
            padding: 22px;
        }

        .panel h2 {
            margin: 0 0 18px;
            font-size: 1.22rem;
        }

        .steps {
            display: grid;
            gap: 14px;
        }

        .step {
            display: grid;
            grid-template-columns: 42px 1fr;
            gap: 13px;
            padding: 14px;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: #fff;
        }

        .step-number {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: #fff;
            background: var(--primary);
            font-weight: 800;
        }

        .step:nth-child(2) .step-number {
            background: var(--warning);
        }

        .step:nth-child(3) .step-number {
            background: var(--success);
        }

        .step h3 {
            margin: 0 0 4px;
            font-size: 1rem;
        }

        .step p {
            margin: 0;
            color: var(--muted);
            line-height: 1.55;
            font-size: 0.92rem;
        }

        @media (max-width: 820px) {
            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .nav-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .hero {
                grid-template-columns: 1fr;
                padding-top: 8px;
            }
        }

        @media (max-width: 480px) {
            .btn {
                width: 100%;
            }

            .panel {
                padding: 16px;
            }

            .step {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="assets/star-theme.css">
</head>
<body class="index-home">
    <main class="page">
        <header class="topbar">
            <div class="brand">
                <span class="brand-mark"><img class="brand-logo" src="assets/star-logo.jpg" alt="STAR logo"></span>
                <span>Smart Interview System</span>
            </div>
            <nav class="nav-actions" aria-label="Main navigation">
                <a class="btn btn-secondary" href="login.php">Admin Login</a>
                <a class="btn btn-secondary" href="candidate_register.php">Candidate Register</a>
                <a class="btn btn-primary" href="candidate_register.php">Start Interview</a>
            </nav>
        </header>

        <section class="hero">
            <div class="hero-copy">
                <img class="page-logo" src="assets/star-logo.jpg" alt="STAR logo">
                <p class="eyebrow">Garment HR candidate screening</p>
                <h1>STAR Smart Interview System</h1>
                <p class="lead">
                    Run a structured Sinhala interview, calculate a candidate score, and review hiring categories from the admin dashboard.
                </p>
                <div class="actions">
                    <a class="btn btn-secondary" href="candidate_register.php">Candidate Register</a>
                    <a class="btn btn-primary" href="candidate_register.php">Start New Interview</a>
                    <a class="btn btn-secondary" href="dashboard.php">View Dashboard</a>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
