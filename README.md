# Task Manager

今まで自分自身が経験した技術使い、Laravel REST API と Vue 3 SPA によるタスク管理システムを作りました。CRUD だけでなく、検索、カテゴリー絞り込み、状態フィルター、ソート、バリデーション、削除確認を実装しています。

## 使用技術

- Backend: Laravel 12, PHP 8.3, REST API
- Frontend: Vue 3, TypeScript, Vite, Vue Router, Pinia, Tailwind CSS, Axios
- Database: MySQL 8.4
- Development: Docker, Docker Compose

## 機能一覧

- タスク一覧、追加、編集、削除
- タスク詳細画面
- 完了・未完了の切り替え
- タイトル・カテゴリー検索
- カテゴリー絞り込み
- 全件・未完了・完了フィルター
- 登録日、更新日、期限、優先度ソート
- Laravel FormRequest による API バリデーション
- Pinia によるフロントエンド状態管理

## システム構成

```text
frontend(Vue SPA) -> /api proxy -> backend(Laravel API) -> mysql
```

## ER 図

```mermaid
erDiagram
  tasks {
    bigint id PK
    string title
    text description
    integer priority
    string category
    date deadline
    boolean completed
    timestamp created_at
    timestamp updated_at
  }
```

## API 一覧

| Method | Endpoint | 内容 |
| --- | --- | --- |
| GET | `/api/tasks` | タスク一覧、検索、フィルター、ソート |
| POST | `/api/tasks` | タスク作成 |
| GET | `/api/tasks/{id}` | タスク詳細 |
| PUT | `/api/tasks/{id}` | タスク更新 |
| PATCH | `/api/tasks/{id}/toggle` | 完了状態切り替え |
| DELETE | `/api/tasks/{id}` | タスク削除 |

### 一覧クエリ

| Query | 値 |
| --- | --- |
| `search` | タイトル・カテゴリーの部分一致 |
| `category` | カテゴリー完全一致 |
| `status` | `all`, `completed`, `incomplete` |
| `sort_by` | `created_at`, `updated_at`, `deadline`, `priority` |
| `sort_direction` | `asc`, `desc` |

## Docker 起動方法

```bash
docker compose up --build
```

- Frontend: http://localhost:5173
- Backend: http://localhost:8000
- API: http://localhost:8000/api/tasks

初期データを入れる場合:

```bash
docker compose exec backend php artisan db:seed
```

## ローカル起動方法

Backend:

```bash
cd backend
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Frontend:

```bash
cd frontend
cp .env.example .env
npm install
npm run dev
```

## テスト

```bash
cd backend
php artisan test

cd ../frontend
npm run build
```

## ディレクトリ構成

```text
backend/
  app/Http/Controllers/Api
  app/Http/Requests
  app/Models
  app/Services
  database/migrations
  routes/api.php
frontend/
  src/components
  src/pages
  src/router
  src/services
  src/stores
  src/types
```

## 工夫した点

- API 入力検証を FormRequest に集約し、Controller の責務を薄くしています。
- 一覧取得の検索・フィルター・ソートを Service に分離し、条件追加に強い構成にしています。
- Vue Router で一覧画面と詳細画面を分け、SPA の画面遷移を明確にしています。
- Pinia でタスク一覧と詳細の状態を共有し、API 通信と画面コンポーネントを分離しています。
- Docker Compose だけで Laravel、Vue、MySQL を起動できるようにしています。

## 今後追加予定機能

- 認証とユーザー別タスク管理
- ページネーション UI
- 期限切れタスクの強調表示
- カテゴリーマスタ管理
- Cloudflare Pages などへのフロントエンドデプロイ
