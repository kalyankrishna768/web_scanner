<?php
function scan_xss($url, $conn) {
    $payloads = file("payloads/xss_payloads.txt", FILE_IGNORE_NEW_LINES);

    foreach ($payloads as $payload) {
        $testUrl = append_xss($url, $payload);
        $response = @file_get_contents($testUrl);

        if ($response === false) continue;

        if (strpos($response, $payload) !== false) {
            log_xss($conn, $testUrl);
            break;
        }
    }
}

function append_xss($url, $payload) {
    if (strpos($url, '?') !== false) {
        return $url . urlencode($payload);
    } else {
        return $url . "?q=" . urlencode($payload);
    }
}

function log_xss($conn, $url) {
    $stmt = mysqli_prepare($conn,
        "INSERT INTO vulnerabilities (url, type, severity) VALUES (?, 'XSS', 'MEDIUM')");
    mysqli_stmt_bind_param($stmt, "s", $url);
    mysqli_stmt_execute($stmt);
}
?>