<?php
function scan_sql_injection($url, $conn) {
    $payloads = file("payloads/sql_payloads.txt", FILE_IGNORE_NEW_LINES);

    foreach ($payloads as $payload) {
        $testUrl = append_payload($url, $payload);

        $start = microtime(true);
        $response = @file_get_contents($testUrl);
        $time = microtime(true) - $start;

        if ($response === false) continue;

        if (preg_match("/sql|syntax|mysql|warning/i", $response) || $time > 4) {
            log_vulnerability($conn, $testUrl, "SQL Injection", "HIGH");
            break;
        }
    }
}

function append_payload($url, $payload) {
    if (strpos($url, '?') !== false) {
        return $url . urlencode($payload);
    } else {
        return $url . "?id=" . urlencode($payload);
    }
}

function log_vulnerability($conn, $url, $type, $severity) {
    $stmt = mysqli_prepare($conn,
        "INSERT INTO vulnerabilities (url, type, severity) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $url, $type, $severity);
    mysqli_stmt_execute($stmt);
}
?>