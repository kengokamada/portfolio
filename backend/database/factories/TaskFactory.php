<?php

namespace Database\Factories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->randomElement([
                '画面を確認する',
                'APIを修正する',
                'テストを追加する',
                'READMEを書く',
                'レビューする',
            ]),
            'description' => fake()->randomElement([
                '作業内容を確認して対応する。',
                '必要な項目を整理する。',
                '動作確認を行う。',
                '修正内容を記録する。',
            ]),
            'priority' => fake()->numberBetween(1, 3),
            'category' => fake()->randomElement(['設計', '開発', 'レビュー', '運用', 'ドキュメント']),
            'deadline' => fake()->optional()->dateTimeBetween('now', '+30 days')?->format('Y-m-d'),
            'completed' => fake()->boolean(25),
        ];
    }
}
