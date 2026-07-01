# ポートフォリオ開発指示書

## 目的

求人応募時に提出するためのポートフォリオを作成する。

単なるTodoアプリではなく、実務を意識した「タスク管理システム」を作成し、自身のLaravel・Vue・TypeScript・Dockerを利用した開発スキルを証明することを目的とする。

---

# ゴール

以下を満たすWebアプリケーションを完成させる。

- Laravelを利用したREST API
- Vue3 + TypeScriptによるSPA
- MySQLによるデータ管理
- Dockerで開発環境を構築
- Gitでバージョン管理
- READMEを作成
- GitHubへ公開
- Cloudflare Pages等へデプロイ（可能であれば）

---

# 使用技術

## Frontend

- Vue3
- TypeScript
- Vite
- Vue Router
- Pinia
- Tailwind CSS
- Axios

---

## Backend

- Laravel 12
- REST API

---

## Database

- MySQL

---

## Development

- Docker
- Git
- GitHub

---

# アプリ概要

タスク管理アプリを作成する。

Todoアプリよりも実務に近い内容とし、CRUDだけでなく検索やソートなども実装する。

アプリ名は仮で

Task Manager

とする。

---

# 実装機能

## タスク一覧

- 一覧表示
- 完了状態表示
- 優先度表示
- 期限表示
- カテゴリー表示

---

## タスク追加

入力項目

- タイトル
- 内容
- 優先度
- カテゴリー
- 期限

---

## タスク編集

登録済みタスクを編集できること。

---

## タスク削除

削除前に確認ダイアログを表示する。

---

## タスク完了

完了・未完了の切り替えを行えること。

---

## 検索

以下で検索できること。

- タイトル
- カテゴリー

---

## ソート

以下で並び替えできること。

- 登録日
- 更新日
- 期限
- 優先度

---

## フィルター

以下で絞り込みできること。

- 未完了
- 完了
- 全件

---

# UI

シンプルで見やすい管理画面とする。

レスポンシブ対応を行う。

Tailwind CSSを利用する。

---

# API設計

REST APIとする。

例

GET

/api/tasks

POST

/api/tasks

PUT

/api/tasks/{id}

DELETE

/api/tasks/{id}

---

# DB設計

tasks

|カラム|型|
|------|---|
|id|bigint|
|title|string|
|description|text|
|priority|integer|
|category|string|
|deadline|date|
|completed|boolean|
|created_at|timestamp|
|updated_at|timestamp|

---

# ディレクトリ構成

Frontend

- components
- pages
- composables
- stores
- services

Backend

- Controllers
- Models
- Requests
- Services
- Routes

---

# Git運用

コミットは機能単位で行う。

例

- Initial commit
- Laravel setup
- Docker setup
- Create Task API
- Update Task API
- Delete Task API
- Vue Task List
- Search Feature
- Responsive Layout

---

# README

以下を記載する。

- アプリ概要
- 使用技術
- 機能一覧
- システム構成
- ER図
- API一覧
- 起動方法
- Docker起動方法
- ディレクトリ構成
- 工夫した点
- 今後追加予定機能

---

# コーディング方針

以下を意識すること。

- 可読性
- 保守性
- 実務を意識した設計
- 命名規則を統一
- コンポーネントを細かく分割
- APIとViewを分離
- バリデーションを実装
- エラーハンドリングを実装

---

# 成果物

完成時には以下を提出できる状態にする。

- GitHubリポジトリ
- README
- ソースコード
- Docker環境
- デプロイ済みURL（可能であれば）

---

# 開発方針

コードの動作だけでなく、採用担当者がソースコードを見た際に「実務でも開発できる」と判断できる品質を目指す。

MVCの責務を明確に分離し、可読性・保守性を重視した実装を行う。

LaravelおよびVue3のベストプラクティスに沿って開発を進める。