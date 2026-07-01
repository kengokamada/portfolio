<script setup lang="ts">
import { computed, onMounted, watch } from 'vue'
import { RouterLink } from 'vue-router'
import { ArrowLeft, CalendarDays, CheckCircle2, Circle, Clock3, Tag } from '@lucide/vue'
import { useTaskStore } from '../stores/taskStore'
import type { Task } from '../types/task'

const props = defineProps<{
  id: number
}>()

const taskStore = useTaskStore()

const priorityLabels: Record<Task['priority'], { label: string; class: string }> = {
  1: { label: '高', class: 'bg-red-50 text-red-700 ring-red-200' },
  2: { label: '中', class: 'bg-amber-50 text-amber-700 ring-amber-200' },
  3: { label: '低', class: 'bg-slate-100 text-slate-700 ring-slate-200' },
}

const task = computed(() => taskStore.selectedTask)

onMounted(() => {
  taskStore.fetchTask(props.id)
})

watch(
  () => props.id,
  (id) => taskStore.fetchTask(id),
)

function formatDate(value: string | null | undefined) {
  if (!value) return '-'
  return new Intl.DateTimeFormat('ja-JP', { dateStyle: 'medium' }).format(new Date(value))
}
</script>

<template>
  <main class="min-h-screen bg-slate-50 text-slate-900">
    <div class="mx-auto grid w-full max-w-5xl gap-6 px-4 py-6 sm:px-6 lg:px-8">
      <RouterLink
        class="inline-flex w-fit items-center gap-2 border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100"
        :to="{ name: 'tasks' }"
      >
        <ArrowLeft class="size-4" />
        一覧へ戻る
      </RouterLink>

      <section class="border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <p v-if="taskStore.detailLoading" class="py-12 text-center text-slate-500">読み込み中</p>
        <p v-else-if="taskStore.detailError" class="border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
          {{ taskStore.detailError }}
        </p>

        <div v-else-if="task" class="grid gap-6">
          <header class="flex flex-col gap-4 border-b border-slate-200 pb-5 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
              <p class="mb-2 text-sm font-semibold text-cyan-700">タスク詳細</p>
              <h1 class="break-words text-3xl font-bold text-slate-950">{{ task.title }}</h1>
            </div>
            <button
              class="inline-flex h-11 items-center justify-center gap-2 border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-100"
              type="button"
              @click="taskStore.toggleTask(task.id)"
            >
              <CheckCircle2 v-if="task.completed" class="size-4 text-cyan-700" />
              <Circle v-else class="size-4" />
              {{ task.completed ? '完了済み' : '未完了' }}
            </button>
          </header>

          <dl class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="border border-slate-200 p-4">
              <dt class="mb-2 flex items-center gap-2 text-xs font-semibold text-slate-500"><Tag class="size-4" />カテゴリー</dt>
              <dd class="font-semibold text-slate-950">{{ task.category }}</dd>
            </div>
            <div class="border border-slate-200 p-4">
              <dt class="mb-2 text-xs font-semibold text-slate-500">優先度</dt>
              <dd>
                <span :class="['inline-flex min-w-10 justify-center px-2 py-1 text-xs font-semibold ring-1', priorityLabels[task.priority].class]">
                  {{ priorityLabels[task.priority].label }}
                </span>
              </dd>
            </div>
            <div class="border border-slate-200 p-4">
              <dt class="mb-2 flex items-center gap-2 text-xs font-semibold text-slate-500"><CalendarDays class="size-4" />期限</dt>
              <dd class="font-semibold text-slate-950">{{ formatDate(task.deadline) }}</dd>
            </div>
            <div class="border border-slate-200 p-4">
              <dt class="mb-2 flex items-center gap-2 text-xs font-semibold text-slate-500"><Clock3 class="size-4" />更新日</dt>
              <dd class="font-semibold text-slate-950">{{ formatDate(task.updated_at) }}</dd>
            </div>
          </dl>

          <section>
            <h2 class="mb-3 text-sm font-semibold text-slate-700">内容</h2>
            <p class="min-h-32 whitespace-pre-wrap border border-slate-200 bg-slate-50 p-4 leading-7 text-slate-700">
              {{ task.description || '内容なし' }}
            </p>
          </section>
        </div>
      </section>
    </div>
  </main>
</template>
