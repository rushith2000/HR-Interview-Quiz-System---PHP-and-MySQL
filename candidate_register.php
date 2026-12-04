<?php
include('db.php');

header('Content-Type: text/html; charset=UTF-8');

function ensureCandidateColumns($conn) {
    $requiredColumns = [
        'name' => "ADD COLUMN `name` VARCHAR(150) NOT NULL DEFAULT ''",
        'nic' => "ADD COLUMN `nic` VARCHAR(20) NOT NULL DEFAULT ''",
        'score' => "ADD COLUMN `score` INT NOT NULL DEFAULT 0",
        'category' => "ADD COLUMN `category` VARCHAR(50) NOT NULL DEFAULT 'Registered'",
        'created_at' => "ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP"
    ];

    $existingColumns = [];
    $columnsResult = $conn->query("SHOW COLUMNS FROM employees");
    if ($columnsResult) {
        while ($column = $columnsResult->fetch_assoc()) {
            $existingColumns[] = $column['Field'];
        }
    }

    $alterParts = [];
    foreach ($requiredColumns as $columnName => $alterSql) {
        if (!in_array($columnName, $existingColumns, true)) {
            $alterParts[] = $alterSql;
        }
    }

    if ($alterParts) {
        return $conn->query("ALTER TABLE employees " . implode(", ", $alterParts));
    }

    return true;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $nic = strtoupper(trim($_POST['nic'] ?? ''));

    if ($name === '' || $nic === '') {
        $error = 'Please fill candidate name and NIC number.';
    } elseif (!ensureCandidateColumns($conn)) {
        $error = 'Could not prepare candidate table: ' . $conn->error;
    } else {
        $stmt = $conn->prepare("INSERT INTO employees (`name`, `nic`, `score`, `category`) VALUES (?, ?, 0, 'Registered')");
        if ($stmt) {
            $stmt->bind_param("ss", $name, $nic);
            if ($stmt->execute()) {
                $candidateId = $stmt->insert_id;
                $stmt->close();
                header("Location: interview.php?candidate_id=" . (int)$candidateId);
                exit();
            }
            $error = 'Could not register candidate: ' . $stmt->error;
            $stmt->close();
        } else {
            $error = 'Could not prepare registration: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Candidate Register - Smart Interview System</title>
    <style>
        :root {
            --bg: #f4f7fb;
            --ink: #142033;
            --muted: #617089;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --panel: #ffffff;
            --line: #d9e3f0;
            --danger: #dc2626;
            --shadow: 0 22px 55px rgba(20, 32, 51, 0.14);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background:
                linear-gradient(120deg, rgba(37, 99, 235, 0.1), transparent 34%),
                linear-gradient(320deg, rgba(22, 163, 74, 0.1), transparent 34%),
                var(--bg);
        }

        .register-card {
            width: min(560px, 100%);
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 28px;
            box-shadow: var(--shadow);
        }

        .top-link {
            display: inline-flex;
            margin-bottom: 18px;
            color: var(--primary-dark);
            text-decoration: none;
            font-weight: 700;
        }

        h1 {
            margin: 0;
            font-size: 2rem;
            letter-spacing: 0;
        }

        .lead {
            margin: 10px 0 24px;
            color: var(--muted);
            line-height: 1.65;
        }

        .alert {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 12px;
            color: #7f1d1d;
            background: #fee2e2;
            border: 1px solid #fecaca;
            font-weight: 600;
        }

        .field {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 800;
        }

        input,
        select {
            width: 100%;
            min-height: 46px;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 10px 12px;
            font: inherit;
            color: var(--ink);
            background: #fff;
            outline: none;
            transition: border-color 160ms ease, box-shadow 160ms ease;
        }

        input:focus,
        select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 24px;
        }

        .btn {
            min-height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 12px;
            border: 1px solid transparent;
            text-decoration: none;
            font-weight: 800;
            cursor: pointer;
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

        @media (max-width: 480px) {
            .register-card {
                padding: 22px 18px;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="assets/star-theme.css">
</head>
<body class="candidate-register-page">
    <main class="register-card">
        <img class="card-logo" src="assets/star-logo.jpg" alt="STAR logo">
        <a class="top-link" href="index.php">Back to Home</a>
        <h1>STAR Candidate Register</h1>
        <p class="lead">Register candidate details before starting the interview.</p>

        <?php if ($error): ?>
            <div class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="field">
                <label for="name">Candidate Name</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="field">
                <label for="nic">NIC Number</label>
                <input type="text" id="nic" name="nic" value="<?= htmlspecialchars($_POST['nic'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="actions">
                <button class="btn btn-primary" type="submit">Register and Start Interview</button>
                <a class="btn btn-secondary" href="index.php">Back to Home</a>
            </div>
        </form>
    </main>
</body>
</html>
