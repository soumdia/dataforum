<?php

namespace Tests\Unit;

use App\Services\ConfidentialityScanner;
use PHPUnit\Framework\TestCase;

class ConfidentialityScannerTest extends TestCase
{
    public function test_it_reports_personal_identifiers_and_local_file_paths_without_returning_values(): void
    {
        $scanner = new ConfidentialityScanner;

        $this->assertSame(
            ['adresse e-mail', 'adresse IP', 'chemin local'],
            $scanner->findings('contact analyst@example.test; server 192.0.2.10; ipv6 2001:db8::1; data /home/analyst/private.csv'),
        );
    }

    public function test_it_allows_code_without_detected_sensitive_values(): void
    {
        $scanner = new ConfidentialityScanner;

        $this->assertSame([], $scanner->findings('result = model.predict(data)'));
    }

    public function test_it_flags_password_token_and_api_key_assignments_without_returning_the_values(): void
    {
        $scanner = new ConfidentialityScanner;

        $this->assertSame(
            ['clé ou mot de passe'],
            $scanner->findings('password = "example-password-123"; token = "example-token-123"; api_key = "example-key-123"'),
        );
    }
}
