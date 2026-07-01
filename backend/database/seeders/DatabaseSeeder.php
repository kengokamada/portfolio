<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Task::query()->delete();

        $tasks = [
            [
                'title' => '要件を確認する',
                'description' => 'タスク管理画面に必要な項目を整理する。',
                'priority' => 1,
                'category' => '設計',
                'deadline' => '2026-07-05',
                'completed' => false,
            ],
            [
                'title' => 'API設計を書く',
                'description' => '一覧、登録、更新、削除のエンドポイントをREADMEにまとめる。',
                'priority' => 1,
                'category' => '設計',
                'deadline' => '2026-07-06',
                'completed' => true,
            ],
            [
                'title' => 'DBを作成する',
                'description' => 'tasksテーブルのマイグレーションを作成する。',
                'priority' => 1,
                'category' => '開発',
                'deadline' => '2026-07-07',
                'completed' => true,
            ],
            [
                'title' => '一覧画面を作る',
                'description' => 'タスクの状態、優先度、期限、カテゴリーを表示する。',
                'priority' => 2,
                'category' => '開発',
                'deadline' => '2026-07-09',
                'completed' => false,
            ],
            [
                'title' => '検索を実装する',
                'description' => 'タイトルとカテゴリーで絞り込めるようにする。',
                'priority' => 2,
                'category' => '開発',
                'deadline' => '2026-07-10',
                'completed' => false,
            ],
            [
                'title' => '削除確認を入れる',
                'description' => '削除前に確認ダイアログを表示する。',
                'priority' => 2,
                'category' => '開発',
                'deadline' => '2026-07-11',
                'completed' => false,
            ],
            [
                'title' => '入力チェックを確認する',
                'description' => '必須項目と優先度のバリデーションを確認する。',
                'priority' => 2,
                'category' => 'レビュー',
                'deadline' => '2026-07-12',
                'completed' => false,
            ],
            [
                'title' => 'レスポンシブを確認する',
                'description' => 'スマートフォン幅でも表示が崩れないか確認する。',
                'priority' => 3,
                'category' => 'レビュー',
                'deadline' => '2026-07-14',
                'completed' => false,
            ],
            [
                'title' => 'READMEを更新する',
                'description' => '起動方法、API一覧、工夫した点を追記する。',
                'priority' => 3,
                'category' => 'ドキュメント',
                'deadline' => '2026-07-15',
                'completed' => false,
            ],
            [
                'title' => 'Docker起動を確認する',
                'description' => 'backend、frontend、mysqlが起動することを確認する。',
                'priority' => 2,
                'category' => '運用',
                'deadline' => '2026-07-16',
                'completed' => false,
            ],
        ];

        foreach ($tasks as $task) {
            Task::query()->create($task);
        }

        User::query()->updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'テストユーザー',
                'password' => Hash::make('password'),
            ],
        );
    }
}
