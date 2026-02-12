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

const transactionId = computed(() => props.id);

const detailData = ref(null);
const timelineData = ref(null);
const impactData = ref(null);

const loading = reactive({
    detail: false,
    timeline: false,
    impact: false,
});

const errorData = reactive({
    detail: null,
    timeline: null,
    impact: null,
});

const toLocalInput = (date = new Date()) => {
    const offset = date.getTimezoneOffset();
    const local = new Date(date.getTime() - offset * 60000);
    return local.toISOString().slice(0, 16);
};

const formatError = (error) => {
    if (!error) return null;
    if (error.response?.data) return error.response.data;
    return { message: error.message || 'Request failed' };
};

const fetchDetail = async () => {
    loading.detail = true;
    errorData.detail = null;
    try {
        const { data } = await axios.get(`/api/v1/transactions/${transactionId.value}`);
        detailData.value = data;
    } catch (error) {
        errorData.detail = formatError(error);
    } finally {
        loading.detail = false;
    }
};

const fetchTimeline = async () => {
    loading.timeline = true;
    errorData.timeline = null;
    try {
        const { data } = await axios.get(`/api/v1/transactions/${transactionId.value}/timeline`);
        timelineData.value = data;
    } catch (error) {
        errorData.timeline = formatError(error);
    } finally {
        loading.timeline = false;
    }
};

const fetchImpact = async () => {
    loading.impact = true;
    errorData.impact = null;
    try {
        const { data } = await axios.get(`/api/v1/transactions/${transactionId.value}/impact`);
        impactData.value = data;
    } catch (error) {
        errorData.impact = formatError(error);
    } finally {
        loading.impact = false;
    }
};

const refreshAll = async () => {
    await Promise.all([fetchDetail(), fetchTimeline(), fetchImpact()]);
};

const transaction = computed(() => detailData.value?.transaction ?? null);
const items = computed(() => detailData.value?.items ?? []);
const stockMovements = computed(() => detailData.value?.stock_movements ?? []);

const voidForm = reactive({
    cashier_id: '',
    occurred_at: toLocalInput(),
    reason: '',
});
const voidState = reactive({
    loading: false,
    response: null,
    error: null,
});

const submitVoid = async () => {
    voidState.loading = true;
    voidState.response = null;
    voidState.error = null;
    try {
        const { data } = await axios.post(`/api/v1/sales/${transactionId.value}/void`, {
            cashier_id: voidForm.cashier_id,
            occurred_at: voidForm.occurred_at,
            reason: voidForm.reason || null,
        });
        voidState.response = data;
    } catch (error) {
        voidState.error = formatError(error);
    } finally {
        voidState.loading = false;
    }
};

const correctionForm = reactive({
    occurred_at: toLocalInput(),
    user_id: '',
    lines: [
        {
            product_id: '',
            stock_batch_id: '',
            qty: '',
            delta_selling: 0,
            delta_cost: 0,
        },
    ],
});

const correctionState = reactive({
    loading: false,
    response: null,
    error: null,
});

const addCorrectionLine = () => {
    correctionForm.lines.push({
        product_id: '',
        stock_batch_id: '',
        qty: '',
        delta_selling: 0,
        delta_cost: 0,
    });
};

const removeCorrectionLine = (index) => {
    if (correctionForm.lines.length > 1) {
        correctionForm.lines.splice(index, 1);
    }
};

const submitCorrection = async () => {
    correctionState.loading = true;
    correctionState.response = null;
    correctionState.error = null;

    try {
        const payload = {
            occurred_at: correctionForm.occurred_at,
            user_id: correctionForm.user_id,
            lines: correctionForm.lines.map((line) => ({
                product_id: line.product_id,
                stock_batch_id: line.stock_batch_id || null,
                qty: line.qty === '' ? null : Number(line.qty),
                delta_selling: Number(line.delta_selling),
                delta_cost: Number(line.delta_cost),
            })),
        };

        const { data } = await axios.post(`/api/v1/transactions/${transactionId.value}/corrections`, payload);
        correctionState.response = data;
    } catch (error) {
        correctionState.error = formatError(error);
    } finally {
        correctionState.loading = false;
    }
};

