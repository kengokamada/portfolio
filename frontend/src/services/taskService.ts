import { http } from './http'
import type { PaginatedTasks, Task, TaskFilters, TaskFormPayload } from '../types/task'

type SingleTaskResponse = {
  data: Task
}

export const taskService = {
  async list(filters: TaskFilters): Promise<PaginatedTasks> {
    const { data } = await http.get<PaginatedTasks>('/tasks', { params: filters })
    return data
  },

  async show(id: number): Promise<Task> {
    const { data } = await http.get<SingleTaskResponse>(`/tasks/${id}`)
    return data.data
  },

  async create(payload: TaskFormPayload): Promise<Task> {
    const { data } = await http.post<SingleTaskResponse>('/tasks', payload)
    return data.data
  },

  async update(id: number, payload: TaskFormPayload): Promise<Task> {
    const { data } = await http.put<SingleTaskResponse>(`/tasks/${id}`, payload)
    return data.data
  },

  async remove(id: number): Promise<void> {
    await http.delete(`/tasks/${id}`)
  },

  async toggle(id: number): Promise<Task> {
    const { data } = await http.patch<SingleTaskResponse>(`/tasks/${id}/toggle`)
    return data.data
  },
}
