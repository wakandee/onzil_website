<?php
declare(strict_types=1);

namespace Onzil;

final class Environment
{
    /** Local values are never exported into process globals. */
    public static function load(string $path): array
    {
        if (!is_file($path)) {
            return [];
        }
        $lines = file($path, FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            throw new \RuntimeException('Cannot read environment configuration.');
        }
        $values = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            if (!preg_match('/^([A-Z][A-Z0-9_]*)=(.*)$/', $line, $matches)) {
                throw new \RuntimeException('Invalid environment configuration line.');
            }
            $value = trim($matches[2]);
            if ($value !== '' && ($value[0] === '"' || $value[0] === "'")) {
                $quote = $value[0];
                if (strlen($value) < 2 || substr($value, -1) !== $quote) {
                    throw new \RuntimeException('Unclosed environment value.');
                }
                $value = substr($value, 1, -1);
            }
            // No interpolation or escape expansion: passwords remain literal.
            $values[$matches[1]] = $value;
        }
        return $values;
    }
}
