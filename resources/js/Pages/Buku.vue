<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';

const props = defineProps({
    books: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({ search: '' }),
    },
});

const page = usePage();

const search = ref(props.filters.search || '');
const hasilCari = ref(null);
const sedangMencari = ref(false);
const pesanError = ref('');

const successMessage = computed(
    () => page.props.flash?.success || ''
);

const daftarBuku = computed(
    () => hasilCari.value ?? props.books
);

let timer = null;
let permintaan = null;

async function ambilHasil() {
    if (permintaan) {
        permintaan.abort();
    }

    const controller = new AbortController();
    permintaan = controller;

    sedangMencari.value = true;
    pesanError.value = '';

    try {
        const respons = await axios.get('/books/search', {
            params: {
                q: search.value.trim(),
            },
            signal: controller.signal,
        });

        if (permintaan === controller) {
            hasilCari.value = respons.data;
        }
    } catch (error) {
        if (
            error.code === 'ERR_CANCELED' ||
            axios.isCancel(error)
        ) {
            return;
        }

        if (permintaan === controller) {
            pesanError.value =
                'Pencarian gagal. Silakan coba kembali.';
        }
    } finally {
        if (permintaan === controller) {
            sedangMencari.value = false;
            permintaan = null;
        }
    }
}

watch(search, (value) => {
    clearTimeout(timer);

    if (permintaan) {
        permintaan.abort();
        permintaan = null;
    }

    if (value.trim() === '') {
        hasilCari.value = null;
        sedangMencari.value = false;
        pesanError.value = '';
        return;
    }

    timer = setTimeout(() => {
        ambilHasil();
    }, 800);
});

onBeforeUnmount(() => {
    clearTimeout(timer);

    if (permintaan) {
        permintaan.abort();
    }
});

function hapusBuku(book) {
    const yakin = window.confirm(
        `Yakin ingin menghapus buku "${book.judul}"?`
    );

    if (!yakin) return;

    router.delete(`/books/${book.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            if (search.value.trim() !== '') {
                ambilHasil();
            }
        },
    });
}
</script>

<template>
    <Head title="Data Buku" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Data Buku
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white p-6 shadow-sm sm:rounded-lg">

                    <div
                        v-if="successMessage"
                        class="mb-4 rounded bg-green-100 p-3 text-green-700"
                    >
                        {{ successMessage }}
                    </div>

                    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row">
                        <div class="w-full sm:max-w-md">
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Cari judul atau pengarang buku..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />

                            <p
                                v-if="sedangMencari"
                                class="mt-2 text-sm text-gray-500"
                            >
                                Mencari buku...
                            </p>

                            <p
                                v-if="pesanError"
                                class="mt-2 text-sm text-red-600"
                            >
                                {{ pesanError }}
                            </p>
                        </div>

                        <Link
                            href="/books/create"
                            class="rounded bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700"
                        >
                            + Tambah Buku
                        </Link>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse border border-gray-300">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border p-3">No</th>
                                    <th class="border p-3">Kode Buku</th>
                                    <th class="border p-3">Judul</th>
                                    <th class="border p-3">Pengarang</th>
                                    <th class="border p-3">Penerbit</th>
                                    <th class="border p-3">Tahun</th>
                                    <th class="border p-3">Stok</th>
                                    <th class="border p-3">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr
                                    v-for="(book, index) in daftarBuku"
                                    :key="book.id"
                                    class="text-center hover:bg-gray-50"
                                >
                                    <td class="border p-3">
                                        {{ index + 1 }}
                                    </td>

                                    <td class="border p-3">
                                        {{ book.kode_buku }}
                                    </td>

                                    <td class="border p-3">
                                        {{ book.judul }}
                                    </td>

                                    <td class="border p-3">
                                        {{ book.pengarang }}
                                    </td>

                                    <td class="border p-3">
                                        {{ book.penerbit || '-' }}
                                    </td>

                                    <td class="border p-3">
                                        {{ book.tahun }}
                                    </td>

                                    <td class="border p-3">
                                        {{ book.stok }}
                                    </td>

                                    <td class="border p-3">
                                        <div class="flex justify-center gap-2">
                                            <Link
                                                :href="`/books/${book.id}/edit`"
                                                class="rounded bg-yellow-500 px-3 py-1 text-white hover:bg-yellow-600"
                                            >
                                                Edit
                                            </Link>

                                            <button
                                                type="button"
                                                @click="hapusBuku(book)"
                                                class="rounded bg-red-600 px-3 py-1 text-white hover:bg-red-700"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <tr
                                    v-if="!sedangMencari && daftarBuku.length === 0"
                                >
                                    <td
                                        colspan="8"
                                        class="border p-5 text-center text-gray-500"
                                    >
                                        Data buku tidak ditemukan.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
