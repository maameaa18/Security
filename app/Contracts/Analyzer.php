<?php

namespace App\Contracts;

/**
 * The agreement between the scan workflow (Asantewaa) and the
 * vulnerability analyzer (David).
 *
 * The scan workflow only knows this one method. Any class that
 * implements it can be plugged in from AppServiceProvider.
 */
interface Analyzer
{
    /**
     * Inspect PHP source code (as plain text, it is never executed)
     * and return the problems found.
     *
     * Each problem is an array with these keys:
     *   rule_id        string  e.g. "PHP-EVAL"
     *   title          string  short name of the problem
     *   severity       string  "high", "medium" or "low"
     *   line_number    int|null
     *   description    string  what is wrong
     *   recommendation string|null  how to fix it
     *
     * @return array<int, array<string, mixed>>
     */
    public function analyze(string $code, string $filename): array;
}
