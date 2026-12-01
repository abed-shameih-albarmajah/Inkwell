<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

/**
 * Checks uniqueness using LOWER() on both sides so the comparison is
 * case-insensitive on any database driver (SQLite, MySQL, PostgreSQL).
 *
 * Usage:
 *   new UniqueCaseInsensitive('posts', 'title')
 *   new UniqueCaseInsensitive('posts', 'title', ignoreId: $post->id)
 */
class UniqueCaseInsensitive implements ValidationRule
{
    public function __construct(
        private readonly string $table,
        private readonly string $column,
        private readonly int|string|null $ignoreId = null,
        private readonly string $ignoreColumn = 'id',
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $query = DB::table($this->table)
            ->whereRaw('LOWER(' . $this->column . ') = LOWER(?)', [trim((string) $value)]);

        if ($this->ignoreId !== null) {
            $query->where($this->ignoreColumn, '!=', $this->ignoreId);
        }

        if ($query->exists()) {
            $fail('validation.unique')->translate(['attribute' => $attribute]);
        }
    }
}
