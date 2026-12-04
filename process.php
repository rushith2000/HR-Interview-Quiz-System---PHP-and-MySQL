<?php
session_start();
include('db.php');

$isAdminLoggedIn = !empty($_SESSION['admin']);

// GET SCORE
$score = isset($_POST['score']) ? intval($_POST['score']) : 0;
$score = max(0, min(100, $score));
$rawScore = isset($_POST['raw_score']) ? intval($_POST['raw_score']) : 0;
$candidateId = isset($_POST['candidate_id']) ? intval($_POST['candidate_id']) : 0;

// CATEGORY LOGIC (OUT OF 100)
if ($score < 50) {
    $category = "Rejected";
} elseif ($score <= 74) {
    $category = "Good for Hire";
} else {
    $category = "Best for Hire";
}

// GET ALL ANSWERS
$data = [];
for ($i = 1; $i <= 30; $i++) {
    $data[$i] = isset($_POST["q$i"]) ? intval($_POST["q$i"]) : 0;
}

// Ensure new question columns exist (q21-q30)
$requiredQuestionColumns = [];
for ($i = 1; $i <= 30; $i++) {
    $requiredQuestionColumns[] = "q$i";
}

$requiredMetadataColumns = [
    'name' => "ADD COLUMN `name` VARCHAR(150) NOT NULL DEFAULT ''",
    'nic' => "ADD COLUMN `nic` VARCHAR(20) NOT NULL DEFAULT ''"
];

$existingColumns = [];
$columnsResult = $conn->query("SHOW COLUMNS FROM employees");
if ($columnsResult) {
    while ($col = $columnsResult->fetch_assoc()) {
        $existingColumns[] = $col['Field'];
    }
}

$missingMetadataColumns = [];
foreach ($requiredMetadataColumns as $columnName => $alterSql) {
    if (!in_array($columnName, $existingColumns, true)) {
        $missingMetadataColumns[$columnName] = $alterSql;
    }
}

$missingColumns = array_diff($requiredQuestionColumns, $existingColumns);
if (!empty($missingMetadataColumns) || !empty($missingColumns)) {
    $alterParts = [];
    foreach ($missingMetadataColumns as $alterSql) {
        $alterParts[] = $alterSql;
    }
    foreach ($missingColumns as $col) {
        $alterParts[] = "ADD COLUMN `$col` INT NOT NULL DEFAULT 0";
    }
    $alterSql = "ALTER TABLE employees " . implode(", ", $alterParts);
    if (!$conn->query($alterSql)) {
        echo "Error updating table structure: " . $conn->error;
        exit;
    }
}

if ($candidateId > 0) {
    $setParts = ['`score` = ?', '`category` = ?'];
    foreach ($requiredQuestionColumns as $columnName) {
        $setParts[] = "`$columnName` = ?";
    }

    $sql = "UPDATE employees SET " . implode(", ", $setParts) . " WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo "Error preparing update: " . $conn->error;
        exit;
    }

    $types = "is" . str_repeat("i", 30) . "i";
    $values = [$score, $category];
    for ($i = 1; $i <= 30; $i++) {
        $values[] = $data[$i];
    }
    $values[] = $candidateId;

    $stmt->bind_param($types, ...$values);
    $ok = $stmt->execute();
    $stmt->close();
} else {
    // INSERT INTO DATABASE (q1-q30)
    $metadataDefaults = ['name' => '', 'nic' => ''];
    $insertColumns = array_merge(['score', 'category'], array_keys($metadataDefaults), $requiredQuestionColumns);
    $placeholders = array_fill(0, count($insertColumns), '?');

    $sql = "INSERT INTO employees (`" . implode("`,`", $insertColumns) . "`) VALUES (" . implode(",", $placeholders) . ")";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo "Error preparing insert: " . $conn->error;
        exit;
    }

    $types = "is" . str_repeat("s", count($metadataDefaults)) . str_repeat("i", 30);
    $values = [$score, $category];
    foreach ($metadataDefaults as $defaultValue) {
        $values[] = $defaultValue;
    }
    for ($i = 1; $i <= 30; $i++) {
        $values[] = $data[$i];
    }

    $stmt->bind_param($types, ...$values);
    $ok = $stmt->execute();
    $stmt->close();
}

