<script setup>
import { Head } from '@inertiajs/vue3';
import { computed, reactive, ref } from 'vue';
import axios from 'axios';
import AppLayout from '../../Layouts/AppLayout.vue';

const toLocalInput = (date = new Date()) => {
    const offset = date.getTimezoneOffset();
    const local = new Date(date.getTime() - offset * 60000);
    return local.toISOString().slice(0, 16);
};

const form = reactive({
    outlet_id: '',
    cashier_id: '',
    payment_method: 'cash',
    occurred_at: toLocalInput(),
    lines: [
        {
            product_id: '',
            qty: 1,
            selling_price: 0,
        },
    ],
});

const submitting = ref(false);
const responseData = ref(null);
const errorData = ref(null);

const subtotal = computed(() =>
    form.lines.reduce((sum, line) => sum + Number(line.qty || 0) * Number(line.selling_price || 0), 0),
);

const addLine = () => {
    form.lines.push({
        product_id: '',
        qty: 1,
        selling_price: 0,
    });
};

const removeLine = (index) => {
    if (form.lines.length > 1) {
        form.lines.splice(index, 1);
    }
};

const resetResponse = () => {
    responseData.value = null;
    errorData.value = null;
};

const formatError = (error) => {
    if (!error) return null;
    if (error.response?.data) return error.response.data;
    return { message: error.message || 'Request failed' };
};

const submitSale = async () => {
    submitting.value = true;
    resetResponse();

    try {
        const payload = {
            outlet_id: form.outlet_id,
            cashier_id: form.cashier_id,
            payment_method: form.payment_method,
            occurred_at: form.occurred_at,
            lines: form.lines.map((line) => ({
                product_id: line.product_id,
                qty: Number(line.qty),
                selling_price: Number(line.selling_price),
            })),
        };

        const { data } = await axios.post('/api/v1/sales', payload);
        responseData.value = data;
    } catch (error) {
        errorData.value = formatError(error);
    } finally {
        submitting.value = false;
    }
};
</script>

<template>
    <AppLayout>
        <Head title="Kasir" />
        <div class="grid gap-6">
            <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
                <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-wide">Kasir</h1>
                        <p class="mt-2 text-sm text-slate-400">
                            Form ini langsung menembak endpoint `POST /api/v1/sales`.
                        </p>
                    </div>
                    <button
                        class="rounded-xl border border-slate-700 px-4 py-2 text-sm text-slate-200 transition hover:border-slate-500"
                        type="button"
                        @click="resetResponse"
                    >
                        Bersihkan Status
                    </button>
                </div>
            </section>

            <section class="grid gap-4 lg:grid-cols-3">
                <div class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5 lg:col-span-2">
                    <h2 class="text-lg font-semibold">Detail Transaksi</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <label class="text-sm text-slate-300">
                            Outlet ID
                            <input
                                v-model="form.outlet_id"
                                class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950/70 px-3 py-2 text-sm text-slate-100"
                                placeholder="uuid outlet"
                                type="text"
                            />
                        </label>
                        <label class="text-sm text-slate-300">
                            Cashier ID
                            <input
                                v-model="form.cashier_id"
                                class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950/70 px-3 py-2 text-sm text-slate-100"
                                placeholder="uuid kasir"
                                type="text"
                            />
                        </label>
                        <label class="text-sm text-slate-300">
                            Payment Method
                            <input
                                v-model="form.payment_method"
                                class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950/70 px-3 py-2 text-sm text-slate-100"
                                placeholder="cash, transfer, qris"
                                type="text"
                            />
                        </label>
                        <label class="text-sm text-slate-300">
                            Occurred At
                            <input
                                v-model="form.occurred_at"
                                class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950/70 px-3 py-2 text-sm text-slate-100"
                                type="datetime-local"
                            />
                        </label>
                    </div>

                    <div class="mt-6 flex items-center justify-between">
                        <h3 class="text-base font-semibold">Item</h3>
                        <button
                            class="rounded-lg border border-slate-700 px-3 py-1 text-xs text-slate-300 hover:border-slate-500"
                            type="button"
                            @click="addLine"
                        >
                            Tambah Item
                        </button>
                    </div>

                    <div class="mt-4 grid gap-3">
                        <div
                            v-for="(line, index) in form.lines"
                            :key="index"
                            class="rounded-xl border border-slate-800 bg-slate-950/50 p-4"
                        >
                            <div class="grid gap-3 sm:grid-cols-3">
                                <label class="text-xs text-slate-400">
                                    Product ID
                                    <input
                                        v-model="line.product_id"
                                        class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                                        placeholder="uuid produk"
                                        type="text"
                                    />
                                </label>
                                <label class="text-xs text-slate-400">
                                    Qty
                                    <input
                                        v-model="line.qty"
                                        class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                                        min="0"
                                        step="0.001"
                                        type="number"
                                    />
                                </label>
                                <label class="text-xs text-slate-400">
                                    Selling Price
                                    <input
                                        v-model="line.selling_price"
                                        class="mt-2 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100"
                                        min="0"
                                        step="0.01"
                                        type="number"
                                    />
                                </label>
                            </div>
                            <div class="mt-3 flex justify-between text-xs text-slate-500">
                                <span>Line total: {{ (Number(line.qty || 0) * Number(line.selling_price || 0)).toFixed(2) }}</span>
                                <button
                                    class="text-red-300 hover:text-red-200"
                                    type="button"
                                    @click="removeLine(index)"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5">
                    <h2 class="text-lg font-semibold">Ringkasan</h2>
                    <div class="mt-4 space-y-3 text-sm text-slate-300">
                        <div class="flex items-center justify-between">
                            <span>Subtotal</span>
                            <span>Rp {{ subtotal.toFixed(2) }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-400">
                            <span>Diskon</span>
                            <span>Rp 0</span>
                        </div>
                        <div class="flex items-center justify-between border-t border-slate-800 pt-3 font-semibold text-white">
                            <span>Total</span>
                            <span>Rp {{ subtotal.toFixed(2) }}</span>
                        </div>
                        <button
                            class="mt-3 w-full rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-sky-400 disabled:cursor-not-allowed disabled:opacity-70"
                            type="button"
                            :disabled="submitting"
                            @click="submitSale"
                        >
                            {{ submitting ? 'Menyimpan...' : 'Simpan Transaksi' }}
                        </button>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-sm font-semibold text-slate-200">Response</h3>
                        <div v-if="responseData" class="mt-2 rounded-xl border border-emerald-500/40 bg-emerald-500/10 p-3">
                            <pre class="text-xs text-emerald-100">{{ JSON.stringify(responseData, null, 2) }}</pre>
                        </div>
                        <div v-else-if="errorData" class="mt-2 rounded-xl border border-red-500/40 bg-red-500/10 p-3">
                            <pre class="text-xs text-red-100">{{ JSON.stringify(errorData, null, 2) }}</pre>
                        </div>
                        <div v-else class="mt-2 rounded-xl border border-dashed border-slate-700 p-3 text-xs text-slate-500">
                            Belum ada request.
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
