<?php
/**
 * ANVNA Care — Lightweight SMTP Mailer (Gmail STARTTLS, zero external dependencies)
 */

function send_smtp_mail(string $to, string $subject, string $body, string $replyTo = ''): array {
    $host = getenv('SMTP_HOST') ?: 'smtp.gmail.com';
    $port = (int)(getenv('SMTP_PORT') ?: 587);
    $user = trim((string)(getenv('SMTP_USER') ?: ''));
    $pass = str_replace(' ', '', trim((string)(getenv('SMTP_PASS') ?: '')));

    if ($user === '' || $pass === '') {
        return ['sent' => false, 'via' => 'none', 'error' => 'SMTP credentials not configured.'];
    }

    $errno = 0;
    $errstr = '';
    $socket = @stream_socket_client("tcp://{$host}:{$port}", $errno, $errstr, 15);
    if (!$socket) {
        error_log("SMTP connect error ({$errno}): {$errstr}");
        return ['sent' => false, 'via' => 'smtp', 'error' => "Connection failed: {$errstr}"];
    }

    stream_set_timeout($socket, 15);

    $readResponse = static function ($sock): string {
        $resp = '';
        while (($line = fgets($sock, 515)) !== false) {
            $resp .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        return $resp;
    };

    $expect = static function ($sock, array $codes) use ($readResponse): bool {
        $resp = $readResponse($sock);
        $code = (int)substr($resp, 0, 3);
        if (!in_array($code, $codes, true)) {
            error_log('SMTP unexpected response: ' . trim($resp));
            return false;
        }
        return true;
    };

    $sendCmd = static function ($sock, string $cmd): void {
        fwrite($sock, $cmd . "\r\n");
    };

    try {
        if (!$expect($socket, [220])) {
            fclose($socket);
            return ['sent' => false, 'via' => 'smtp', 'error' => 'SMTP greeting failed.'];
        }

        $sendCmd($socket, 'EHLO anvnacare.alwaysdata.net');
        if (!$expect($socket, [250])) {
            fclose($socket);
            return ['sent' => false, 'via' => 'smtp', 'error' => 'EHLO failed.'];
        }

        $sendCmd($socket, 'STARTTLS');
        if (!$expect($socket, [220])) {
            fclose($socket);
            return ['sent' => false, 'via' => 'smtp', 'error' => 'STARTTLS failed.'];
        }

        if (!@stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            fclose($socket);
            return ['sent' => false, 'via' => 'smtp', 'error' => 'TLS handshake failed.'];
        }

        $sendCmd($socket, 'EHLO anvnacare.alwaysdata.net');
        if (!$expect($socket, [250])) {
            fclose($socket);
            return ['sent' => false, 'via' => 'smtp', 'error' => 'EHLO after TLS failed.'];
        }

        $sendCmd($socket, 'AUTH LOGIN');
        if (!$expect($socket, [334])) {
            fclose($socket);
            return ['sent' => false, 'via' => 'smtp', 'error' => 'AUTH LOGIN failed.'];
        }

        $sendCmd($socket, base64_encode($user));
        if (!$expect($socket, [334])) {
            fclose($socket);
            return ['sent' => false, 'via' => 'smtp', 'error' => 'SMTP username rejected.'];
        }

        $sendCmd($socket, base64_encode($pass));
        if (!$expect($socket, [235])) {
            fclose($socket);
            return ['sent' => false, 'via' => 'smtp', 'error' => 'SMTP authentication failed.'];
        }

        $sendCmd($socket, "MAIL FROM:<{$user}>");
        if (!$expect($socket, [250])) {
            fclose($socket);
            return ['sent' => false, 'via' => 'smtp', 'error' => 'MAIL FROM rejected.'];
        }

        $sendCmd($socket, "RCPT TO:<{$to}>");
        if (!$expect($socket, [250, 251])) {
            fclose($socket);
            return ['sent' => false, 'via' => 'smtp', 'error' => 'RCPT TO rejected.'];
        }

        $sendCmd($socket, 'DATA');
        if (!$expect($socket, [354])) {
            fclose($socket);
            return ['sent' => false, 'via' => 'smtp', 'error' => 'DATA command rejected.'];
        }

        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $replyHeader = $replyTo !== '' ? "Reply-To: {$replyTo}\r\n" : '';
        $safeBody = str_replace(["\r\n", "\r"], "\n", $body);
        $safeBody = str_replace("\n.", "\n..", $safeBody);
        $safeBody = str_replace("\n", "\r\n", $safeBody);

        $message = "From: ANVNA Care <{$user}>\r\n"
            . "To: <{$to}>\r\n"
            . $replyHeader
            . "Subject: {$encodedSubject}\r\n"
            . "MIME-Version: 1.0\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n"
            . "Content-Transfer-Encoding: 8bit\r\n\r\n"
            . $safeBody . "\r\n.";

        fwrite($socket, $message . "\r\n");
        if (!$expect($socket, [250])) {
            fclose($socket);
            return ['sent' => false, 'via' => 'smtp', 'error' => 'Message body rejected.'];
        }

        $sendCmd($socket, 'QUIT');
        fclose($socket);
        return ['sent' => true, 'via' => 'gmail_smtp', 'error' => ''];
    } catch (Throwable $e) {
        error_log('SMTP exception: ' . $e->getMessage());
        @fclose($socket);
        return ['sent' => false, 'via' => 'smtp', 'error' => $e->getMessage()];
    }
}
