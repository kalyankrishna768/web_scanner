<?php
include "../config.php";

$result = mysqli_query($conn, "SELECT * FROM vulnerabilities ORDER BY detected_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mini ZAP - Scan Report</title>
    <style>
<?php include __DIR__ . '/../assets/css/style.css'; ?>
    </style>
</head>
<body class="app-body">
    <div class="app-shell">
        <header class="app-header">
            <div>
                <p class="app-tagline">Mini ZAP</p>
                <h1 class="app-title">Vulnerability report</h1>
                <p class="app-subtitle">Review findings from recent scans on your authorized targets.</p>
            </div>
            <div class="app-meta">
                <span class="app-meta-pill">
                    <span class="app-meta-dot"></span>
                    <?php echo mysqli_num_rows($result); ?> finding(s)
                </span>
            </div>
        </header>

        <main class="layout-stack">
            <section class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>URL</th>
                            <th>Type</th>
                            <th>Severity</th>
                            <th>Detected at</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) === 0): ?>
                            <tr>
                                <td colspan="4" class="table__empty">No vulnerabilities have been recorded yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="table__url"><?php echo htmlspecialchars($row['url']); ?></td>
                                    <td><?php echo htmlspecialchars($row['type']); ?></td>
                                    <td>
                                        <?php
                                        $severity = strtolower($row['severity']);
                                        $badgeClass = 'badge--low';
                                        if ($severity === 'high') {
                                            $badgeClass = 'badge--high';
                                        } elseif ($severity === 'medium') {
                                            $badgeClass = 'badge--medium';
                                        }
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?>">
                                            <?php echo htmlspecialchars($row['severity']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['detected_at']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>

            <section class="layout-stack">
                <div class="form__inline">
                    <a href="../index.php" class="btn btn--ghost">Back to scanner</a>
                </div>
                <p class="meta-text">
                    These results are stored locally for this Mini ZAP instance. Export or clear them using your database
                    tools if needed.
                </p>
            </section>
        </main>

        <footer class="page-footer">
            <a href="../index.php">Back to scanner</a>
        </footer>
    </div>
</body>
</html>
