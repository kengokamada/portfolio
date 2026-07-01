<script setup lang="ts">
import { onMounted, ref, watch } from 'vue'
import { ClipboardCheck, ListChecks } from '@lucide/vue'
import TaskFilters from '../components/TaskFilters.vue'
import TaskForm from '../components/TaskForm.vue'
import TaskTable from '../components/TaskTable.vue'
import { useTaskStore } from '../stores/taskStore'
import type { Task, TaskFormPayload } from '../types/task'

const taskStore = useTaskStore()
const editingTask = ref<Task | null>(null)
const saving = ref(false)
let searchTimer: number | undefined

onMounted(() => {
  taskStore.fetchTasks()
})

watch(
  () => ({ ...taskStore.filters }),
  () => {
    window.clearTimeout(searchTimer)
    searchTimer = window.setTimeout(() => taskStore.fetchTasks(), 250)
  },
  { deep: true },
)

async function saveTask(payload: TaskFormPayload, id?: number) {
  saving.value = true
  try {
    await taskStore.saveTask(payload, id)
    if (Object.keys(taskStore.validationErrors).length === 0) {
      editingTask.value = null
    }
  } finally {
    saving.value = false
  }
}

async function deleteTask(task: Task) {
  if (!window.confirm(`「${task.title}」を削除します。よろしいですか？`)) return
  await taskStore.deleteTask(task.id)
  if (editingTask.value?.id === task.id) {
    editingTask.value = null
  }
}
</script>

<template>
  <main class="min-h-screen bg-slate-50 text-slate-900">
    <div class="mx-auto grid w-full max-w-7xl gap-6 px-4 py-6 sm:px-6 lg:px-8">
      <header class="flex flex-col gap-4 border-b border-slate-200 pb-6 lg:flex-row lg:items-end lg:justify-between">
        <div>
          <p class="mb-2 inline-flex items-center gap-2 text-sm font-semibold text-cyan-700">
            <ClipboardCheck class="size-4" />
            Task Manager
          </p>
          <h1 class="text-3xl font-bold text-slate-950 sm:text-4xl">実務向けタスク管理システム</h1>
        </div>
        <div class="grid grid-cols-3 gap-3 text-center sm:min-w-[420px]">
          <div class="border border-slate-200 bg-white p-3">
            <p class="text-xs text-slate-500">全件</p>
            <p class="text-2xl font-bold">{{ taskStore.total }}</p>
          </div>
          <div class="border border-slate-200 bg-white p-3">
            <p class="text-xs text-slate-500">未完了</p>
            <p class="text-2xl font-bold">{{ taskStore.incompleteCount }}</p>
          </div>
          <div class="border border-slate-200 bg-white p-3">
            <p class="text-xs text-slate-500">完了</p>
            <p class="text-2xl font-bold">{{ taskStore.completedCount }}</p>
          </div>
        </div>
      </header>

      <TaskFilters
        v-model:category="taskStore.filters.category"
        v-model:search="taskStore.filters.search"
        v-model:sort-by="taskStore.filters.sort_by"
        v-model:sort-direction="taskStore.filters.sort_direction"
        v-model:status="taskStore.filters.status"
        :categories="taskStore.categories"
        @submit="taskStore.fetchTasks"
      />

      <p v-if="taskStore.error" class="border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ taskStore.error }}
      </p>

      <div class="grid gap-6 xl:grid-cols-[1fr_380px]">
        <div class="grid content-start gap-3">
          <div class="flex items-center gap-2 text-sm font-semibold text-slate-700">
            <ListChecks class="size-4" />
            タスク一覧
          </div>
          <TaskTable
            :loading="taskStore.loading"
            :tasks="taskStore.tasks"
            @delete="deleteTask"
            @edit="editingTask = $event"
            @toggle="taskStore.toggleTask($event.id)"
          />
        </div>

        <TaskForm
          :errors="taskStore.validationErrors"
          :saving="saving"
          :task="editingTask"
          @cancel="editingTask = null"
          @submit="saveTask"
        />
      </div>
    </div>
  </main>
</template>
