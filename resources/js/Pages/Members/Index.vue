<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

// Menerima data 'members' dan 'search' yang dikirim dari MemberController
const props = defineProps({
    members: Object,
    search: String,
});

// Variabel untuk kotak pencarian
const search = ref(props.search || '');

// Fungsi untuk melakukan pencarian secara otomatis saat mengetik
watch(search, (value) => {
    router.get(
        '/members',
        { search: value },
        { preserveState: true, replace: true }
    );
});

// Fungsi untuk konfirmasi dan menghapus data anggota
const deleteMember = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus data anggota ini?')) {
        router.delete(`/members/${id}`);
    }
};
</script>

<template>
    <Head title="Data Anggota" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Anggota Perpustakaan</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                    
                    <!-- Bagian Tombol Tambah & Kotak Pencarian -->
                    <div class="flex justify-between items-center mb-6">
                        <Link
                            href="/members/create"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                        >
                            + Tambah Anggota
                        </Link>

                        <input
                            type="text"
                            v-model="search"
                            placeholder="Cari nama atau NIS/NIM..."
                            class="border border-gray-300 rounded px-4 py-2 w-1/3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        />
                    </div>

                    <!-- Tabel Daftar Anggota -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIS/NIM</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No HP</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="(member, index) in members.data" :key="member.id">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ members.from + index }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <img 
                                            v-if="member.foto" 
                                            :src="`/storage/${member.foto}`" 
                                            alt="Foto Anggota" 
                                            class="w-10 h-10 rounded-full object-cover"
                                        />
                                        <span v-else class="text-xs text-gray-400 italic">Tidak ada</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ member.nama }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ member.nis_nim }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ member.no_hp }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium space-x-2">
                                        <!-- Tombol Edit -->
                                        <Link 
                                            :href="`/members/${member.id}/edit`" 
                                            class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 px-3 py-1 rounded"
                                        >
                                            Edit
                                        </Link>
                                        <!-- Tombol Hapus -->
                                        <button 
                                            @click="deleteMember(member.id)" 
                                            class="text-red-600 hover:text-red-900 bg-red-50 px-3 py-1 rounded"
                                        >
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="members.data.length === 0">
                                    <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                        Belum ada data anggota.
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