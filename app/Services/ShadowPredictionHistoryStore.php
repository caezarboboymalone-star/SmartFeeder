<?php

namespace App\Services;

use JsonException;
use RuntimeException;

class ShadowPredictionHistoryStore
{
    private readonly string $path;

    public function __construct(?string $path = null)
    {
        $this->path = $path
            ?? storage_path('app/private/ai-shadow-predictions.jsonl');
    }

    /**
     * Append one shadow-only prediction unless its missed period is already stored.
     *
     * @param array<string, mixed> $prediction
     */
    public function appendIfMissing(array $prediction): bool
    {
        $decisionKey = $prediction['decision_key'] ?? null;

        if (! is_string($decisionKey) || $decisionKey === '') {
            throw new RuntimeException('A shadow prediction decision key is required.');
        }

        if (
            ($prediction['shadow_mode'] ?? false) !== true
            || ($prediction['feeding_command_created'] ?? true) !== false
        ) {
            throw new RuntimeException('Only command-free shadow predictions may be recorded.');
        }

        $directory = dirname($this->path);

        if (! is_dir($directory) && ! mkdir($directory, 0750, true) && ! is_dir($directory)) {
            throw new RuntimeException('Unable to create private AI shadow history directory.');
        }

        $handle = fopen($this->path, 'c+');

        if ($handle === false) {
            throw new RuntimeException('Unable to open private AI shadow history.');
        }

        try {
            if (! flock($handle, LOCK_EX)) {
                throw new RuntimeException('Unable to lock private AI shadow history.');
            }

            rewind($handle);

            while (($line = fgets($handle)) !== false) {
                try {
                    $existing = json_decode($line, true, flags: JSON_THROW_ON_ERROR);
                } catch (JsonException) {
                    continue;
                }

                if (($existing['decision_key'] ?? null) === $decisionKey) {
                    return false;
                }
            }

            if (fseek($handle, 0, SEEK_END) !== 0) {
                throw new RuntimeException('Unable to append to private AI shadow history.');
            }

            $line = json_encode(
                $prediction,
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            ).PHP_EOL;

            if (fwrite($handle, $line) !== strlen($line) || ! fflush($handle)) {
                throw new RuntimeException('Unable to write private AI shadow history.');
            }

            return true;
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function latest(int $limit = 20): array
    {
        $predictions = $this->all();

        return array_slice(array_reverse($predictions), 0, max(0, $limit));
    }

    public function count(): int
    {
        return count($this->all());
    }

    public function hasDecision(string $decisionKey): bool
    {
        foreach ($this->all() as $prediction) {
            if (($prediction['decision_key'] ?? null) === $decisionKey) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function all(): array
    {
        if (! is_file($this->path)) {
            return [];
        }

        $handle = fopen($this->path, 'rb');

        if ($handle === false) {
            throw new RuntimeException('Unable to read private AI shadow history.');
        }

        $predictions = [];

        try {
            if (! flock($handle, LOCK_SH)) {
                throw new RuntimeException('Unable to lock private AI shadow history for reading.');
            }

            while (($line = fgets($handle)) !== false) {
                try {
                    $prediction = json_decode($line, true, flags: JSON_THROW_ON_ERROR);
                } catch (JsonException) {
                    continue;
                }

                if (is_array($prediction)) {
                    $predictions[] = $prediction;
                }
            }
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }

        return $predictions;
    }
}