onMounted(() => {
    refreshAll();
});

watch(transactionId, () => {
    refreshAll();
});
</script>

<template>
    <AppLayout>
        <Head title="Detail Transaksi" />
        <div class="grid gap-6">
            <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-wide">Detail Transaksi</h1>
                        <p class="mt-2 text-sm text-slate-400">
                            Transaction ID:
                            <span class="font-mono text-xs text-slate-200">{{ transactionId }}</span>
                        </p>
                    </div>
                    <button
                        class="rounded-xl border border-slate-700 px-4 py-2 text-sm text-slate-200 transition hover:border-slate-500"
                        type="button"
                        @click="refreshAll"
                    >
                        Refresh Semua
                    </button>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5">
                <h2 class="text-lg font-semibold">Ringkasan</h2>
                <div v-if="loading.detail" class="mt-4 text-sm text-slate-500">Mengambil detail transaksi...</div>
                <div v-else-if="errorData.detail" class="mt-4 rounded-xl border border-red-500/40 bg-red-500/10 p-4 text-xs text-red-100">
                    <pre>{{ JSON.stringify(errorData.detail, null, 2) }}</pre>
                </div>
                <div v-else-if="transaction" class="mt-4 grid gap-4 lg:grid-cols-3">
                    <div class="rounded-xl border border-slate-800 bg-slate-950/50 p-4 text-sm text-slate-300">
                        <div class="flex justify-between">
                            <span>Type</span>
                            <span class="text-white">{{ transaction.type }}</span>
                        </div>
                        <div class="mt-2 flex justify-between">
                            <span>Outlet</span>
                            <span class="text-white">{{ transaction.outlet_id }}</span>
                        </div>
                        <div class="mt-2 flex justify-between">
                            <span>Cashier</span>
                            <span class="text-white">{{ transaction.cashier_id }}</span>
                        </div>
                        <div class="mt-2 flex justify-between">
                            <span>Occurred</span>
                            <span class="text-white">{{ transaction.occurred_at }}</span>
                        </div>
                    </div>
                    <div class="rounded-xl border border-slate-800 bg-slate-950/50 p-4 text-sm text-slate-300">
                        <div class="flex justify-between">
                            <span>Gross</span>
                            <span class="text-white">{{ transaction.total_gross_snapshot }}</span>
                        </div>
                        <div class="mt-2 flex justify-between">
                            <span>Cost</span>
                            <span class="text-white">{{ transaction.total_cost_snapshot }}</span>
                        </div>
                        <div class="mt-2 flex justify-between">
                            <span>Profit</span>
                            <span class="text-white">{{ transaction.total_profit_snapshot }}</span>
                        </div>
                        <div class="mt-2 flex justify-between">
                            <span>Payment</span>
                            <span class="text-white">{{ transaction.payment_method }}</span>
                        </div>
                    </div>
                    <div class="rounded-xl border border-slate-800 bg-slate-950/50 p-4 text-sm text-slate-300">
                        <div class="flex justify-between">
                            <span>Reference</span>
                            <span class="text-white">{{ transaction.reference_transaction_id || '-' }}</span>
                        </div>
                        <div class="mt-2 flex justify-between">
                            <span>Created</span>
                            <span class="text-white">{{ transaction.created_at }}</span>
                        </div>
                        <div class="mt-2 text-xs text-slate-500">Raw ID: {{ transaction.id }}</div>
                    </div>
                </div>
                <div v-else class="mt-4 text-sm text-slate-500">Data kosong.</div>
            </section>

            <section class="grid gap-4 lg:grid-cols-2">
                <div class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5">
                    <h2 class="text-lg font-semibold">Items</h2>
                    <div v-if="items.length === 0" class="mt-4 rounded-xl border border-dashed border-slate-700 p-4 text-sm text-slate-500">
                        Tidak ada item.
                    </div>
                    <div v-else class="mt-4 grid gap-3">
                        <div
                            v-for="item in items"
                            :key="item.id || item.product_id"
                            class="rounded-xl border border-slate-800 bg-slate-950/50 p-3 text-xs text-slate-300"
                        >
                            <pre>{{ JSON.stringify(item, null, 2) }}</pre>
                        </div>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5">
                    <h2 class="text-lg font-semibold">Stock Movements</h2>
                    <div v-if="stockMovements.length === 0" class="mt-4 rounded-xl border border-dashed border-slate-700 p-4 text-sm text-slate-500">
                        Tidak ada pergerakan stok.
                    </div>
                    <div v-else class="mt-4 grid gap-3">
                        <div
                            v-for="movement in stockMovements"
                            :key="movement.id || movement.product_id"
                            class="rounded-xl border border-slate-800 bg-slate-950/50 p-3 text-xs text-slate-300"
                        >
                            <pre>{{ JSON.stringify(movement, null, 2) }}</pre>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid gap-4 lg:grid-cols-2">
                <div class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5">
                    <h2 class="text-lg font-semibold">Timeline</h2>
                    <div v-if="loading.timeline" class="mt-4 text-sm text-slate-500">Mengambil timeline...</div>
                    <div v-else-if="errorData.timeline" class="mt-4 rounded-xl border border-red-500/40 bg-red-500/10 p-4 text-xs text-red-100">
                        <pre>{{ JSON.stringify(errorData.timeline, null, 2) }}</pre>
                    </div>
                    <div v-else-if="timelineData?.timeline?.length" class="mt-4 grid gap-3">
                        <div
                            v-for="entry in timelineData.timeline"
                            :key="entry.id"
                            class="rounded-xl border border-slate-800 bg-slate-950/50 p-3 text-xs text-slate-300"
                        >
                            <div class="mb-2 text-xs uppercase text-slate-500">
                                {{ entry.type }} · {{ entry.occurred_at }}
                            </div>
                            <pre>{{ JSON.stringify(entry, null, 2) }}</pre>
                        </div>
                    </div>
                    <div v-else class="mt-4 rounded-xl border border-dashed border-slate-700 p-4 text-sm text-slate-500">
                        Timeline kosong.
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5">
                    <h2 class="text-lg font-semibold">Impact</h2>
                    <div v-if="loading.impact" class="mt-4 text-sm text-slate-500">Mengambil impact...</div>
                    <div v-else-if="errorData.impact" class="mt-4 rounded-xl border border-red-500/40 bg-red-500/10 p-4 text-xs text-red-100">
                        <pre>{{ JSON.stringify(errorData.impact, null, 2) }}</pre>
                    </div>
                    <div v-else-if="impactData" class="mt-4 grid gap-3">
                        <div class="rounded-xl border border-slate-800 bg-slate-950/50 p-4 text-sm text-slate-300">
                            <div class="flex justify-between">
                                <span>Net Gross</span>
                                <span class="text-white">{{ impactData.net_gross }}</span>
                            </div>
                            <div class="mt-2 flex justify-between">
                                <span>Net Cost</span>
                                <span class="text-white">{{ impactData.net_cost }}</span>
                            </div>
                            <div class="mt-2 flex justify-between">
                                <span>Net Profit</span>
                                <span class="text-white">{{ impactData.net_profit }}</span>
                            </div>
                        </div>
                        <div class="rounded-xl border border-slate-800 bg-slate-950/50 p-3 text-xs text-slate-300">
                            <pre>{{ JSON.stringify(impactData.items, null, 2) }}</pre>
                        </div>
                    </div>
                    <div v-else class="mt-4 rounded-xl border border-dashed border-slate-700 p-4 text-sm text-slate-500">
                        Impact kosong.
                    </div>
                </div>
            </section>

            <section class="grid gap-4 lg:grid-cols-2">
                <div class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5">
                    <h2 class="text-lg font-semibold">Void Transaction</h2>
                    <div class="mt-4 grid gap-3 text-sm text-slate-300">
                        <label>
                            Cashier ID
                            <input
                                v-model="voidForm.cashier_id"
                                class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                                placeholder="uuid kasir"
                                type="text"
                            />
                        </label>
                        <label>
                            Occurred At
                            <input
                                v-model="voidForm.occurred_at"
                                class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                                type="datetime-local"
                            />
                        </label>
                        <label>
                            Reason (optional)
                            <input
                                v-model="voidForm.reason"
                                class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                                placeholder="Alasan void"
                                type="text"
                            />
                        </label>
                        <button
                            class="rounded-xl bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-amber-300 disabled:cursor-not-allowed disabled:opacity-70"
                            type="button"
                            :disabled="voidState.loading"
                            @click="submitVoid"
                        >
                            {{ voidState.loading ? 'Memproses...' : 'Void Transaksi' }}
                        </button>
                    </div>
                    <div class="mt-4">
                        <div v-if="voidState.response" class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 p-3 text-xs text-emerald-100">
                            <pre>{{ JSON.stringify(voidState.response, null, 2) }}</pre>
                        </div>
                        <div v-else-if="voidState.error" class="rounded-xl border border-red-500/40 bg-red-500/10 p-3 text-xs text-red-100">
                            <pre>{{ JSON.stringify(voidState.error, null, 2) }}</pre>
                        </div>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5">
                    <h2 class="text-lg font-semibold">Koreksi Transaksi</h2>
                    <div class="mt-4 grid gap-3 text-sm text-slate-300">
                        <label>
                            User ID
                            <input
                                v-model="correctionForm.user_id"
                                class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                                placeholder="uuid user"
                                type="text"
                            />
                        </label>
                        <label>
                            Occurred At
                            <input
                                v-model="correctionForm.occurred_at"
                                class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                                type="datetime-local"
                            />
                        </label>
                    </div>

                    <div class="mt-5 flex items-center justify-between">
                        <h3 class="text-sm font-semibold">Lines</h3>
                        <button
                            class="rounded-lg border border-slate-700 px-3 py-1 text-xs text-slate-300 hover:border-slate-500"
                            type="button"
                            @click="addCorrectionLine"
                        >
                            Tambah Line
                        </button>
                    </div>

                    <div class="mt-3 grid gap-3">
                        <div
                            v-for="(line, index) in correctionForm.lines"
                            :key="index"
                            class="rounded-xl border border-slate-800 bg-slate-950/50 p-3 text-xs text-slate-300"
                        >
                            <div class="grid gap-3 sm:grid-cols-2">
                                <label>
                                    Product ID
                                    <input
                                        v-model="line.product_id"
                                        class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                                        type="text"
                                    />
                                </label>
                                <label>
                                    Stock Batch ID (optional)
                                    <input
                                        v-model="line.stock_batch_id"
                                        class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                                        type="text"
                                    />
                                </label>
                                <label>
                                    Qty (optional)
                                    <input
                                        v-model="line.qty"
                                        class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                                        type="number"
                                        step="0.001"
                                    />
                                </label>
                                <label>
                                    Delta Selling
                                    <input
                                        v-model="line.delta_selling"
                                        class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                                        type="number"
                                        step="0.01"
                                    />
                                </label>
                                <label>
                                    Delta Cost
                                    <input
                                        v-model="line.delta_cost"
                                        class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                                        type="number"
                                        step="0.01"
                                    />
                                </label>
                            </div>
                            <div class="mt-3 text-right">
                                <button class="text-red-300 hover:text-red-200" type="button" @click="removeCorrectionLine(index)">
                                    Hapus Line
                                </button>
                            </div>
                        </div>
                    </div>

                    <button
                        class="mt-4 w-full rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-sky-400 disabled:cursor-not-allowed disabled:opacity-70"
                        type="button"
                        :disabled="correctionState.loading"
                        @click="submitCorrection"
                    >
                        {{ correctionState.loading ? 'Memproses...' : 'Submit Koreksi' }}
                    </button>

                    <div class="mt-4">
                        <div
                            v-if="correctionState.response"
                            class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 p-3 text-xs text-emerald-100"
                        >
                            <pre>{{ JSON.stringify(correctionState.response, null, 2) }}</pre>
                        </div>
                        <div
                            v-else-if="correctionState.error"
                            class="rounded-xl border border-red-500/40 bg-red-500/10 p-3 text-xs text-red-100"
                        >
                            <pre>{{ JSON.stringify(correctionState.error, null, 2) }}</pre>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
