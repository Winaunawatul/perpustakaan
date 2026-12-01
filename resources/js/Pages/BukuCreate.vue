<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';

const form = useForm({
    kode_buku: '',
    judul: '',
    pengarang: '',
    penerbit: '',
    tahun: '',
    stok: 0,
});

const kodeTersedia = ref(null);
const pesanKode = ref('');
const sedangMemeriksa = ref(false);

let timer = null;
let permintaan = null;

watch(() => form.kode_buku, (value) => {
    clearTimeout(timer);

    if (permintaan) {
        permintaan.abort();
        permintaan = null;
    }

    kodeTersedia.value = null;
    pesanKode.value = '';

    const kode = value.trim();

    if (kode === '') {
        sedangMemeriksa.value = false;
        return;
    }

    sedangMemeriksa.value = true;

    timer = setTimeout(async () => {
        const controller = new AbortController();
        permintaan = controller;

        try {
            const respons = await axios.get('/books/cek-kode', {
                params: {
                    kode_buku: kode,
                },
                signal: controller.signal,
            });

            if (permintaan === controller) {
                kodeTersedia.value = respons.data.tersedia;
                pesanKode.value = respons.data.pesan;
            }
        } catch (error) {
            if (
                error.code !== 'ERR_CANCELED' &&
                !axios.isCancel(error) &&
                permintaan === controller
            ) {
                kodeTersedia.value = false;
                pesanKode.value = 'Gagal memeriksa kode buku. Silakan coba lagi.';
            }
        } finally {
            if (permintaan === controller) {
                sedangMemeriksa.value = false;
                permintaan = null;
            }
        }
    }, 300);
});

onBeforeUnmount(() => {
    clearTimeout(timer);

    if (permintaan) {
        permintaan.abort();
    }
});

function submit() {
    if (
        !kodeTersedia.value ||
        sedangMemeriksa.value ||
        form.processing
    ) {
        return;
    }

    form.post(route('books.store'));
}
</script>

<template>
    <Head title="Tambah Buku" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800">
                Tambah Buku
            </h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="rounded-lg bg-white p-6 shadow-sm">

                    <form @submit.prevent="submit" class="space-y-5">

                        <div>
                            <label class="mb-1 block font-medium">
                                Kode Buku
                            </label>

                            <input
                                v-model="form.kode_buku"
                                type="text"
                                maxlength="50"
                                class="w-full rounded border-gray-300"
                                required
                            />

                            <p
                                v-if="sedangMemeriksa"
                                class="mt-1 text-sm text-gray-500"
                            >
                                Memeriksa kode buku...
                            </p>

                            <p
                                v-else-if="pesanKode"
                                class="mt-1 text-sm"
                                :class="kodeTersedia
                                    ? 'text-green-600'
                                    : 'text-red-600'"
                            >
                                {{ pesanKode }}
                            </p>

                            <p
                                v-if="form.errors.kode_buku"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ form.errors.kode_buku }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-1 block font-medium">
                                Judul Buku
                            </label>
                            <input
                                v-model="form.judul"
                                type="text"
                                class="w-full rounded border-gray-300"
                                required
                            />
                            <p v-if="form.errors.judul" class="mt-1 text-sm text-red-600">
                                {{ form.errors.judul }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-1 block font-medium">
                                Pengarang
                            </label>
                            <input
                                v-model="form.pengarang"
                                type="text"
                                class="w-full rounded border-gray-300"
                                required
                            />
                            <p v-if="form.errors.pengarang" class="mt-1 text-sm text-red-600">
                                {{ form.errors.pengarang }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-1 block font-medium">
                                Penerbit
                            </label>
                            <input
                                v-model="form.penerbit"
                                type="text"
                                class="w-full rounded border-gray-300"
                            />
                        </div>

                        <div>
                            <label class="mb-1 block font-medium">
                                Tahun Terbit
                            </label>
                            <input
                                v-model="form.tahun"
                                type="number"
                                min="1000"
                                max="9999"
                                class="w-full rounded border-gray-300"
                            />
                            <p v-if="form.errors.tahun" class="mt-1 text-sm text-red-600">
                                {{ form.errors.tahun }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-1 block font-medium">
                                Stok
                            </label>
                            <input
                                v-model.number="form.stok"
                                type="number"
                                min="0"
                                class="w-full rounded border-gray-300"
                                required
                            />
                            <p v-if="form.errors.stok" class="mt-1 text-sm text-red-600">
                                {{ form.errors.stok }}
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <button
                                type="submit"
                                :disabled="form.processing || sedangMemeriksa || kodeTersedia !== true"
                                class="rounded bg-blue-600 px-5 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                            >
                                {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                            </button>

                            <Link
                                href="/books"
                                class="rounded bg-gray-200 px-5 py-2 text-gray-800 hover:bg-gray-300"
                            >
                                Kembali
                            </Link>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
