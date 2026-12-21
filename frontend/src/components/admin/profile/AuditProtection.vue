<template>
  <div
    class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4"
  >
    <!-- Section Header -->
    <div class="flex gap-3">
      <div class="p-2 bg-slate-100 rounded-lg text-slate-600 mt-0.5">🛡️</div>
      <div>
        <h3 class="font-bold text-slate-900">Audit & Protection</h3>
        <p class="text-xs text-slate-500 mt-0.5">
          Hardware-enforced trust mechanisms.
        </p>
      </div>
    </div>

    <!-- Security Modules -->
    <div class="space-y-3">
      <!-- 2FA Block -->
      <div
        class="flex flex-col sm:flex-row items-start sm:items-center justify-between p-4 bg-slate-50 rounded-xl border border-slate-100 gap-2"
      >
        <div class="flex gap-3">
          <span class="text-lg mt-0.5">📱</span>
          <div>
            <h4 class="text-sm font-bold text-slate-800">
              Two-Factor Authentication
            </h4>
            <p class="text-xs text-slate-500">
              Authenticator App (TOTP RFC 6238)
            </p>
          </div>
        </div>
        <span
          class="self-end sm:self-center bg-teal-50 text-teal-700 text-xs font-bold px-2 py-0.5 rounded border border-teal-200"
          >Enabled</span
        >
      </div>

      <!-- Cryptographic Session Block -->
      <div
        class="flex flex-col sm:flex-row items-start sm:items-center justify-between p-4 bg-slate-50 rounded-xl border border-slate-100 gap-2"
      >
        <div class="flex gap-3">
          <span class="text-lg mt-0.5">🛡️</span>
          <div>
            <h4 class="text-sm font-bold text-slate-800">
              Cryptographic Session
            </h4>
            <p class="text-xs text-slate-500 font-mono">
              TLS 1.3 / ChaCha20-Poly1305
            </p>
          </div>
        </div>
        <span
          class="self-end sm:self-center bg-blue-900 text-white text-[11px] font-mono tracking-wider px-2 py-0.5 rounded uppercase font-bold"
          >SOC-2 Type II</span
        >
      </div>
    </div>

    <!-- Hardware & Device Spec -->
    <div
      class="p-4 border border-slate-200 rounded-xl bg-white space-y-2 text-xs"
    >
      <div
        class="flex flex-col sm:flex-row sm:items-center justify-between text-slate-500 gap-1"
      >
        <span class="font-semibold uppercase tracking-wider text-[10px]"
          >Authenticated Device</span
        >
        <span class="text-slate-400 font-mono">Valid until 21:00 EAT</span>
      </div>
      <p class="font-bold text-slate-800">
        MacBook Pro • Chrome 124.0.0.0 • Addis Ababa NOC Gateway.
      </p>
      <p class="text-slate-400 text-[11px]">
        Hardware security keys take precedence over mobile authenticators.
      </p>
    </div>
  </div>
</template>
