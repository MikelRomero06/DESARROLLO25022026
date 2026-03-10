<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Link } from '@inertiajs/vue3';
import NavLink from "@/Components/NavLink.vue";

defineProps({
    courses: Array
});
</script>

<template>

    <AuthenticatedLayout>
        <div class="px-4 py-4 mx-auto max-w-7xl">

            <div class="bg-white border rounded shadow-sm overflow-hidden">

                <v-table density="compact" class="text-xs">
                    <thead class="bg-gray-100">
                    <tr>
                        <th class="px-2 py-1 font-bold text-[10px] uppercase">NOMBRE</th>
                        <th class="px-2 py-1 font-bold text-[10px] uppercase">CODIGO</th>
                        <th class="px-2 py-1 font-bold text-[10px] uppercase">DESCRIPCION</th>
                        <th class="px-2 py-1 font-bold text-[10px] uppercase">CREDITOS</th>
                        <th class="px-2 py-1 font-bold text-[10px] uppercase">DOCENTE</th>
                        <th class="px-2 py-1 font-bold text-[10px] uppercase">PERIODO</th>
                        <th class="px-2 py-1 font-bold text-[10px] uppercase">CAPACIDAD</th>
                        <th class="px-2 py-1 font-bold text-[10px] uppercase">ESTADO</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="course in courses" :key="course.id" class="hover:bg-gray-50">
                        <td class="px-2 py-1 text-[11px]">{{ course.name }}</td>
                        <td class="px-2 py-1 text-[11px]">{{ course.code }}</td>
                        <td class="px-2 py-1 text-[11px]">{{ course.description }}</td>
                        <td class="px-2 py-1 text-[11px]">{{ course.credits }}</td>
                        <td class="px-2 py-1 text-[11px]">{{ course.teacher_id }}</td>
                        <td class="px-2 py-1 text-[11px]">{{ course.academic_period }}</td>
                        <td class="px-2 py-1 text-[11px]">{{ course.capacity }}</td>
                        <td class="px-2 py-1 text-[11px]">{{ course.status }}</td>
                    </tr>
                    </tbody>
                </v-table>
            </div>

            <div class="mt-3">
                <v-btn size="x-small" color="primary" variant="tonal" :href="route('enrollment.create')">
                    IR A ENROLLMENT
                </v-btn>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
