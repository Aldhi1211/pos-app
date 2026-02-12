<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted, reactive, ref } from 'vue';
import axios from 'axios';
import AppLayout from '../../Layouts/AppLayout.vue';

const loading = ref(false);
const errorData = ref(null);
const responseData = ref(null);

const filters = reactive({
    outlet_id: '',
    type: '',
    from: '',
    to: '',
    per_page: 20,
});

const rows = computed(() => responseData.value?.data ?? []);
const pagination = computed(() =>
    responseData.value
        ? {
              current_page: responseData.value.current_page,
              last_page: responseData.value.last_page,
              per_page: responseData.value.per_page,
              total: responseData.value.total,
          }
        : null,
);

const formatError = (error) => {
    if (!error) return null;
    if (error.response?.data) return error.response.data;
    return { message: error.message || 'Request failed' };
};

const fetchTransactions = async (page = 1) => {
    loading.value = true;
    errorData.value = null;

    try {
        const params = {
            outlet_id: filters.outlet_id || undefined,
            type: filters.type || undefined,
            from: filters.from || undefined,
            to: filters.to || undefined,
            per_page: filters.per_page || undefined,
            page,
        };

        const { data } = await axios.get('/api/v1/transactions', { params });
        responseData.value = data;
    } catch (error) {
        errorData.value = formatError(error);
    } finally {
        loading.value = false;
    }
};

const resetFilters = () => {
    filters.outlet_id = '';
    filters.type = '';
    filters.from = '';
    filters.to = '';
    filters.per_page = 20;
};

onMounted(() => {
    fetchTransactions();
});
</script>

<template>
    <AppLayout>
        <Head title="Transaksi" />
        <div class="grid gap-6">
            <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-wide">Daftar Transaksi</h1>
                        <p class="mt-2 text-sm text-slate-400">
                            Data diambil dari `GET /api/v1/transactions`.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button
                            class="rounded-xl border border-slate-700 px-4 py-2 text-sm text-slate-200 transition hover:border-slate-500"
                            type="button"
                            @click="fetchTransactions()"
                        >
                            Refresh
                        </button>
                        <button
                            class="rounded-xl border border-slate-700 px-4 py-2 text-sm text-slate-200 transition hover:border-slate-500"
                            type="button"
                            @click="resetFilters"
                        >
                            Reset Filter
                        </button>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5">
                <h2 class="text-lg font-semibold">Filter</h2>
                <div class="mt-4 grid gap-4 text-sm text-slate-300 sm:grid-cols-2 lg:grid-cols-3">
                    <label>
                        Outlet ID
                        <input
                            v-model="filters.outlet_id"
                            class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                            placeholder="uuid outlet"
                            type="text"
                        />
                    </label>
                    <label>
                        Type
                        <select
                            v-model="filters.type"
                            class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                        >
                            <option value="">Semua</option>
                            <option value="sale">sale</option>
                            <option value="void">void</option>
                            <option value="correction">correction</option>
                        </select>
                    </label>
                    <label>
                        From
                        <input
                            v-model="filters.from"
                            class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                            type="datetime-local"
                        />
                    </label>
                    <label>
                        To
                        <input
                            v-model="filters.to"
                            class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                            type="datetime-local"
                        />
                    </label>
                    <label>
                        Per Page
                        <input
                            v-model="filters.per_page"
                            class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                            min="1"
                            step="1"
                            type="number"
                        />
                    </label>
                    <div class="flex items-end">
                        <button
                            class="w-full rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-sky-400 disabled:cursor-not-allowed disabled:opacity-70"
                            type="button"
                            :disabled="loading"
                            @click="fetchTransactions()"
                        >
                            {{ loading ? 'Loading...' : 'Terapkan Filter' }}
                        </button>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5">
                <div class="grid grid-cols-12 gap-3 text-xs uppercase tracking-widest text-slate-500">
                    <div class="col-span-3">ID</div>
                    <div class="col-span-2">Outlet</div>
                    <div class="col-span-2">Type</div>
                    <div class="col-span-2">Gross</div>
                    <div class="col-span-2">Occurred</div>
                    <div class="col-span-1 text-right">Aksi</div>
                </div>

                <div v-if="loading" class="mt-4 rounded-xl border border-dashed border-slate-700 p-4 text-sm text-slate-500">
                    Mengambil data transaksi...
                </div>
                <div v-else-if="errorData" class="mt-4 rounded-xl border border-red-500/40 bg-red-500/10 p-4 text-xs text-red-100">
                    <pre>{{ JSON.stringify(errorData, null, 2) }}</pre>
                </div>
                <div v-else-if="rows.length === 0" class="mt-4 rounded-xl border border-dashed border-slate-700 p-4 text-sm text-slate-500">
                    Tidak ada transaksi.
                </div>
                <div v-else class="mt-4 grid gap-3">
                    <div
                        v-for="row in rows"
                        :key="row.id"
                        class="grid grid-cols-12 gap-3 rounded-xl border border-slate-800 bg-slate-950/50 px-3 py-3 text-sm text-slate-200"
                    >
                        <div class="col-span-3 font-mono text-xs text-slate-300">{{ row.id }}</div>
                        <div class="col-span-2">{{ row.outlet_id || '-' }}</div>
                        <div class="col-span-2 capitalize">{{ row.type || '-' }}</div>
                        <div class="col-span-2">Rp {{ Number(row.total_gross_snapshot || 0).toFixed(2) }}</div>
                        <div class="col-span-2 text-xs text-slate-400">{{ row.occurred_at || '-' }}</div>
                        <div class="col-span-1 text-right">
                            <Link
                                class="text-sky-300 hover:text-sky-200"
                                :href="`/transactions/${row.id}`"
                            >
                                Lihat
                            </Link>
                        </div>
                    </div>
                </div>

                <div v-if="pagination" class="mt-6 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-400">
                    <div>
                        Page {{ pagination.current_page }} / {{ pagination.last_page }} · Total {{ pagination.total }}
                    </div>
                    <div class="flex gap-2">
                        <button
                            class="rounded-lg border border-slate-700 px-3 py-1 text-xs text-slate-200 transition hover:border-slate-500 disabled:opacity-40"
                            type="button"
                            :disabled="pagination.current_page <= 1 || loading"
                            @click="fetchTransactions(pagination.current_page - 1)"
                        >
                            Prev
                        </button>
                        <button
                            class="rounded-lg border border-slate-700 px-3 py-1 text-xs text-slate-200 transition hover:border-slate-500 disabled:opacity-40"
                            type="button"
                            :disabled="pagination.current_page >= pagination.last_page || loading"
                            @click="fetchTransactions(pagination.current_page + 1)"
                        >
                            Next
                        </button>
                    </div>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
