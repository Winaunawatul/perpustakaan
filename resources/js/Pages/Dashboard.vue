<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BarChart from '@/Components/BarChart.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    statistik: Object,
    grafik: Object,
});

function formatRupiah(angka) {
    return 'Rp' + Number(angka).toLocaleString('id-ID');
}
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard
            </h2>
        </template>

        <div class="p-4">
            <!-- Kartu Ringkasan -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

                <!-- Total Buku -->
                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="text-sm font-medium text-gray-500">
                        Judul Buku
                    </div>
                    <div class="mt-2 text-3xl font-bold text-gray-800">
                        {{ statistik.total_buku }}
                    </div>
                    <div class="mt-1 text-sm text-gray-500">
                        Total stok: {{ statistik.total_stok }} eksemplar
                    </div>
                </div>

                <!-- Total Anggota -->
                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="text-sm font-medium text-gray-500">
                        Anggota
                    </div>
                    <div class="mt-2 text-3xl font-bold text-gray-800">
                        {{ statistik.total_anggota }}
                    </div>
                    <div class="mt-1 text-sm text-gray-500">
                        Terdaftar di perpustakaan
                    </div>
                </div>

                <!-- Sedang Dipinjam -->
                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="text-sm font-medium text-gray-500">
                        Sedang Dipinjam
                    </div>
                    <div class="mt-2 text-3xl font-bold text-gray-800">
                        {{ statistik.sedang_dipinjam }}
                    </div>
                    <div
                        class="mt-1 text-sm"
                        :class="statistik.terlambat > 0
                            ? 'text-red-600'
                            : 'text-gray-500'"
                    >
                        {{ statistik.terlambat }} terlambat
                    </div>
                </div>

                <!-- Total Denda -->
                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="text-sm font-medium text-gray-500">
                        Total Denda
                    </div>
                    <div class="mt-2 text-3xl font-bold text-gray-800">
                        {{ formatRupiah(statistik.total_denda) }}
                    </div>
                    <div class="mt-1 text-sm text-gray-500">
                        Dari buku yang sudah dikembalikan
                    </div>
                </div>
            </div>

            <!-- Grafik Peminjaman -->
            <div class="mt-6 rounded-lg bg-white p-6 shadow">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">
                    Peminjaman 6 Bulan Terakhir
                </h3>

                <BarChart
                    :label="grafik.label"
                    :jumlah="grafik.jumlah"
                    judul="Jumlah peminjaman"
                />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
