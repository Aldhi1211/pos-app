<script setup>
import { Head } from '@inertiajs/vue3';
import { computed, onMounted, reactive, ref, watch } from 'vue';
import axios from 'axios';
import AppLayout from '../../Layouts/AppLayout.vue';

const props = defineProps({
    id: {
        type: [String, Number],
        required: true,
    },
});

const outletId = computed(() => props.id);

const loading = ref(false);
const responseData = ref(null);
const errorData = ref(null);

const filters = reactive({
    from: '',
    to: '',
});

const entries = computed(() => responseData.value?.data ?? []);
const pagination = computed(() => responseData.value?.pagination ?? null);

const formatError = (error) => {
    if (!error) return null;
    if (error.response?.data) return error.response.data;
    return { message: error.message || 'Request failed' };
};

const fetchLedger = async (page = 1) => {
    loading.value = true;
    errorData.value = null;

    try {
        const params = {
            from: filters.from || undefined,
            to: filters.to || undefined,
            page,
        };
        const { data } = await axios.get(`/api/v1/outlets/${outletId.value}/ledger`, { params });
        responseData.value = data;
    } catch (error) {
        errorData.value = formatError(error);
    } finally {
        loading.value = false;
    }
};

const resetFilters = () => {
    filters.from = '';
    filters.to = '';
};

onMounted(() => {
    fetchLedger();
});

watch(outletId, () => {
    fetchLedger();
});
</script>

<template>
    <AppLayout>
        <Head title="Ledger Outlet" />
        <div class="grid gap-6">
            <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-wide">Ledger Outlet</h1>
                        <p class="mt-2 text-sm text-slate-400">
                            Outlet ID:
                            <span class="font-mono text-xs text-slate-200">{{ outletId }}</span>
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <button
                            class="rounded-xl border border-slate-700 px-4 py-2 text-sm text-slate-200 transition hover:border-slate-500"
                            type="button"
                            @click="fetchLedger()"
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
                <div class="mt-4 grid gap-4 text-sm text-slate-300 sm:grid-cols-2">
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
                </div>
                <button
                    class="mt-4 rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-sky-400 disabled:cursor-not-allowed disabled:opacity-70"
                    type="button"
                    :disabled="loading"
                    @click="fetchLedger()"
                >
                    {{ loading ? 'Loading...' : 'Terapkan Filter' }}
                </button>
            </section>

            <section class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5">
                <h2 class="text-lg font-semibold">Mutasi Kas</h2>
                <div v-if="loading" class="mt-4 rounded-xl border border-dashed border-slate-700 p-4 text-sm text-slate-500">
                    Mengambil ledger...
                </div>
                <div v-else-if="errorData" class="mt-4 rounded-xl border border-red-500/40 bg-red-500/10 p-4 text-xs text-red-100">
                    <pre>{{ JSON.stringify(errorData, null, 2) }}</pre>
                </div>
                <div v-else-if="entries.length === 0" class="mt-4 rounded-xl border border-dashed border-slate-700 p-4 text-sm text-slate-500">
                    Ledger kosong.
                </div>
                <div v-else class="mt-4 grid gap-3">
                    <div
                        v-for="entry in entries"
                        :key="entry.id"
                        class="rounded-xl border border-slate-800 bg-slate-950/50 p-3 text-xs text-slate-300"
                    >
                        <div class="mb-2 text-xs uppercase text-slate-500">
                            {{ entry.type }} · {{ entry.occurred_at }}
                        </div>
                        <pre>{{ JSON.stringify(entry, null, 2) }}</pre>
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
                            @click="fetchLedger(pagination.current_page - 1)"
                        >
                            Prev
                        </button>
                        <button
                            class="rounded-lg border border-slate-700 px-3 py-1 text-xs text-slate-200 transition hover:border-slate-500 disabled:opacity-40"
                            type="button"
                            :disabled="pagination.current_page >= pagination.last_page || loading"
                            @click="fetchLedger(pagination.current_page + 1)"
                        >
                            Next
                        </button>
                    </div>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
