<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<template>
  <div class="min-h-screen flex flex-col items-center justify-center text-center">
    <h1 class="text-4xl font-bold mb-4">
      Job Posting & Applicant Tracker
    </h1>

    <p class="text-gray-600 mb-6">
      Manage job postings easily with Laravel & Vue
    </p>

    <div class="space-x-4">
      <Link
        href="/login"
        class="bg-blue-600 text-white px-4 py-2 rounded"
      >
        Login
      </Link>

      <Link
        href="/register"
        class="bg-gray-600 text-white px-4 py-2 rounded"
      >
        Register
      </Link>
    </div>
  </div>
</template>
