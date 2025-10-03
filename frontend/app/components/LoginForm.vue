<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50">
    <div class="w-full max-w-md">
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <!-- Logo -->
        <div class="flex justify-center mb-4">
          <img src="~/assets/logo.png" alt="Logo" class="w-16 h-16" />
        </div>

        <!-- Header -->
        <div class="text-center mb-8">
          <h1 class="text-3xl font-bold text-gray-900 mb-2">Sign In</h1>
          <p class="text-gray-600">Login to continue using this app</p>
        </div>

        <!-- Form -->
        <form @submit.prevent="handleSubmit">
          <!-- Email Field -->
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2"
              >Email</label
            >
            <input
              type="email"
              v-model="email"
              required
              class="w-full px-4 py-2 rounded-2xl border border-gray-200 focus:outline-none focus:ring-1 focus:ring-gray-500 focus:border-transparent transition-all"
              placeholder=""
            />
          </div>

          <!-- Password Field -->
          <div class="mb-2">
            <div class="flex justify-between items-center mb-2">
              <label class="block text-sm font-medium text-gray-700"
                >Password</label
              >
              <a href="#" class="text-sm text-gray-600 hover:text-gray-900"
                >Forgot your password?</a
              >
            </div>
            <input
              type="password"
              v-model="password"
              required
              class="w-full px-4 py-2 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent transition-all"
              placeholder=""
            />
          </div>

          <!-- Error Message -->
          <div v-if="errorMessage" class="mb-4 text-sm text-red-600">
            {{ errorMessage }}
          </div>

          <!-- Submit Button -->
          <button
            type="submit"
            :disabled="isLoggingIn"
            class="w-full bg-black text-white py-2 rounded-2xl font-medium hover:bg-gray-800 transition-colors mt-6 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
          >
            <LoadingSpinner v-if="isLoggingIn" size="sm" />
            <span>{{ isLoggingIn ? "Logging in..." : "Login" }}</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { useTasksStore } from "~/stores/tasks";
import LoadingSpinner from "./LoadingSpinner.vue";

const { login } = useAuth();
const tasksStore = useTasksStore();

const email = ref("demouser1@goteam.com");
const password = ref("password123");
const errorMessage = ref("");
const isLoggingIn = ref(false);

const handleSubmit = async () => {
  isLoggingIn.value = true;
  errorMessage.value = "";

  const result = await login(email.value, password.value);

  if (!result.success) {
    errorMessage.value = result.error || "Login failed";
  }

  isLoggingIn.value = false;
};
</script>
