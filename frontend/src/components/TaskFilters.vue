<script setup lang="ts">
import { Search, SlidersHorizontal } from '@lucide/vue'
import type { SortBy, SortDirection, TaskStatus } from '../types/task'

defineProps<{
  search: string
  category: string
  status: TaskStatus
  sortBy: SortBy
  sortDirection: SortDirection
  categories: string[]
}>()

const emit = defineEmits<{
  'update:search': [value: string]
  'update:category': [value: string]
  'update:status': [value: TaskStatus]
  'update:sortBy': [value: SortBy]
  'update:sortDirection': [value: SortDirection]
  submit: []
}>()

const statuses: Array<{ label: string; value: TaskStatus }> = [
  { label: '全件', value: 'all' },
  { label: '未完了', value: 'incomplete' },
  { label: '完了', value: 'completed' },
]

const sortOptions: Array<{ label: string; value: SortBy }> = [
  { label: '登録日', value: 'created_at' },
  { label: '更新日', value: 'updated_at' },
  { label: '期限', value: 'deadline' },
  { label: '優先度', value: 'priority' },
]
</script>

<template>
  <section class="border border-slate-200 bg-white p-4 shadow-sm">
    <form class="grid gap-4 lg:grid-cols-[minmax(220px,1fr)_180px_220px_220px]" @submit.prevent="emit('submit')">
      <label class="grid gap-2 text-sm font-medium text-slate-700">
        <span class="flex items-center gap-2"><Search class="size-4" />検索</span>
        <input
          :value="search"
          class="h-11 border border-slate-300 px-3 text-slate-900 outline-none focus:border-cyan-600"
          placeholder="タイトル・カテゴリー"
          type="search"
          @input="emit('update:search', ($event.target as HTMLInputElement).value)"
        />
      </label>

      <label class="grid gap-2 text-sm font-medium text-slate-700">
        <span>カテゴリー</span>
        <input
          :value="category"
          class="h-11 border border-slate-300 px-3 text-slate-900 outline-none focus:border-cyan-600"
          list="task-categories"
          placeholder="すべて"
          @input="emit('update:category', ($event.target as HTMLInputElement).value)"
        />
        <datalist id="task-categories">
          <option v-for="item in categories" :key="item" :value="item" />
        </datalist>
      </label>

      <div class="grid gap-2 text-sm font-medium text-slate-700">
        <span>状態</span>
        <div class="grid h-11 grid-cols-3 border border-slate-300">
          <button
            v-for="item in statuses"
            :key="item.value"
            :class="[
              'text-sm transition',
              status === item.value ? 'bg-slate-900 text-white' : 'bg-white text-slate-700 hover:bg-slate-100',
            ]"
            type="button"
            @click="emit('update:status', item.value)"
          >
            {{ item.label }}
          </button>
        </div>
      </div>

      <div class="grid gap-2 text-sm font-medium text-slate-700">
        <span class="flex items-center gap-2"><SlidersHorizontal class="size-4" />並び替え</span>
        <div class="grid grid-cols-[1fr_92px]">
          <select
            :value="sortBy"
            class="h-11 border border-r-0 border-slate-300 bg-white px-3 text-slate-900 outline-none focus:border-cyan-600"
            @change="emit('update:sortBy', ($event.target as HTMLSelectElement).value as SortBy)"
          >
            <option v-for="item in sortOptions" :key="item.value" :value="item.value">{{ item.label }}</option>
          </select>
          <select
            :value="sortDirection"
            class="h-11 border border-slate-300 bg-white px-3 text-slate-900 outline-none focus:border-cyan-600"
            @change="emit('update:sortDirection', ($event.target as HTMLSelectElement).value as SortDirection)"
          >
            <option value="desc">降順</option>
            <option value="asc">昇順</option>
          </select>
        </div>
      </div>
    </form>
  </section>
</template>
