<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from '@inertiajs/vue3';

// Recibimos los profesores (que vienen de la tabla students)
defineProps({
    teachers: Array
});
</script>

<template>
    <Head title="Lista de Profesores" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">Profesores</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <v-table striped="even">
                        <thead>
                        <tr>
                            <th class="text-left font-bold">Nombre</th>
                            <th class="text-left font-bold">Email</th>
                            <th class="text-left font-bold">Cargo</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="teacher in teachers" :key="teacher.id">
                            <td>{{ teacher.name }}</td>
                            <td>{{ teacher.email }}</td>
                            <td>
                                <v-chip size="small" color="blue" variant="flat">
                                    {{ teacher.cargo }}
                                </v-chip>
                            </td>
                        </tr>
                        </tbody>
                    </v-table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
