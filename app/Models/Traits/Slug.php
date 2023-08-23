<?php

declare(strict_types=1);

namespace App\Models\Traits;

use Str;

trait Slug
{
    protected bool $canMassChangeSlug = false;

    protected string $slugFieldName = 'slug';

    protected int|string $fieldByGenerationSlug = 5;

    public function getSlug(): string
    {
        return $this->{$this->getSlugFieldName()};
    }

    public function canMassChangeSlug(): bool
    {
        return $this->canMassChangeSlug;
    }

    public function getSlugFieldName(): string
    {
        return $this->slugFieldName;
    }

    public function initializeSlug(): void
    {
        $this->canMassChangeSlug() &&
        $this->fillable[] = $this->getSlugFieldName();

        $this->guarded[] = $this->getSlugFieldName();
    }

    public static function bootSlug(): void
    {
        static::creating(static function (self $model): void {
            $model->{$model->getSlugFieldName()} = $model->generateUniqueSlug();
        });
    }

    private function generateUniqueSlug(): string
    {
        if (is_int($this->fieldByGenerationSlug)) {
            return $this->autogenerateUniqueSlug();
        }

        $slug = Str::slug($this->{$this->fieldByGenerationSlug});
        $originalSlug = $slug;

        while ($this->checkSlug($slug)) {
            $slug = $originalSlug.'-'.$this->generateSlug(4);
        }

        return $slug;
    }

    private function autogenerateUniqueSlug(): string
    {
        $slug = $this->generateSlug((int) $this->fieldByGenerationSlug);

        while ($this->checkSlug($slug)) {
            $slug = $this->generateSlug($this->fieldByGenerationSlug);
        }

        return $slug;
    }

    private function generateSlug(int $length): string
    {
        return Str::password(length: $length, numbers: false, symbols: false);
    }

    private function checkSlug(string $slug): bool
    {
        return static::query()->where('slug', $slug)->exists();
    }
}
