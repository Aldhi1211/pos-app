<template>
    <div class="min-h-screen bg-slate-950 text-slate-100">
        <header class="border-b border-slate-800/80">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-sky-500/30 bg-sky-500/10 text-sm font-semibold text-sky-200"
                    >
                        SP
                    </div>
                    <div>
                        <p class="text-sm text-slate-400">SmartPOS</p>
                        <p class="text-lg font-semibold tracking-wide">Kasir UMKM</p>
                    </div>
                </div>
                <nav class="flex flex-wrap gap-3 text-sm text-slate-300">
                    <Link
                        class="rounded-full border border-transparent px-3 py-1 transition hover:border-slate-700 hover:text-white"
                        href="/"
                    >
                        Dashboard
                    </Link>
                    <Link
                        class="rounded-full border border-transparent px-3 py-1 transition hover:border-slate-700 hover:text-white"
                        href="/sales"
                    >
                        Kasir
                    </Link>
                    <Link
                        class="rounded-full border border-transparent px-3 py-1 transition hover:border-slate-700 hover:text-white"
                        href="/transactions"
                    >
                        Transaksi
                    </Link>
                </nav>
            </div>
        </header>
        <main class="mx-auto max-w-6xl px-4 py-6">
            <slot />
        </main>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>
