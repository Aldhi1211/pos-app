<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '../Layouts/AppLayout.vue';
</script>

<template>
    <AppLayout>
        <Head title="Dashboard" />
        <div class="grid gap-6">
            <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6 shadow-xl shadow-black/30">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-wide">Ringkasan Hari Ini</h1>
                        <p class="text-sm text-slate-400">
                            Pantau penjualan, transaksi, dan kas outlet dalam satu layar.
                        </p>
                    </div>
                    <div class="rounded-xl border border-slate-800 bg-slate-900 px-4 py-2 text-sm text-slate-300">
                        Status kasir: siap transaksi
                    </div>
                </div>
                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                        <p class="text-xs uppercase tracking-widest text-slate-500">Penjualan</p>
                        <p class="mt-2 text-2xl font-semibold">Rp 0</p>
                        <p class="mt-1 text-xs text-slate-500">Target harian belum disetel</p>
                    </div>
                    <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                        <p class="text-xs uppercase tracking-widest text-slate-500">Transaksi</p>
                        <p class="mt-2 text-2xl font-semibold">0</p>
                        <p class="mt-1 text-xs text-slate-500">Belum ada transaksi tercatat</p>
                    </div>
                    <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                        <p class="text-xs uppercase tracking-widest text-slate-500">Saldo Kas</p>
                        <p class="mt-2 text-2xl font-semibold">Rp 0</p>
                        <p class="mt-1 text-xs text-slate-500">Sinkronisasi outlet belum aktif</p>
                    </div>
                </div>
            </section>

            <section class="grid gap-4 lg:grid-cols-2">
                <div class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5">
                    <h2 class="text-lg font-semibold">Langkah Cepat</h2>
                    <div class="mt-4 grid gap-3 text-sm text-slate-300">
                        <div class="rounded-xl border border-slate-800 bg-slate-950/40 p-4">
                            <p class="font-semibold text-white">Buka transaksi baru</p>
                            <p class="mt-1 text-xs text-slate-500">
                                Masuk ke halaman kasir dan mulai input produk.
                            </p>
                        </div>
                        <div class="rounded-xl border border-slate-800 bg-slate-950/40 p-4">
                            <p class="font-semibold text-white">Cek ledger outlet</p>
                            <p class="mt-1 text-xs text-slate-500">
                                Lihat aliran kas dan koreksi dengan cepat.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5">
                    <h2 class="text-lg font-semibold">Aktivitas Terbaru</h2>
                    <div class="mt-4 space-y-3 text-sm text-slate-400">
                        <div class="rounded-xl border border-dashed border-slate-700 p-4">
                            Belum ada aktivitas. Setelah transaksi pertama muncul di sini.
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
