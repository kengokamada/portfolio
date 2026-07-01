import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { AxiosError } from 'axios'
import { taskService } from '../services/taskService'
import type { Task, TaskFilters, TaskFormPayload, ValidationErrors } from '../types/task'

export const useTaskStore = defineStore('tasks', () => {
  const tasks = ref<Task[]>([])
  const selectedTask = ref<Task | null>(null)
  const total = ref(0)
  const loading = ref(false)
  const detailLoading = ref(false)
  const error = ref('')
  const detailError = ref('')
  const validationErrors = ref<ValidationErrors>({})
  const filters = ref<TaskFilters>({
    search: '',
    category: '',
    status: 'all',
    sort_by: 'created_at',
    sort_direction: 'desc',
  })

  const categories = computed(() => Array.from(new Set(tasks.value.map((task) => task.category))).sort())
  const completedCount = computed(() => tasks.value.filter((task) => task.completed).length)
  const incompleteCount = computed(() => tasks.value.filter((task) => !task.completed).length)

  async function fetchTasks() {
    loading.value = true
    error.value = ''

    try {
      const response = await taskService.list(filters.value)
      tasks.value = response.data
      total.value = response.total
    } catch {
      error.value = 'タスク一覧を取得できませんでした。API サーバーの状態を確認してください。'
    } finally {
      loading.value = false
    }
  }

  async function fetchTask(id: number) {
    detailLoading.value = true
    detailError.value = ''

    const cachedTask = tasks.value.find((task) => task.id === id)
    if (cachedTask) {
      selectedTask.value = cachedTask
    }

    try {
      selectedTask.value = await taskService.show(id)
    } catch {
      selectedTask.value = null
      detailError.value = 'タスク詳細を取得できませんでした。'
    } finally {
      detailLoading.value = false
    }
  }

  async function saveTask(payload: TaskFormPayload, id?: number) {
    validationErrors.value = {}
    error.value = ''

    try {
      if (id) {
        const updatedTask = await taskService.update(id, payload)
        selectedTask.value = selectedTask.value?.id === id ? updatedTask : selectedTask.value
      } else {
        await taskService.create(payload)
      }

      await fetchTasks()
    } catch (err) {
      if (err instanceof AxiosError && err.response?.status === 422) {
        validationErrors.value = err.response.data.errors ?? {}
        return
      }

      error.value = 'タスクを保存できませんでした。入力内容と API サーバーを確認してください。'
      throw err
    }
  }

  async function deleteTask(id: number) {
    await taskService.remove(id)
    if (selectedTask.value?.id === id) {
      selectedTask.value = null
    }
    await fetchTasks()
  }

  async function toggleTask(id: number) {
    const updatedTask = await taskService.toggle(id)
    tasks.value = tasks.value.map((task) => (task.id === id ? updatedTask : task))
    selectedTask.value = selectedTask.value?.id === id ? updatedTask : selectedTask.value
  }

  function setFilter<Key extends keyof TaskFilters>(key: Key, value: TaskFilters[Key]) {
    filters.value[key] = value
  }

  return {
    tasks,
    selectedTask,
    total,
    loading,
    detailLoading,
    error,
    detailError,
    validationErrors,
    filters,
    categories,
    completedCount,
    incompleteCount,
    fetchTasks,
    fetchTask,
    saveTask,
    deleteTask,
    toggleTask,
    setFilter,
  }
})
