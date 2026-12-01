<script setup>
import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({
    members: Array,
    books: Array,
})

const form = useForm({
    member_id: '',
    book_id: '',
})

function submit() {
    form.post('/loans')
}
</script>

<template>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">Tambah Peminjaman</h1>

        <div class="bg-white p-6 rounded shadow max-w-xl">
            <form @submit.prevent="submit">
                <div class="mb-4">
                    <label class="block mb-2 font-semibold">
                        Nama Anggota
                    </label>

                    <select
                        v-model="form.member_id"
                        class="w-full border rounded p-2"
                    >
                        <option value="">Pilih Anggota</option>
                        <option
                            v-for="member in members"
                            :key="member.id"
                            :value="member.id"
                        >
                            {{ member.nama }} - {{ member.nis_nim }}
                        </option>
                    </select>

                    <div v-if="form.errors.member_id" class="text-red-600 text-sm mt-1">
                        {{ form.errors.member_id }}
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-semibold">
                        Judul Buku
                    </label>

                    <select
                        v-model="form.book_id"
                        class="w-full border rounded p-2"
                    >
                        <option value="">Pilih Buku</option>
                        <option
                            v-for="book in books"
                            :key="book.id"
                            :value="book.id"
                        >
                            {{ book.judul }} (Stok: {{ book.stok }})
                        </option>
                    </select>

                    <div v-if="form.errors.book_id" class="text-red-600 text-sm mt-1">
                        {{ form.errors.book_id }}
                    </div>
                </div>

                <div class="flex gap-2">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="bg-blue-600 text-white px-4 py-2 rounded disabled:opacity-50"
                    >
                        Simpan Peminjaman
                    </button>

                    <Link
                        href="/loans"
                        class="bg-gray-500 text-white px-4 py-2 rounded"
                    >
                        Batal
                    </Link>
                </div>
            </form>
        </div>
    </div>
</template>
