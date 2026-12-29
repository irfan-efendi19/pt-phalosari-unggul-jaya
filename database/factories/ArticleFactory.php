<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    public function definition(): array
    {
        $title = Str::limit('Contoh: '.fake()->sentence(4), 95, '');

        return [
            'category_id' => Category::factory(),
            'author_id' => User::factory()->state([
                'role' => 'editor',
                'is_active' => true,
            ]),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 99999),
            'excerpt' => Str::limit('Ringkasan contoh untuk pengujian artikel PT. Phalosari Unggul Jaya.', 155, ''),
            'body' => '<p>Ini adalah paragraf contoh untuk keperluan pengujian tampilan artikel.</p>',
            'image_path' => null,
            'image_alt' => 'Ilustrasi contoh artikel',
            'thumbnail_path' => null,
            'is_thumbnail_manual' => false,
            'status' => Article::STATUS_DRAFT,
            'published_at' => null,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (): array => [
            'status' => Article::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }

    public function scheduled(mixed $publishedAt = null): static
    {
        return $this->state(fn (): array => [
            'status' => Article::STATUS_SCHEDULED,
            'published_at' => $publishedAt ?? now()->addDays(2),
        ]);
    }

    public function published(mixed $publishedAt = null): static
    {
        return $this->state(fn (): array => [
            'status' => Article::STATUS_PUBLISHED,
            'published_at' => $publishedAt ?? now()->subHour(),
        ]);
    }
}
