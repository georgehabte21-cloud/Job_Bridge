<template>
  <header class="bg-white border-b border-slate-100 sticky top-0 z-50">
    <div
      class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between"
    >
      <!-- Brand Logo Anchor Area -->
      <div class="flex items-center space-x-8">
        <a
          href="#"
          class="flex items-center space-x-2 font-bold text-xl tracking-tight text-slate-900"
        >
          <svg
            class="w-6 h-6 text-blue-600"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2.5"
              d="M13 10V3L4 14h7v7l9-11h-7z"
            />
          </svg>
          <span>CareerBridge</span>
        </a>

        <!-- Main Navigation Links -->
        <nav class="hidden md:flex items-center space-x-6">
          <a href="#home" class="text-sm font-medium text-slate-900">Home</a>
          <a
            href="#jobs"
            class="text-sm font-medium text-slate-600 hover:text-slate-900"
            >Find Jobs</a
          >
          <a
            href="#companies"
            class="text-sm font-medium text-slate-600 hover:text-slate-900"
            >Companies</a
          >
          <a
            href="#platform"
            class="text-sm font-medium text-slate-600 hover:text-slate-900"
            >Platform</a
          >
        </nav>
      </div>

      <!-- Action Call To Actions Group -->
      <div class="flex items-center space-x-4">
        <!-- <a
          href="#"
          class="text-xs font-semibold text-teal-600 bg-teal-50 border border-teal-200 px-2.5 py-1 rounded-full hover:bg-teal-100 transition-colors"
        >
          For Employers
        </a> -->

        <RouterLink
          to="/login"
          class="text-sm font-medium text-slate-600 hover:text-slate-900"
        >
          Sign In
        </RouterLink>

        <RouterLink
          to="/register"
          class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors"
        >
          Create Account
        </RouterLink>
      </div>
    </div>
  </header>
</template>
