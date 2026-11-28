<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ServerFactory;
use Exception;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;
use Throwable;

#[Guarded(['id'])]
#[Hidden(['esl_password'])]
final class Server extends Model
{
    /** @use HasFactory<ServerFactory> */
    use HasFactory;

    protected $casts = [
        'esl_password' => 'encrypted',
        'esl_port' => 'integer',
        'enabled' => 'boolean',
        'connected' => 'boolean',
    ];

    public function callers(): HasMany
    {
        return $this->hasMany(Caller::class);
    }

    /**
     * Test SoftSWITCH ESL Connection
     *
     * @return array{success: bool, message: string}
     */
    public function testEslConnection(): array
    {
        $host = $this->esl_host ?: '127.0.0.1';
        $port = $this->esl_port ?: 8021;
        $password = $this->getPlainEslPassword();

        try {
            $fp = @fsockopen($host, $port, $errno, $errstr, 3);
            if (! $fp) {
                return [
                    'success' => false,
                    'message' => "Connection failed to {$host}:{$port} - {$errstr} ({$errno})",
                ];
            }

            // Read banner
            $banner = fgets($fp);
            if (! str_contains((string) $banner, 'auth/request')) {
                fclose($fp);

                return [
                    'success' => false,
                    'message' => 'Invalid SoftSWITCH ESL handshake response: '.$banner,
                ];
            }

            // Send Auth
            fwrite($fp, "auth {$password}\n\n");
            $authReply = '';
            while ($line = fgets($fp)) {
                $authReply .= $line;
                if (str_contains($line, '+OK') || str_contains($line, '-ERR')) {
                    break;
                }
            }

            if (! str_contains($authReply, '+OK')) {
                fclose($fp);

                return [
                    'success' => false,
                    'message' => 'Authentication failed. Check ESL password.',
                ];
            }

            // Run simple status
            fwrite($fp, "api status\n\n");
            $status = '';
            while ($line = fgets($fp)) {
                $status .= $line;
                if (str_contains($line, 'UP 0 years') || str_contains($line, 'FreeSWITCH')) {
                    break;
                }
            }
            fclose($fp);

            $cleanStatus = mb_trim(str_ireplace('freeswitch', 'SoftSWITCH', $status));

            return [
                'success' => true,
                'message' => 'SoftSWITCH ESL connected successfully (+OK accepted).',
                'status' => $cleanStatus,
            ];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => 'ESL Error: '.$e->getMessage(),
            ];
        }
    }

    public function getPlainEslPassword(): string
    {
        if (empty($this->esl_password)) {
            return 'ClueCon';
        }

        try {
            return Crypt::decryptString($this->esl_password);
        } catch (Exception) {
            return (string) $this->esl_password;
        }
    }

    /**
     * Execute an ESL command (e.g. bgapi originate ...) on FreeSWITCH
     */
    public function executeEslCommand(string $command): array
    {
        $host = $this->esl_host ?: '127.0.0.1';
        $port = (int) ($this->esl_port ?: 8021);
        $password = $this->getPlainEslPassword() ?: 'ClueCon';

        try {
            $fp = @fsockopen($host, $port, $errno, $errstr, 3);
            if (! $fp) {
                // Fallback to docker exec if direct socket fails
                $escapedCmd = escapeshellcmd($command);
                $output = mb_trim(\Illuminate\Support\Facades\Process::run("sudo docker exec voice-pro-freeswitch fs_cli -x '{$escapedCmd}'")->output());

                return [
                    'success' => true,
                    'output' => $output,
                    'job_uuid' => preg_match('/Job-UUID:\s*([a-f0-9\-]+)/i', $output, $m) ? $m[1] : null,
                ];
            }

            stream_set_timeout($fp, 5);

            // Read banner
            fgets($fp);
            fgets($fp);

            // Auth
            fwrite($fp, "auth {$password}\n\n");
            $authReply = '';
            while ($line = fgets($fp)) {
                $authReply .= $line;
                if (mb_trim($line) === '') {
                    break;
                }
            }

            if (! str_contains($authReply, '+OK')) {
                fclose($fp);
                throw new Exception('ESL Authentication failed: '.mb_trim($authReply));
            }

            // Send command
            fwrite($fp, "{$command}\n\n");
            $headers = [];
            $contentLength = 0;
            $reply = '';
            while ($line = fgets($fp)) {
                $trimmed = mb_trim($line);
                if ($trimmed === '') {
                    break;
                }
                $reply .= $line;
                if (str_contains($line, ': ')) {
                    [$k, $v] = explode(': ', $trimmed, 2);
                    if (strcasecmp($k, 'Content-Length') === 0) {
                        $contentLength = (int) $v;
                    }
                }
            }

            $body = '';
            if ($contentLength > 0) {
                $bytesRead = 0;
                while ($bytesRead < $contentLength && ! feof($fp)) {
                    $chunk = fread($fp, min(4096, $contentLength - $bytesRead));
                    if ($chunk === false) {
                        break;
                    }
                    $body .= $chunk;
                    $bytesRead += mb_strlen($chunk);
                }
            }
            fclose($fp);

            $fullOutput = $body !== '' ? mb_trim($body) : mb_trim($reply);

            $jobUuid = null;
            if (preg_match('/Job-UUID:\s*([a-f0-9\-]+)/i', $reply.' '.$body, $matches)) {
                $jobUuid = $matches[1];
            }

            return [
                'success' => str_contains($reply, '+OK') || $body !== '',
                'output' => $fullOutput,
                'job_uuid' => $jobUuid,
            ];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'output' => $e->getMessage(),
                'job_uuid' => null,
            ];
        }
    }

    #[Scope]
    protected function enabled(Builder $query): Builder
    {
        return $query->where('enabled', true);
    }
}
