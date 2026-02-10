<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const jobs = ref([])
const form = ref({
  title: '',
  company: '',
  description: ''
})

const loadJobs = async () => {
  const res = await axios.get('/jobs')
  jobs.value = res.data
}

const submit = async () => {
  await axios.post('/jobs', form.value)
  form.value = { title:'', company:'', description:'' }
  loadJobs()
}

onMounted(loadJobs)
</script>

<template>
  <div class="p-6">
    <h2 class="text-2xl font-bold">
      Welcome, {{ $page.props.auth.user.name }}
    </h2>
    <p class="text-gray-600">
      {{ $page.props.auth.user.email }}
    </p>

    <form @submit.prevent="submit" class="mt-6 space-y-2">
      <input v-model="form.title" placeholder="Job Title" class="border p-2 w-full" />
      <input v-model="form.company" placeholder="Company" class="border p-2 w-full" />
      <textarea v-model="form.description" placeholder="Description" class="border p-2 w-full"></textarea>
      <button class="bg-blue-600 text-white px-4 py-2 rounded">
        Add Job
      </button>
    </form>

    <ul class="mt-6">
      <li v-for="job in jobs" :key="job.id" class="border p-2 mb-2">
        <strong>{{ job.title }}</strong> — {{ job.company }}
      </li>
    </ul>
  </div>
</template>
