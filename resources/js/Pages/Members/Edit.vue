<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const props = defineProps({
    member: Object,
});

const form = useForm({
    nama: props.member.nama || '',
    nis_nim: props.member.nis_nim || '',
    no_hp: props.member.no_hp || '',
    foto: null,
    _method: 'PUT', // Wajib untuk update data menggunakan Inertia/Laravel
});

const submit = () => {
    form.post(`/members/${props.member.id}`, {
        forceFormData: true,
    });
};
</script>

<template>
    <Head title="Edit Anggota" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Data Anggota</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                    
                    <form @submit.prevent="submit" class="space-y-6 max-w-xl">
                        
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

                        <!-- Preview Foto Lama -->
                        <div v-if="props.member.foto">
                            <span class="block font-medium text-sm text-gray-700 mb-1">Foto Saat Ini:</span>
                            <img :src="`/storage/${props.member.foto}`" alt="Foto" class="w-16 h-16 rounded-full object-cover mb-2" />
                        </div>

                        <!-- Input Ganti Foto -->
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Ganti Foto (Opsional)</label>
                            <input
                                type="file"
                                @input="form.foto = $event.target.files[0]"
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                accept="image/png, image/jpeg, image/jpg"
                            />
                            <div v-if="form.errors.foto" class="text-red-500 text-sm mt-1">{{ form.errors.foto }}</div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex items-center gap-4">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                            >
                                Perbarui Data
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