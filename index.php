<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mini ZAP - Web Security Scanner</title>
    <style>
<?php include __DIR__ . '/assets/css/style.css'; ?>
    </style>
</head>

<body class="app-body">
    <div class="app-shell">
        <header class="app-header">
            <div>
                <p class="app-tagline">Mini ZAP</p>
                <h1 class="app-title">Web Security Scanner</h1>
                <p class="app-subtitle">Run focused checks for SQL injection and XSS on URLs you are allowed to test.
                </p>
            </div>
            <div class="app-meta">
                <span class="app-meta-pill">
                    <span class="app-meta-dot"></span>
                    Local tool - data stays on this machine
                </span>
                <span>Use only on targets you own or have written permission to test.</span>
            </div>
        </header>

        <main class="app-main">
            <section class="card card--primary">
                <h2 class="card__title">Start a new scan</h2>
                <p class="card__description">Enter a URL and Mini ZAP will crawl it and check for common SQL injection
                    and
                    XSS issues.</p>

                <form action="scan.php" method="POST" class="form">
                    <div class="form__field-group">
                        <label for="target_url" class="form__label">Target URL</label>
                        <input id="target_url" class="form__input" type="url" name="target_url"
                            placeholder="https://example.com/page.php?id=1" required />
                        <p class="form__hint">Pick a page with parameters (like an id or query string) so injection
                            checks are meaningful.</p>
                    </div>

                    <div class="form__footer">
                        <button type="submit" class="btn btn--primary">Run security scan</button>
                        <span class="meta-text">This is a helper tool and does not replace a full security
                            review.</span>
                    </div>
                </form>
            </section>

            <section class="card card--secondary layout-stack">
                <div>
                    <h3 class="card__title">Before you scan</h3>
                    <p class="card__description">
                        This project is for learning and authorized security testing only. Never scan systems without
                        permission.
                    </p>
                </div>

                <div class="form__inline">
                    <a class="btn btn--ghost btn--xs" href="disclaimer.php">Read full disclaimer</a>
                    <span class="meta-text">By starting a scan you confirm you are authorized to test the target.</span>
                </div>


            </section>
        </main>

        <footer class="page-footer">
            <span>&copy; <?php echo date('Y'); ?> Mini ZAP Scanner</span>
            <a href="disclaimer.php">Responsible use guidelines</a>
        </footer>
    </div>
</body>

</html>