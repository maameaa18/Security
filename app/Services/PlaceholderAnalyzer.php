<?php

namespace App\Services;

use App\Contracts\Analyzer;

/**
 * A simple stand-in analyzer so the upload and scan workflow can be
 * built and demonstrated before David's real analyzer is ready.
 *
 * It reads the code one line at a time and looks for a few well-known
 * risky patterns. Replace it by changing one line in AppServiceProvider.
 */
class PlaceholderAnalyzer implements Analyzer
{
    private const RULES = [
        [
            'rule_id' => 'PHP-EVAL',
            'pattern' => '/\beval\s*\(/i',
            'title' => 'Use of eval()',
            'severity' => 'high',
            'description' => 'eval() runs a string as PHP code. If any part of that string comes from a user, they can run their own code on the server.',
            'recommendation' => 'Remove eval() and use normal PHP logic instead.',
        ],
        [
            'rule_id' => 'PHP-CMD',
            'pattern' => '/\b(system|exec|shell_exec|passthru|popen|proc_open)\s*\(/i',
            'title' => 'Operating system command execution',
            'severity' => 'high',
            'description' => 'This function runs a command on the server. With user input in the command, an attacker can run their own commands.',
            'recommendation' => 'Avoid shell commands. If one is truly needed, never include user input, or wrap it with escapeshellarg().',
        ],
        [
            'rule_id' => 'PHP-INCLUDE',
            'pattern' => '/\b(include|require)(_once)?\b.*\$_(GET|POST|REQUEST|COOKIE)/i',
            'title' => 'File include controlled by user input',
            'severity' => 'high',
            'description' => 'The file being included is chosen by the visitor, so they may be able to load files they should not.',
            'recommendation' => 'Choose the file from a fixed list of allowed names instead of using the input directly.',
        ],
        [
            'rule_id' => 'PHP-SQLI',
            'pattern' => '/(mysql_query|mysqli_query|->query|->exec)\s*\(.*\$_(GET|POST|REQUEST|COOKIE)/i',
            'title' => 'Possible SQL injection',
            'severity' => 'high',
            'description' => 'User input is placed straight into an SQL query, so a visitor can change what the query does.',
            'recommendation' => 'Use prepared statements with placeholders (for example PDO::prepare and execute).',
        ],
        [
            'rule_id' => 'PHP-XSS',
            'pattern' => '/\b(echo|print)\b.*\$_(GET|POST|REQUEST|COOKIE)/i',
            'title' => 'Possible cross-site scripting (XSS)',
            'severity' => 'medium',
            'description' => 'User input is printed to the page without escaping, so a visitor can inject their own HTML or JavaScript.',
            'recommendation' => 'Wrap the value in htmlspecialchars() before printing it.',
        ],
        [
            'rule_id' => 'PHP-WEAK-HASH',
            'pattern' => '/\b(md5|sha1)\s*\(/i',
            'title' => 'Weak hashing function',
            'severity' => 'low',
            'description' => 'md5() and sha1() are fast and outdated, which makes them unsafe for passwords.',
            'recommendation' => 'Use password_hash() and password_verify() for passwords.',
        ],
    ];

    public function analyze(string $code, string $filename): array
    {
        $findings = [];

        // Split the code into lines so we can report a line number.
        $lines = preg_split('/\R/', $code);

        foreach ($lines as $index => $line) {
            $trimmed = ltrim($line);

            // Skip lines that are only a comment.
            if (str_starts_with($trimmed, '//') || str_starts_with($trimmed, '#') || str_starts_with($trimmed, '*')) {
                continue;
            }

            foreach (self::RULES as $rule) {
                if (preg_match($rule['pattern'], $line)) {
                    $findings[] = [
                        'rule_id' => $rule['rule_id'],
                        'title' => $rule['title'],
                        'severity' => $rule['severity'],
                        'line_number' => $index + 1,
                        'description' => $rule['description'],
                        'recommendation' => $rule['recommendation'],
                    ];
                }
            }
        }

        return $findings;
    }
}
