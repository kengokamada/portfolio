<script setup lang="ts">
import { computed, reactive, watch } from 'vue'
import { Save, X } from '@lucide/vue'
import type { Task, TaskFormPayload, ValidationErrors } from '../types/task'

const props = defineProps<{
  task: Task | null
  saving: boolean
  errors: ValidationErrors
}>()

const emit = defineEmits<{
  submit: [payload: TaskFormPayload, id?: number]
  cancel: []
}>()

const form = reactive<TaskFormPayload>({
  title: '',
  description: '',
  priority: 2,
  category: '',
  deadline: null,
})

const title = computed(() => (props.task ? 'タスク編集' : 'タスク追加'))

watch(
  () => props.task,
  (task) => {
    form.title = task?.title ?? ''
    form.description = task?.description ?? ''
    form.priority = task?.priority ?? 2
    form.category = task?.category ?? ''
    form.deadline = task?.deadline ?? null
  },
  { immediate: true },
)

function submit() {
  emit(
    'submit',
    {
      ...form,
      deadline: form.deadline || null,
    },
    props.task?.id,
  )
}
</script>

<template>
  <section class="border border-slate-200 bg-white p-5 shadow-sm">
    <div class="mb-5 flex items-center justify-between gap-3">
      <h2 class="text-lg font-semibold text-slate-950">{{ title }}</h2>
      <button
        v-if="task"
        class="inline-flex size-9 items-center justify-center border border-slate-300 text-slate-600 hover:bg-slate-100"
        title="編集をキャンセル"
        type="button"
        @click="emit('cancel')"
      >
        <X class="size-4" />
      </button>
    </div>

    <form class="grid gap-4" @submit.prevent="submit">
      <label class="grid gap-2 text-sm font-medium text-slate-700">
        タイトル
        <input v-model="form.title" class="field" maxlength="120" required />
        <span v-if="errors.title" class="text-xs text-red-600">{{ errors.title[0] }}</span>
      </label>

      <label class="grid gap-2 text-sm font-medium text-slate-700">
        内容
        <textarea v-model="form.description" class="field min-h-28 resize-y py-3" maxlength="5000" />
        <span v-if="errors.description" class="text-xs text-red-600">{{ errors.description[0] }}</span>
      </label>

      <div class="grid gap-4 sm:grid-cols-2">
        <label class="grid gap-2 text-sm font-medium text-slate-700">
          優先度
          <select v-model.number="form.priority" class="field bg-white">
            <option :value="1">高</option>
            <option :value="2">中</option>
            <option :value="3">低</option>
          </select>
          <span v-if="errors.priority" class="text-xs text-red-600">{{ errors.priority[0] }}</span>
        </label>

        <label class="grid gap-2 text-sm font-medium text-slate-700">
          期限
          <input v-model="form.deadline" class="field" type="date" />
          <span v-if="errors.deadline" class="text-xs text-red-600">{{ errors.deadline[0] }}</span>
        </label>
      </div>

      <label class="grid gap-2 text-sm font-medium text-slate-700">
        カテゴリー
        <input v-model="form.category" class="field" maxlength="60" required />
        <span v-if="errors.category" class="text-xs text-red-600">{{ errors.category[0] }}</span>
      </label>

      <button
        class="inline-flex h-11 items-center justify-center gap-2 bg-cyan-700 px-4 text-sm font-semibold text-white hover:bg-cyan-800 disabled:cursor-not-allowed disabled:opacity-60"
        :disabled="saving"
        type="submit"
      >
        <Save class="size-4" />
        {{ saving ? '保存中' : '保存' }}
      </button>
    </form>
  </section>
</template>