if ($ok) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Interview Completed</title>
        <style>
            :root {
                --bg: #0f172a;
                --panel: #ffffff;
                --text: #0f172a;
                --muted: #64748b;
                --primary: #2563eb;
                --primary-dark: #1d4ed8;
                --success: #16a34a;
            }

            * { box-sizing: border-box; }

            body {
                margin: 0;
                min-height: 100vh;
                display: grid;
                place-items: center;
                font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
                background:
                    radial-gradient(circle at 15% 20%, rgba(37, 99, 235, 0.25), transparent 35%),
                    radial-gradient(circle at 80% 85%, rgba(22, 163, 74, 0.2), transparent 30%),
                    var(--bg);
                padding: 24px;
            }

            .card {
                width: 100%;
                max-width: 520px;
                background: var(--panel);
                border-radius: 24px;
                padding: 34px 28px;
                box-shadow: 0 24px 50px rgba(2, 6, 23, 0.38);
                text-align: center;
            }

            .status-icon {
                width: 72px;
                height: 72px;
                border-radius: 50%;
                margin: 0 auto 18px;
                display: grid;
                place-items: center;
                background: rgba(22, 163, 74, 0.12);
                color: var(--success);
                font-size: 36px;
                font-weight: 700;
            }

            h1 {
                margin: 0;
                color: var(--text);
                font-size: 1.9rem;
            }

            .sub {
                margin: 10px 0 28px;
                color: var(--muted);
                font-size: 1rem;
            }

            .score-box {
                border: 1px solid #dbeafe;
                background: #f8fbff;
                border-radius: 16px;
                padding: 20px;
                margin-bottom: 24px;
            }

            .score-label {
                color: var(--muted);
                font-size: 0.95rem;
                margin-bottom: 6px;
            }

            .score-value {
                font-size: 2rem;
                font-weight: 800;
                color: var(--primary-dark);
            }

            .actions {
                display: flex;
                justify-content: center;
                gap: 12px;
                flex-wrap: wrap;
            }

            .btn {
                text-decoration: none;
                border: none;
                border-radius: 12px;
                padding: 12px 18px;
                font-weight: 600;
                cursor: pointer;
                transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
            }

            .btn:hover {
                transform: translateY(-1px);
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--primary), var(--primary-dark));
                color: #fff;
                box-shadow: 0 10px 24px rgba(37, 99, 235, 0.35);
            }

            .btn-secondary {
                background: #e2e8f0;
                color: #0f172a;
            }
        </style>
        <link rel="stylesheet" href="assets/star-theme.css">
    </head>
    <body>
        <div class="card">
            <img class="card-logo" src="assets/star-logo.jpg" alt="STAR logo">
            <div class="status-icon">✓</div>
            <h1>Interview Completed</h1>
            <p class="sub">Your response has been successfully recorded.</p>

            <div class="score-box">
                <div class="score-label">Final Score</div>
                <div class="score-value"><?= $score ?> / 100</div>
            </div>

            <div class="actions">
                <?php if ($isAdminLoggedIn): ?>
                    <a class="btn btn-primary" href="dashboard.php">Go to Dashboard</a>
                <?php else: ?>
                    <a class="btn btn-primary" href="login.php">Admin Login</a>
                <?php endif; ?>
                <a class="btn btn-secondary" href="index.php">New Interview</a>
            </div>
        </div>
    </body>
    </html>
    <?php
} else {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Submission Error</title>
        <style>
            body {
                margin: 0;
                min-height: 100vh;
                display: grid;
                place-items: center;
                font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
                background: #111827;
                color: #fff;
                padding: 24px;
            }
            .box {
                max-width: 620px;
                width: 100%;
                background: #1f2937;
                border: 1px solid #374151;
                border-radius: 16px;
                padding: 20px;
            }
            .error {
                color: #fca5a5;
                word-break: break-word;
            }
            a {
                color: #93c5fd;
            }
        </style>
    </head>
    <body>
        <div class="box">
            <h2>Could not complete submission</h2>
            <p class="error"><?= htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8') ?></p>
            <p><a href="interview.php">Back to Interview</a></p>
        </div>
    </body>
    </html>
    <?php
}
?>
