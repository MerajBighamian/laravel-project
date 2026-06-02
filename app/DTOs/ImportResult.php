<?php

namespace App\DTOs;

class ImportResult
{
    public int $total = 0;
    public int $successful = 0;
    public int $failed = 0;
    public int $skipped = 0;
    public array $errors = [];
    public array $details = [];

    /**
     * Check if import was completely successful
     */
    public function isSuccess(): bool
    {
        return $this->failed === 0 && $this->total > 0;
    }

    /**
     * Check if there were any errors
     */
    public function hasErrors(): bool
    {
        return $this->failed > 0;
    }

    /**
     * Check if there were any skipped users
     */
    public function hasSkipped(): bool
    {
        return $this->skipped > 0;
    }

    /**
     * Get summary message
     */
    public function getSummary(): string
    {
        if ($this->isSuccess()) {
            return "✓ ورود کاربران با موفقیت انجام شد. {$this->successful} کاربر با موفقیت اضافه شدند.";
        }

        if ($this->hasErrors() && $this->hasSkipped()) {
            return "⚠ ورود با هشدار انجام شد. {$this->successful} کاربر اضافه شد، {$this->failed} کاربر ناموفق، {$this->skipped} کاربر رد شدند.";
        }

        if ($this->hasErrors()) {
            return "✗ خطا در ورود کاربران. {$this->successful} کاربر اضافه شد، {$this->failed} کاربر ناموفق بودند.";
        }

        if ($this->hasSkipped()) {
            return "⚠ ورود با هشدار انجام شد. {$this->successful} کاربر اضافه شد، {$this->skipped} کاربر به دلیل تکراری بودن رد شدند.";
        }

        return "هیچ کاربری وارد نشد.";
    }

    /**
     * Convert to array for JSON response
     */
    public function toArray(): array
    {
        return [
            'total' => $this->total,
            'successful' => $this->successful,
            'failed' => $this->failed,
            'skipped' => $this->skipped,
            'errors' => $this->errors,
            'details' => $this->details,
            'summary' => $this->getSummary(),
        ];
    }
}
