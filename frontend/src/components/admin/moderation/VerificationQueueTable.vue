<script setup>
import { ref, onBeforeUnmount } from "vue";

const props = defineProps({
  mode: {
    type: String,
    required: true,
  },
  records: {
    type: Array,
    default: () => [],
  },
  loading: Boolean,
  error: String,
  actionLoadingId: [Number, String],
});

const emit = defineEmits(["view", "approve", "reject", "close-job"]);

const openMenuId = ref(null);

function toggleMenu(id) {
  openMenuId.value = openMenuId.value === id ? null : id;
}

function closeMenu() {
  openMenuId.value = null;
}

function viewRecord(record) {
  closeMenu();
  emit("view", record);
}

function approveRecord(record) {
  closeMenu();
  emit("approve", record);
}

function rejectRecord(record) {
  closeMenu();
  emit("reject", record);
}

function closeJobRecord(record) {
  closeMenu();
  emit("close-job", record);
}

function date(value) {
  if (!value) return "—";

  return new Date(value).toLocaleDateString(undefined, {
    year: "numeric",
    month: "short",
    day: "numeric",
  });
}

function statusClass(value) {
  const classes = {
    pending: "bg-amber-50 text-amber-700 ring-amber-200",
    approved: "bg-emerald-50 text-emerald-700 ring-emerald-200",
    rejected: "bg-red-50 text-red-700 ring-red-200",
    draft: "bg-slate-100 text-slate-700 ring-slate-200",
    published: "bg-emerald-50 text-emerald-700 ring-emerald-200",
    closed: "bg-red-50 text-red-700 ring-red-200",
  };

  return classes[value] || "bg-slate-100 text-slate-700 ring-slate-200";
}

function recordName(record) {
  return props.mode === "companies" ? record.name : record.title;
}
</script>

