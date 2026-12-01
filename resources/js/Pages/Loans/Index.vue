<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
    loans: Object,
})
</script>

<template>
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Data Peminjaman</h1>

            <Link
                href="/loans/create"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
            >
                Tambah Peminjaman
            </Link>
        </div>

        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-3">No</th>
                        <th class="border p-3">Nama Anggota</th>
                        <th class="border p-3">Kode Buku</th>
                        <th class="border p-3">Judul Buku</th>
                        <th class="border p-3">Tanggal Pinjam</th>
                        <th class="border p-3">Batas Pengembalian</th>
                        <th class="border p-3">Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr
                        v-for="(loan, index) in loans.data"
                        :key="loan.id"
                    >
                        <td class="border p-3">
                            {{ loans.from + index }}
                        </td>

                        <td class="border p-3">
                            {{ loan.member?.nama ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ loan.book?.kode_buku ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ loan.book?.judul ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ loan.tanggal_pinjam }}
                        </td>

                        <td class="border p-3">
                            {{ loan.tanggal_kembali_rencana }}
                        </td>

                        <td class="border p-3">
                            {{ loan.status }}
                        </td>
                    </tr>

                    <tr v-if="loans.data.length === 0">
                        <td colspan="7" class="text-center p-4">
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex gap-2 mt-4">
            <Link
                v-for="(link, index) in loans.links"
                :key="index"
                :href="link.url || '#'"
                v-html="link.label"
                class="border px-3 py-2 rounded"
                :class="{
                    'bg-blue-600 text-white': link.active,
                    'opacity-50 pointer-events-none': !link.url
                }"
            />
        </div>
    </div>
</template>
