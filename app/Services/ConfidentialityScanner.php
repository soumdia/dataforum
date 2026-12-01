<?php

namespace App\Services;

class ConfidentialityScanner
{
    private const PATTERNS = [
        'clé ou mot de passe' => '/\b(?:api[_-]?key|secret(?:[_-]?key)?|client[_-]?secret|password|passwd|pwd|token|credential|access[_-]?token|refresh[_-]?token|auth[_-]?token|aws[_-]?secret[_-]?access[_-]?key)\b\s*[:=]\s*(?:"[^"\r\n]{8,}"|\'[^\'\r\n]{8,}\'|[A-Za-z0-9._~+\/-]{20,})/i',
        'jeton Bearer' => '/\bBearer\s+[A-Za-z0-9._~+\/-]{16,}={0,2}/i',
        'clé AWS' => '/\bAKIA[0-9A-Z]{16}\b/',
        'jeton de service' => '/\b(?:gh[pousr]_[A-Za-z0-9_]{20,}|github_pat_[A-Za-z0-9_]{20,}|sk_(?:live|test)_[A-Za-z0-9]{16,}|sk-[A-Za-z0-9_-]{20,}|AIza[0-9A-Za-z_-]{35}|glpat-[A-Za-z0-9_-]{20,}|xox[baprs]-[A-Za-z0-9-]{16,})\b/',
        'clé privée' => '/-----BEGIN (?:RSA |EC |OPENSSH )?PRIVATE KEY-----/',
        'adresse e-mail' => '/\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}\b/i',
        'adresse IP' => '/(?<![\d.])(?:25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)(?:\.(?:25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)){3}(?![\d.])/',
        'chemin local' => '~(?<![A-Z0-9:/])(?:[A-Z]:[\\\\/][^\\s\'"<>|?*]+|\\\\\\\\[^\\s\'"<>|?*]+|/(?:[A-Z0-9._-]+/)+[A-Z0-9._-]+)~i',
    ];

    public function findings(string $content): array
    {
        $findings = [];

        foreach (self::PATTERNS as $label => $pattern) {
            if (preg_match($pattern, $content) === 1) {
                $findings[] = $label;
            }
        }

        if (preg_match_all('/(?<![A-F0-9:])(?:[A-F0-9]{0,4}:){2,7}[A-F0-9]{0,4}(?![A-F0-9:])/i', $content, $matches) > 0) {
            foreach ($matches[0] as $match) {
                if (filter_var($match, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false) {
                    $findings[] = 'adresse IP';
                    break;
                }
            }
        }

        return array_values(array_unique($findings));
    }
}