<template>
  <section
    class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
  >
    <div
      class="flex flex-col gap-1 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between"
    >
      <div>
        <h2 class="font-semibold text-slate-900">
          {{ mode === "companies" ? "Company Applications" : "Job Listings" }}
        </h2>
        <p class="mt-1 text-sm text-slate-500">
          {{ records.length }} record(s) currently loaded
        </p>
      </div>
      <span class="text-xs text-slate-400">
        Actions are available from each row
      </span>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="space-y-3 p-5">
      <div
        v-for="n in 4"
        :key="n"
        class="h-14 animate-pulse rounded-lg bg-slate-100"
      />
    </div>

    <!-- Empty -->
    <div v-else-if="!records.length" class="px-5 py-16 text-center">
      <div
        class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-xl text-slate-400"
      >
        ✓
      </div>
      <h3 class="mt-4 font-semibold text-slate-800">No records found</h3>
      <p class="mt-1 text-sm text-slate-500">
        There are no records to display for this selection.
      </p>
    </div>

    <!-- Desktop table -->
    <div v-else class="hidden overflow-x-auto md:block">
      <table class="w-full min-w-[760px] text-left text-sm">
        <thead
          class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"
        >
          <tr>
            <th class="px-5 py-3 font-semibold">
              {{ mode === "companies" ? "Company" : "Job" }}
            </th>
            <th class="px-5 py-3 font-semibold">
              {{ mode === "companies" ? "Applicant" : "Company" }}
            </th>
            <th class="px-5 py-3 font-semibold">Date</th>
            <th class="px-5 py-3 font-semibold">Status</th>
            <th class="px-5 py-3 text-right font-semibold">Action</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-100">
          <tr
            v-for="record in records"
            :key="record.id"
            class="transition hover:bg-slate-50/80"
          >
            <td class="px-5 py-4">
              <p class="font-semibold text-slate-900">
                {{ recordName(record) || "Untitled" }}
              </p>
              <p class="mt-1 text-xs text-slate-500">
                {{
                  mode === "companies"
                    ? record.industry ||
                      record.location ||
                      "Company application"
                    : record.location || record.employment_type || "Job listing"
                }}
              </p>
            </td>

            <td class="px-5 py-4 text-slate-600">
              <template v-if="mode === 'companies'">
                <p>{{ record.user?.name || "—" }}</p>
                <p class="mt-1 text-xs text-slate-400">
                  {{ record.user?.email || "" }}
                </p>
              </template>
              <template v-else>
                {{ record.company?.name || record.company_name || "—" }}
              </template>
            </td>

            <td class="px-5 py-4 text-slate-500">
              {{ date(record.created_at) }}
            </td>

            <td class="px-5 py-4">
              <span
                class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset"
                :class="
                  statusClass(
                    mode === 'companies'
                      ? record.approval_status
                      : record.status,
                  )
                "
              >
                {{ record.approval_status || record.status || "unknown" }}
              </span>
            </td>

            <td class="px-5 py-4 text-right">
              <div class="relative inline-block text-left">
                <button
                  type="button"
                  aria-label="Open row actions"
                  aria-haspopup="menu"
                  :aria-expanded="openMenuId === record.id"
                  @click.stop="toggleMenu(record.id)"
                  class="flex h-9 w-9 items-center justify-center rounded-lg text-xl font-bold text-slate-500 hover:bg-slate-100 hover:text-slate-900"
                >
                  ⋮
                </button>

                <div
                  v-if="openMenuId === record.id"
                  class="absolute right-0 z-30 mt-2 w-48 rounded-xl border border-slate-200 bg-white p-1.5 text-left shadow-xl"
                  role="menu"
                >
                  <button
                    type="button"
                    role="menuitem"
                    @click="viewRecord(record)"
                    class="w-full rounded-lg px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-50"
                  >
                    View details
                  </button>

                  <template v-if="mode === 'companies'">
                    <button
                      v-if="record.approval_status === 'pending'"
                      type="button"
                      role="menuitem"
                      @click="approveRecord(record)"
                      class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-emerald-700 hover:bg-emerald-50"
                    >
                      Approve company
                    </button>

                    <button
                      v-if="record.approval_status === 'pending'"
                      type="button"
                      role="menuitem"
                      @click="rejectRecord(record)"
                      class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-700 hover:bg-red-50"
                    >
                      Reject application
                    </button>
                  </template>

                  <template v-else>
                    <button
                      v-if="record.status === 'published'"
                      type="button"
                      role="menuitem"
                      @click="closeJobRecord(record)"
                      class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-700 hover:bg-red-50"
                    >
                      Close job
                    </button>
                    <p
                      v-else-if="record.status === 'closed'"
                      class="px-3 py-2 text-xs text-slate-400"
                    >
                      This job is already closed.
                    </p>
                  </template>
                </div>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Mobile cards -->
    <div
      v-if="!loading && records.length"
      class="divide-y divide-slate-100 md:hidden"
    >
      <article v-for="record in records" :key="record.id" class="p-4">
        <div class="flex items-start justify-between gap-3">
          <div class="min-w-0">
            <h3 class="break-words font-semibold text-slate-900">
              {{ recordName(record) || "Untitled" }}
            </h3>

            <p class="mt-1 text-sm text-slate-500">
              {{
                mode === "companies"
                  ? record.user?.name ||
                    record.industry ||
                    "Company application"
                  : record.company?.name ||
                    record.company_name ||
                    "Company not provided"
              }}
            </p>

            <p class="mt-1 text-xs text-slate-400">
              {{ date(record.created_at) }}
            </p>
          </div>

          <div class="relative shrink-0">
            <button
              type="button"
              aria-label="Open row actions"
              @click.stop="toggleMenu(record.id)"
              class="flex h-9 w-9 items-center justify-center rounded-lg text-xl font-bold text-slate-500 hover:bg-slate-100"
            >
              ⋮
            </button>

            <div
              v-if="openMenuId === record.id"
              class="absolute right-0 z-30 mt-2 w-48 rounded-xl border border-slate-200 bg-white p-1.5 shadow-xl"
            >
              <button
                type="button"
                @click="viewRecord(record)"
                class="w-full rounded-lg px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-50"
              >
                View details
              </button>

              <template v-if="mode === 'companies'">
                <button
                  v-if="record.approval_status === 'pending'"
                  type="button"
                  @click="approveRecord(record)"
                  class="w-full rounded-lg px-3 py-2 text-left text-sm text-emerald-700 hover:bg-emerald-50"
                >
                  Approve company
                </button>
                <button
                  v-if="record.approval_status === 'pending'"
                  type="button"
                  @click="rejectRecord(record)"
                  class="w-full rounded-lg px-3 py-2 text-left text-sm text-red-700 hover:bg-red-50"
                >
                  Reject application
                </button>
              </template>

              <template v-else>
                <button
                  v-if="record.status === 'published'"
                  type="button"
                  @click="closeJobRecord(record)"
                  class="w-full rounded-lg px-3 py-2 text-left text-sm text-red-700 hover:bg-red-50"
                >
                  Close job
                </button>
              </template>
            </div>
          </div>
        </div>

        <div class="mt-3 flex items-center justify-between gap-3">
          <span class="text-xs text-slate-500">
            {{ mode === "companies" ? "Application status" : "Job status" }}
          </span>
          <span
            class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset"
            :class="
              statusClass(
                mode === 'companies' ? record.approval_status : record.status,
              )
            "
          >
            {{ record.approval_status || record.status || "unknown" }}
          </span>
        </div>
      </article>
    </div>
  </section>
</template>
