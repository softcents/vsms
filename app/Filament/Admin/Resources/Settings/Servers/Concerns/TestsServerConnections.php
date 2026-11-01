<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Settings\Servers\Concerns;

use Illuminate\Validation\ValidationException;
use Throwable;

trait TestsServerConnections
{
    protected function testServerConnections(array $data): void
    {
        $errors = [];

        $host = $data['esl_host'] ?? '127.0.0.1';
        $port = (int) ($data['esl_port'] ?? 8021);
        $password = $data['esl_password'] ?? 'ClueCon';

        try {
            $fp = @fsockopen($host, $port, $errno, $errstr, 3);
            if (!$fp) {
                $errors['esl_host'] = "Could not connect to Voice Server Engine at {$host}:{$port} - {$errstr} ({$errno})";
            } else {
                $banner = fgets($fp);
                if (!str_contains((string) $banner, 'auth/request')) {
                    $errors['esl_host'] = 'Invalid response from Voice Server Engine: ' . $banner;
                } else {
                    fputs($fp, "auth {$password}\n\n");
                    $authReply = '';
                    while ($line = fgets($fp)) {
                        $authReply .= $line;
                        if (str_contains($line, '+OK') || str_contains($line, '-ERR')) {
                            break;
                        }
                    }

                    if (!str_contains($authReply, '+OK')) {
                        $errors['esl_password'] = 'Authentication failed. Incorrect Voice Server Engine password.';
                    }
                }
                fclose($fp);
            }
        } catch (Throwable $e) {
            $errors['esl_host'] = 'Voice Server connection error: ' . $e->getMessage();
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }
}
