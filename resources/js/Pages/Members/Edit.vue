<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';

const props = defineProps({
    member: Object,
});

const form = useForm({
    _method: 'put',
    nama: props.member.nama || '',
    nis_nim: props.member.nis_nim || '',
    no_hp: props.member.no_hp || '',
    foto: null,
});

const statusNis = ref('');
const pratinjau = ref(null);

let timerNis = null;
let permintaanNis = null;

// Memeriksa NIS/NIM ke server
async function periksaNis() {
    if (permintaanNis) {
        permintaanNis.abort();
    }

    const controller = new AbortController();
    permintaanNis = controller;

    statusNis.value = 'memeriksa';

    try {
        const respons = await axios.get(route('members.cek-nis'), {
            params: {
                nis_nim: form.nis_nim.trim(),
                abaikan: props.member.id,
            },
            signal: controller.signal,
        });

        if (permintaanNis === controller) {
            statusNis.value = respons.data.tersedia
                ? 'tersedia'
                : 'terpakai';
        }
    } catch (error) {
        if (
            error.code !== 'ERR_CANCELED' &&
            !axios.isCancel(error) &&
            permintaanNis === controller
        ) {
            statusNis.value = 'gagal';
        }
    } finally {
        if (permintaanNis === controller) {
            permintaanNis = null;
        }
    }
}

// Validasi realtime ketika NIS/NIM berubah
watch(() => form.nis_nim, (nilai) => {
    clearTimeout(timerNis);

    if (permintaanNis) {
        permintaanNis.abort();
        permintaanNis = null;
    }

    statusNis.value = '';

    if (!nilai || nilai.trim() === '') {
        return;
    }

    // Tunggu 500 milidetik setelah pengguna berhenti mengetik
    timerNis = setTimeout(periksaNis, 500);
});

// Memilih foto baru dan menampilkan pratinjau
function pilihFoto(event) {
    const berkas = event.target.files[0];

    form.foto = berkas || null;

    if (pratinjau.value) {
        URL.revokeObjectURL(pratinjau.value);
    }

    pratinjau.value = berkas
        ? URL.createObjectURL(berkas)
        : null;
}

// Simpan perubahan anggota
function submit() {
    if (statusNis.value === 'terpakai') {
        return;
    }

    form.post(route('members.update', props.member.id), {
        forceFormData: true,
    });
}

// Hentikan timer dan permintaan saat halaman ditinggalkan
onBeforeUnmount(() => {
    clearTimeout(timerNis);

    if (permintaanNis) {
        permintaanNis.abort();
    }

    if (pratinjau.value) {
        URL.revokeObjectURL(pratinjau.value);
    }
});
</script>

<template>
    <Head title="Edit Anggota" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Data Anggota
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">

                    <form
                        @submit.prevent="submit"
                        enctype="multipart/form-data"
                        class="space-y-6 max-w-xl"
                    >

                        <!-- Input Nama -->
                        <div>
                            <label class="block font-medium text-sm text-gray-700">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                v-model="form.nama"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                required
                            />

                            <div v-if="form.errors.nama" class="text-red-500 text-sm mt-1">
                                {{ form.errors.nama }}
                            </div>
                        </div>

                        <!-- Input NIS / NIM -->
                        <div>
                            <label class="block font-medium text-sm text-gray-700">
                                NIS / NIM
                            </label>

                            <input
                                type="text"
                                v-model="form.nis_nim"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                required
                            />

                            <div v-if="statusNis === 'memeriksa'" class="text-gray-500 text-sm mt-1">
                                Memeriksa NIS/NIM...
                            </div>

                            <div v-else-if="statusNis === 'tersedia'" class="text-green-700 text-sm mt-1">
                                NIS/NIM ini tersedia.
                            </div>

                            <div v-else-if="statusNis === 'terpakai'" class="text-red-600 text-sm mt-1">
                                NIS/NIM ini sudah terdaftar. Gunakan nomor lain.
                            </div>

                            <div v-else-if="statusNis === 'gagal'" class="text-yellow-700 text-sm mt-1">
                                Pemeriksaan otomatis gagal. Anda tetap dapat menyimpan;
                                server akan memeriksa ulang.
                            </div>

                            <div v-if="form.errors.nis_nim" class="text-red-500 text-sm mt-1">
                                {{ form.errors.nis_nim }}
                            </div>
                        </div>

                        <!-- Input Nomor HP -->
                        <div>
                            <label class="block font-medium text-sm text-gray-700">
                                Nomor HP / WhatsApp
                            </label>

                            <input
                                type="text"
                                v-model="form.no_hp"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                            />

                            <div v-if="form.errors.no_hp" class="text-red-500 text-sm mt-1">
                                {{ form.errors.no_hp }}
                            </div>
                        </div>

                        <!-- Foto Saat Ini -->
                        <div>
                            <label class="block font-medium text-sm text-gray-700 mb-1">
                                Foto Saat Ini
                            </label>

                            <img
                                v-if="props.member.foto"
                                :src="`/storage/${props.member.foto}`"
                                alt="Foto saat ini"
                                class="h-32 w-32 object-cover rounded"
                            />

                            <span v-else>
                                Belum ada foto
                            </span>
                        </div>

                        <!-- Ganti Foto -->
                        <div>
                            <label class="block font-medium text-sm text-gray-700">
                                Ganti Foto (Opsional)
                            </label>

                            <input
                                type="file"
                                accept="image/png, image/jpeg"
                                @change="pilihFoto"
                                class="mt-1 block w-full text-sm text-gray-500"
                            />

                            <div v-if="form.errors.foto" class="text-red-500 text-sm mt-1">
                                {{ form.errors.foto }}
                            </div>

                            <img
                                v-if="pratinjau"
                                :src="pratinjau"
                                alt="Pratinjau foto baru"
                                class="mt-2 h-32 w-32 object-cover rounded"
                            />
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex items-center gap-4">
                            <button
                                type="submit"
                                :disabled="form.processing || statusNis === 'terpakai'"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded disabled:opacity-50"
                            >
                                {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                            </button>

                            <Link
                                href="/members"
                                class="text-gray-600 hover:text-gray-900"
                            >
                                Batal
                            </Link>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
