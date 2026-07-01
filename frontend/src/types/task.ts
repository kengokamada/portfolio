export type TaskStatus = 'all' | 'completed' | 'incomplete'
export type SortBy = 'created_at' | 'updated_at' | 'deadline' | 'priority'
export type SortDirection = 'asc' | 'desc'

export type Task = {
  id: number
  title: string
  description: string | null
  priority: 1 | 2 | 3
  category: string
  deadline: string | null
  completed: boolean
  created_at: string
  updated_at: string
}

export type TaskFormPayload = {
  title: string
  description: string
  priority: 1 | 2 | 3
  category: string
  deadline: string | null
  completed?: boolean
}

export type TaskFilters = {
  search: string
  category: string
  status: TaskStatus
  sort_by: SortBy
  sort_direction: SortDirection
}

export type PaginatedTasks = {
  data: Task[]
  current_page: number
  last_page: number
  per_page: number
  total: number
}

export type ValidationErrors = Record<string, string[]>
