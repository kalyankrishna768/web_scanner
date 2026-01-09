<?php
include "config.php";
include "crawler/crawler.php";
include "analyzers/sql_injection.php";
include "analyzers/xss.php";

$target = isset($_POST['target_url']) ? trim($_POST['target_url']) : '';
$error = null;
$pages = [];

if ($target === '' || !filter_var($target, FILTER_VALIDATE_URL)) {
    $error = 'Please provide a valid URL to begin the scan.';
} else {
    $pages = crawl($target);

    foreach ($pages as $page) {
        scan_sql_injection($page, $conn);
        scan_xss($page, $conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mini ZAP - Scan Results</title>
    <style>
<?php include __DIR__ . '/assets/css/style.css'; ?>
    </style>
</head>
<body class="app-body">
    <div class="app-shell">
        <header class="app-header">
            <div>
                <p class="app-tagline">Mini ZAP</p>
                <h1 class="app-title">Scan summary</h1>
                <p class="app-subtitle">Review what was checked and open the detailed report.</p>
            </div>
            <div class="app-meta">
                <span class="app-meta-pill">
                    <span class="app-meta-dot"></span>
                    Target:
                    <strong><?php echo htmlspecialchars($target ?: 'Not provided'); ?></strong>
                </span>
            </div>
        </header>

        <main>
            <section class="card card--primary layout-stack">
                <?php if ($error): ?>
                    <h2 class="card__title">Scan could not start</h2>
                    <p class="card__description">We were not able to validate the URL you entered.</p>
                    <div class="alert alert--error"><?php echo htmlspecialchars($error); ?></div>

                    <div class="form__inline" style="margin-top: 10px;">
                        <a href="index.php" class="btn btn--primary">Back to scanner</a>
                    </div>
                <?php else: ?>
                    <h2 class="card__title">Scan completed</h2>
                    <p class="card__description">
                        Mini ZAP finished scanning
                        <strong><?php echo count($pages); ?></strong>
                        page(s) for common SQL injection and XSS issues.
                    </p>

                    <div class="form__inline">
                        <a href="reports/generate_report.php" class="btn btn--primary">View detailed report</a>
                        <a href="index.php" class="btn btn--ghost">Run another scan</a>
                    </div>

                    <p class="card__meta">
                        Reports are stored locally in your Mini ZAP database and can be reviewed or cleared by an
                        administrator.
                    </p>
                <?php endif; ?>
            </section>
        </main>

        <footer class="page-footer">
            <a href="index.php">Back to scanner</a>
            <a href="disclaimer.php">Usage and legal notes</a>
        </footer>
    </div>
</body>
</html>
