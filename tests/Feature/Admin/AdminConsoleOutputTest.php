<?php

namespace Tests\Feature\Admin;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * BAL-37: the admin bundle must not write cookies or the JWT to the browser console.
 * The JWT cookie is readable by script, so anything logged here is a usable token.
 */
class AdminConsoleOutputTest extends TestCase
{
    #[Test]
    public function no_admin_console_call_logs_cookies_or_the_jwt()
    {
        $offenders = [];

        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('js/admin')));
        foreach ($files as $file) {
            if (! in_array($file->getExtension(), ['js', 'vue'], true)) {
                continue;
            }

            $lines = file($file->getPathname(), FILE_IGNORE_NEW_LINES);
            foreach ($lines as $number => $line) {
                if (! preg_match('/console\.\w+\(/', $line)) {
                    continue;
                }

                // The window is the console statement itself: from the call to its closing ");".
                $window = '';
                for ($i = $number; $i < min($number + 12, count($lines)); $i++) {
                    $window .= $lines[$i]."\n";
                    if (preg_match('/\)\s*;\s*$/', $lines[$i])) {
                        break;
                    }
                }
                if (preg_match('/cookie|jwt|accessToken/i', $window)) {
                    $offenders[] = str_replace(base_path().'/', '', $file->getPathname()).':'.($number + 1);
                }
            }
        }

        $this->assertSame([], $offenders, 'Console calls that can write cookies or the JWT: '.implode(', ', $offenders));
    }
}
