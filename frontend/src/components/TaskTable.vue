<script setup lang="ts">
import { RouterLink } from 'vue-router'
import { CheckCircle2, Circle, Eye, Pencil, Trash2 } from '@lucide/vue'
import type { Task } from '../types/task'

defineProps<{
  tasks: Task[]
  loading: boolean
}>()

const emit = defineEmits<{
  edit: [task: Task]
  delete: [task: Task]
  toggle: [task: Task]
}>()

const priorityLabels: Record<Task['priority'], { label: string; class: string }> = {
  1: { label: '高', class: 'bg-red-50 text-red-700 ring-red-200' },
  2: { label: '中', class: 'bg-amber-50 text-amber-700 ring-amber-200' },
  3: { label: '低', class: 'bg-slate-100 text-slate-700 ring-slate-200' },
}

function formatDate(value: string | null) {
  if (!value) return '-'
  return new Intl.DateTimeFormat('ja-JP', { dateStyle: 'medium' }).format(new Date(value))
}
</script>

<template>
  <section class="border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
      <table class="min-w-[900px] w-full border-collapse text-left">
        <thead class="bg-slate-100 text-xs uppercase tracking-normal text-slate-600">
          <tr>
            <th class="w-16 px-4 py-3">状態</th>
            <th class="px-4 py-3">タスク</th>
            <th class="w-24 px-4 py-3">優先度</th>
            <th class="w-32 px-4 py-3">カテゴリー</th>
            <th class="w-36 px-4 py-3">期限</th>
            <th class="w-44 px-4 py-3">更新日</th>
            <th class="w-28 px-4 py-3 text-right">操作</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
          <tr v-if="loading">
            <td class="px-4 py-10 text-center text-slate-500" colspan="7">読み込み中</td>
          </tr>
          <tr v-else-if="tasks.length === 0">
            <td class="px-4 py-10 text-center text-slate-500" colspan="7">条件に一致するタスクはありません。</td>
          </tr>
          <tr v-for="task in tasks" v-else :key="task.id" class="hover:bg-slate-50">
            <td class="px-4 py-4 align-top">
              <button
                class="inline-flex size-9 items-center justify-center text-slate-600 hover:text-cyan-700"
                :title="task.completed ? '未完了に戻す' : '完了にする'"
                type="button"
                @click="emit('toggle', task)"
              >
                <CheckCircle2 v-if="task.completed" class="size-5 text-cyan-700" />
                <Circle v-else class="size-5" />
              </button>
            </td>
            <td class="px-4 py-4 align-top">
              <RouterLink
                :class="[
                  'inline-flex items-center gap-2 font-semibold text-slate-950 hover:text-cyan-700',
                  task.completed ? 'line-through decoration-slate-400' : '',
                ]"
                :to="{ name: 'task-detail', params: { id: task.id } }"
              >
                {{ task.title }}
              </RouterLink>
              <p class="mt-1 line-clamp-2 text-sm text-slate-600">{{ task.description || '内容なし' }}</p>
            </td>
            <td class="px-4 py-4 align-top">
              <span :class="['inline-flex min-w-10 justify-center px-2 py-1 text-xs font-semibold ring-1', priorityLabels[task.priority].class]">
                {{ priorityLabels[task.priority].label }}
              </span>
            </td>
            <td class="px-4 py-4 align-top text-sm text-slate-700">{{ task.category }}</td>
            <td class="px-4 py-4 align-top text-sm text-slate-700">{{ formatDate(task.deadline) }}</td>
            <td class="px-4 py-4 align-top text-sm text-slate-500">{{ formatDate(task.updated_at) }}</td>
            <td class="px-4 py-4 align-top">
              <div class="flex justify-end gap-2">
                <RouterLink
                  class="inline-flex size-9 items-center justify-center border border-slate-300 text-slate-600 hover:bg-slate-100"
                  title="詳細"
                  :to="{ name: 'task-detail', params: { id: task.id } }"
                >
                  <Eye class="size-4" />
                </RouterLink>
                <button
                  class="inline-flex size-9 items-center justify-center border border-slate-300 text-slate-600 hover:bg-slate-100"
                  title="編集"
                  type="button"
                  @click="emit('edit', task)"
                >
                  <Pencil class="size-4" />
                </button>
                <button
                  class="inline-flex size-9 items-center justify-center border border-slate-300 text-slate-600 hover:border-red-200 hover:bg-red-50 hover:text-red-700"
                  title="削除"
                  type="button"
                  @click="emit('delete', task)"
                >
                  <Trash2 class="size-4" />
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>
</template>
