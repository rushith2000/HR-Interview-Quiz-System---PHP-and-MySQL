<?php
session_start();

if (empty($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

include('db.php');

// COUNT DATA BY SCORE RANGE
$bestForHire = $conn->query("SELECT COUNT(*) as c FROM employees WHERE score BETWEEN 75 AND 100")->fetch_assoc()['c'];
$goodForHire = $conn->query("SELECT COUNT(*) as c FROM employees WHERE score BETWEEN 50 AND 74")->fetch_assoc()['c'];
$rejected = $conn->query("SELECT COUNT(*) as c FROM employees WHERE score < 50")->fetch_assoc()['c'];

// GET ALL DATA
$result = $conn->query("SELECT * FROM employees ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary-color: #0648d5;
            --success-color: #1cc88a;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
            --dark-color: #5a5c69;
            --light-bg: #f8f9fc;
        }

        body {
            background-color: var(--light-bg);
            font-family: 'Nunito', sans-serif;
        }

        .dashboard-header {
            background: linear-gradient(135deg, var(--primary-color), #04338f);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 15px 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .dashboard-header h1 {
            margin: 0;
            font-weight: 700;
        }

        .summary-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }

        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .card-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }

        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .table thead th {
            background-color: var(--primary-color);
            color: white;
            border: none;
            font-weight: 600;
        }

        .table tbody tr:hover {
            background-color: rgba(78, 115, 223, 0.1);
        }

        .btn-export {
            background: linear-gradient(135deg, var(--success-color), #17a673);
            border: none;
            border-radius: 25px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: transform 0.3s ease;
        }

        .btn-export:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #17a673, #13855c);
        }

        .btn-clear {
            background: linear-gradient(135deg, var(--danger-color), #c0392b);
            border: none;
            border-radius: 25px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            color: white;
            transition: transform 0.3s ease;
        }

        .btn-clear:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #c0392b, #a93226);
            color: white;
        }

        .top-action-btn {
            position: absolute;
            top: 20px;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            border-radius: 25px;
            padding: 0.5rem 1rem;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .top-action-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            text-decoration: none;
        }

        .settings-btn {
            right: 132px;
        }

        .logout-btn {
            right: 20px;
        }

        @media (max-width: 768px) {
            .dashboard-header {
                padding: 1.5rem 1rem;
            }

            .summary-card {
                margin-bottom: 1rem;
            }

            .chart-container,
            .table-container {
                padding: 1rem;
            }
        }
    </style>
    <link rel="stylesheet" href="assets/star-theme.css">
</head>

<body>

    <div class="dashboard-header">
        <div class="container position-relative">
            <h1 class="text-center"><img class="brand-logo d-inline-block align-middle me-2" src="assets/star-logo.jpg" alt="STAR logo">Garment HR Dashboard</h1>
            <a href="change_credentials.php" class="top-action-btn settings-btn">
                <i class="fas fa-user-cog me-1"></i>Credentials
            </a>
            <a href="logout.php" class="top-action-btn logout-btn">
                <i class="fas fa-sign-out-alt me-1"></i>Logout
            </a>
        </div>
    </div>

    <div class="container">
        <!-- SUMMARY CARDS -->
        <div class="row text-center mb-4">
            <div class="col-lg-4 col-md-6 mb-3">
                <div class="card summary-card summary-best text-white p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="mb-1">Best for Hire</h4>
                            <h2 class="mb-0"><?= $bestForHire ?></h2>
                        </div>
                        <i class="fas fa-user-check card-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-3">
                <div class="card summary-card summary-good text-white p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="mb-1">Good for Hire</h4>
                            <h2 class="mb-0"><?= $goodForHire ?></h2>
                        </div>
                        <i class="fas fa-user-graduate card-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-3">
                <div class="card summary-card summary-rejected text-white p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="mb-1">Rejected</h4>
                            <h2 class="mb-0"><?= $rejected ?></h2>
                        </div>
                        <i class="fas fa-user-clock card-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- CHART -->
        <div class="chart-container">
            <h3 class="mb-4 text-center"><i class="fas fa-chart-bar me-2"></i>Hiring Distribution</h3>
            <canvas id="chart"></canvas>
        </div>

        <script>
            new Chart(document.getElementById("chart"), {
                type: 'bar',
                data: {
                    labels: ['Best for Hire','Good for Hire','Rejected'],
                    datasets: [{
                        label: 'Candidates',
                        data: [<?= $bestForHire ?>, <?= $goodForHire ?>, <?= $rejected ?>],
                        backgroundColor: [
                            'rgba(6, 72, 213, 0.9)',
                            'rgba(4, 51, 143, 0.86)',
                            'rgba(245, 185, 66, 0.9)'
                        ],
                        borderColor: [
                            'rgba(6, 72, 213, 1)',
                            'rgba(4, 51, 143, 1)',
                            'rgba(245, 185, 66, 1)'
                        ],
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        </script>

        <!-- TABLE -->
        <div class="table-container">
            <h3 class="mb-4"><i class="fas fa-table me-2"></i>Employee Records</h3>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag me-1"></i>ID</th>
                            <th><i class="fas fa-user me-1"></i>Name</th>
                            <th><i class="fas fa-id-card me-1"></i>NIC</th>
                            <th><i class="fas fa-star me-1"></i>Score</th>
                            <th><i class="fas fa-tag me-1"></i>Category</th>
                            <th><i class="fas fa-cogs me-1"></i>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['name'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row['nic'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="badge bg-primary fs-6"><?= $row['score'] ?></span></td>
                            <td>
                                <?php
                                $badgeClass = 'bg-secondary';
                                if ((int)$row['score'] < 50) {
                                    $row['category'] = 'Rejected';
                                    $badgeClass = 'badge-rejected';
                                } elseif ((int)$row['score'] <= 74) {
                                    $row['category'] = 'Good for Hire';
                                    $badgeClass = 'badge-good';
                                } else {
                                    $row['category'] = 'Best for Hire';
                                    $badgeClass = 'badge-best';
                                }
                                ?>
                                <span class="badge <?= $badgeClass ?> fs-6"><?= $row['category'] ?></span>
                            </td>
                            <td>
                                <a
                                    href="delete.php?id=<?= (int)$row['id'] ?>"
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Delete this record?');"
                                >
                                    <i class="fas fa-trash me-1"></i>Delete
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <div class="text-center mt-4 d-flex justify-content-center gap-3 flex-wrap">
                <a href="export.php" class="btn btn-export">
                    <i class="fas fa-download me-2"></i>Export CSV
                </a>
                <form method="POST" action="delete.php" onsubmit="return confirm('Are you sure you want to clear all records? This cannot be undone.');">
                    <input type="hidden" name="clear_all" value="1">
                    <button type="submit" class="btn btn-clear">
                        <i class="fas fa-trash-alt me-2"></i>Clear All Records
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
</html>
