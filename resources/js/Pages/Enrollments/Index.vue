<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Link } from '@inertiajs/vue3';

defineProps({
    enrollments: Array // Cambiamos courses por enrollments
});
</script>

<template>
    <AuthenticatedLayout>
        <div class="px-4 py-4 mx-auto max-w-7xl">
            <div class="bg-white border rounded shadow-sm overflow-hidden">
                <v-table density="compact" class="text-xs">
                    <thead class="bg-gray-100">
                    <tr>
                        <th class="px-2 py-1 font-bold text-[10px] uppercase">ESTUDIANTE</th>
                        <th class="px-2 py-1 font-bold text-[10px] uppercase">CURSO (CARRERA)</th>
                        <th class="px-2 py-1 font-bold text-[10px] uppercase">FECHA INSCRIPCIÓN</th>
                        <th class="px-2 py-1 font-bold text-[10px] uppercase">ESTADO</th>
                        <th class="px-2 py-1 font-bold text-[10px] uppercase">DOCENTE</th>
                        <th class="px-2 py-1 font-bold text-[10px] uppercase">PROMEDIO</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="enrollment in enrollments" :key="enrollment.id" class="hover:bg-gray-50">
                        <td class="px-2 py-1 text-[11px]">{{ enrollment.student?.name }}</td>

                        <td class="px-2 py-1 text-[11px]">{{ enrollment.course?.name }}</td>

                        <td class="px-2 py-1 text-[11px]">{{ enrollment.enrollment_date }}</td>

                        <td class="px-2 py-1 text-[11px]">
                            <v-chip size="x-small" :color="enrollment.status === 'inscrito' ? 'success' : 'grey'">
                                {{ enrollment.status }}
                            </v-chip>
                        </td>

                        <td class="px-2 py-1 text-[11px]">{{ enrollment.course?.teacher?.name || 'N/A' }}</td>

                        <td class="px-2 py-1 text-[11px]">{{ enrollment.final_average || '-' }}</td>
                    </tr>
                    </tbody>
                </v-table>
            </div>

            <div class="mt-3">
                <v-btn size="x-small" color="primary" variant="tonal" :href="route('enrollment.create')">
                    NUEVA INSCRIPCIÓN
                </v-btn>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
