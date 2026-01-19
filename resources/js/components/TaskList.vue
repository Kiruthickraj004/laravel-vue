<template>
  <div style="max-width:600px;margin:auto">
    <h2>TaskFlow</h2>

    <!-- REGISTER -->
    <div v-if="view === 'register'">
      <h3>Register</h3>
      <p v-if="error" style="color:red">{{ error }}</p>

      <input v-model="name" placeholder="Name"><br><br>
      <input v-model="email" placeholder="Email"><br><br>
      <input v-model="password" type="password" placeholder="Password"><br><br>

      <button @click="register">Register</button>
      <p>
        Already have an account?
        <a href="#" @click.prevent="view='login'">Login</a>
      </p>
    </div>

    <!-- LOGIN -->
    <div v-if="view === 'login'">
      <h3>Login</h3>
      <p v-if="error" style="color:red">{{ error }}</p>

      <input v-model="email" placeholder="Email"><br><br>
      <input v-model="password" type="password" placeholder="Password"><br><br>

      <button @click="login">Login</button>
      <p>
        No account?
        <a href="#" @click.prevent="view='register'">Register</a>
      </p>
    </div>

    <!-- DASHBOARD -->
    <div v-if="view === 'dashboard'">
      <button @click="logout">Logout</button>

      <h3>Your Tasks</h3>

      <p v-if="loading">Loading...</p>

      <input v-model="title" placeholder="New task">
      <button @click="addTask">Add</button>

      <ul>
        <li v-for="task in tasks" :key="task.id">
          <input
            v-if="editId === task.id"
            v-model="editTitle"
          />
          <span v-else>{{ task.title }}</span>

          <button v-if="editId !== task.id" @click="startEdit(task)">Edit</button>
          <button v-if="editId === task.id" @click="updateTask(task.id)">Save</button>

          <button @click="deleteTask(task.id)">❌</button>
        </li>
      </ul>
    </div>
  </div>
</template>

<script>
import { apiFetch } from '../services/api'

export default {
  data() {
    return {
      // auth
      name: '',
      email: '',
      password: '',
      token: localStorage.getItem('token'),

      // ui
      view: 'login',
      error: null,
      loading: false,

      // tasks
      tasks: [],
      title: '',
      editId: null,
      editTitle: ''
    }
  },

  mounted() {
    if (this.token) {
      this.view = 'dashboard'
      this.fetchTasks()
    }
  },

  methods: {
    register() {
  this.error = null

  apiFetch('/api/register', {
    method: 'POST',
    body: JSON.stringify({
      name: this.name,
      email: this.email,
      password: this.password
    })
  })
  .then(async res => {
    if (!res.ok) {
      const err = await res.json()
      throw err
    }
    return res.json()
  })
  .then(data => {
    localStorage.setItem('token', data.token)
    this.token = data.token
    this.view = 'dashboard'
    this.fetchTasks()
  })
  .catch(err => {
    this.error =
      err.errors?.name?.[0] ||
      err.errors?.email?.[0] ||
      err.errors?.password?.[0] ||
      err.message ||
      'Registration failed'
  })
}
,

    login() {
      this.error = null
      apiFetch('/api/login', {
        method: 'POST',
        body: JSON.stringify({
          email: this.email,
          password: this.password
        })
      })
      .then(res => res.json())
      .then(data => {
        localStorage.setItem('token', data.token)
        this.token = data.token
        this.view = 'dashboard'
        this.fetchTasks()
      })
      .catch(() => this.error = 'Login failed')
    },

    logout() {
      localStorage.removeItem('token')
      this.token = null
      this.tasks = []
      this.view = 'login'
    },

    fetchTasks() {
      this.loading = true
      apiFetch('/api/tasks')
        .then(res => res.json())
        .then(data => this.tasks = data)
        .finally(() => this.loading = false)
    },

    addTask() {
      apiFetch('/api/tasks', {
        method: 'POST',
        body: JSON.stringify({ title: this.title })
      })
      .then(() => {
        this.title = ''
        this.fetchTasks()
      })
    },

    deleteTask(id) {
      apiFetch(`/api/tasks/${id}`, { method: 'DELETE' })
        .then(() => this.fetchTasks())
    },

    startEdit(task) {
      this.editId = task.id
      this.editTitle = task.title
    },

    updateTask(id) {
      apiFetch(`/api/tasks/${id}`, {
        method: 'PUT',
        body: JSON.stringify({ title: this.editTitle })
      })
      .then(() => {
        this.editId = null
        this.editTitle = ''
        this.fetchTasks()
      })
    }
  }
}
</script>
