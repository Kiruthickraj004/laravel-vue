<template>
  <div>
    <h2>Tasks</h2>
    <p v-if="error" style="color:red;">{{ error }}</p>

    <form @submit.prevent="addTask">
      <input v-model="title" placeholder="New task" />
      <button>Add</button>
    </form>

    <ul>
      <li v-for="task in tasks" :key="task.id">
        {{ task.title }}
        <button @click="deleteTask(task.id)">❌</button>
      </li>
    </ul>
  </div>
</template>

<script>
export default {
  data() {
    return {
      tasks: [],
      title: '',
      error: null
    }
  },

  mounted() {
    this.fetchTasks()
  },

  methods: {
    fetchTasks() {
      fetch('/api/tasks')
        .then(res => res.json())
        .then(data => this.tasks = data)
    },

    addTask() {
  this.error = null

  fetch('/api/tasks', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ title: this.title })
  })
  .then(async response => {
    if (!response.ok) {
      const errorData = await response.json()
      throw errorData
    }
    return response.json()
  })
  .then(() => {
    this.title = ''
    this.fetchTasks()
  })
  .catch(err => {
    this.error = err.errors?.title?.[0] || 'Something went wrong'
  })
}
,

    deleteTask(id) {
      fetch(`/api/tasks/${id}`, { method: 'DELETE' })
        .then(() => this.fetchTasks())
    }
  }
}
</script>
