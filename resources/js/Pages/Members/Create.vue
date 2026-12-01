<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

// Menyiapkan form menggunakan Inertia useForm untuk menangani file upload (foto)
const form = useForm({
    nama: '',
    nis_nim: '',
    no_hp: '',
    foto: null,
});

// Fungsi yang dijalankan saat tombol "Simpan" ditekan
const submit = () => {
    form.post('/members', {
        forceFormData: true, // Wajib diisi agar data berupa berkas/file (foto) bisa terkirim
    });
};
</script>

<template>
    <Head title="Tambah Anggota" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Anggota Baru</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                    
                    <!-- Formulir Tambah Anggota dengan tambahan enctype="multipart/form-data" -->
                    <form @submit.prevent="submit" enctype="multipart/form-data" class="space-y-6 max-w-xl">
                        
                        <!-- Input Nama -->
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Nama Lengkap</label>
                            <input
                                type="text"
                                v-model="form.nama"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                required
                            />
                            <div v-if="form.errors.nama" class="text-red-500 text-sm mt-1">{{ form.errors.nama }}</div>
                        </div>

                        <!-- Input NIS / NIM -->
                        <div>
                            <label class="block font-medium text-sm text-gray-700">NIS / NIM</label>
                            <input
                                type="text"
                                v-model="form.nis_nim"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                required
                            />
                            <div v-if="form.errors.nis_nim" class="text-red-500 text-sm mt-1">{{ form.errors.nis_nim }}</div>
                        </div>

                        <!-- Input No HP -->
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Nomor HP / WhatsApp</label>
                            <input
                                type="text"
                                v-model="form.no_hp"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                            />
                            <div v-if="form.errors.no_hp" class="text-red-500 text-sm mt-1">{{ form.errors.no_hp }}</div>
                        </div>

                        <!-- Input Upload Foto -->
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Foto Anggota (Opsional)</label>
                            <input
                                type="file"
                                @input="form.foto = $event.target.files[0]"
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                accept="image/png, image/jpeg, image/jpg"
                            />
                            <p class="text-xs text-gray-500 mt-1">Format yang diizinkan: JPG, JPEG, PNG (Maksimal 2MB)</p>
                            <div v-if="form.errors.foto" class="text-red-500 text-sm mt-1">{{ form.errors.foto }}</div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex items-center gap-4">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                            >
                                Simpan Data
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