<script setup>
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

// Recibimos los datos necesarios para los Selects desde el controlador
defineProps({
    teachers: Array,
    academicPeriods: Array
});

const form = useForm({
    name: '',
    code: '',
    description: '',
    credits: '',
    capacity: '',
    teacher_id: null,
    academic_period_id: null,
    status: 'active'
});

const submit = () => {
    form.post(route('courses.store'));
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4">ENROLLMENTS CREATE</h2>

            <form @submit.prevent="submit" class="space-y-4">
                <v-text-field v-model="form.name" label="Enrollment" variant="outlined" density="compact" />
                <v-text-field v-model="form.code" label="Enrollment" variant="outlined" density="compact" />

                <div class="grid grid-cols-2 gap-4">
                    <v-text-field v-model="form.credits" type="number" label="Enrollment" variant="outlined" density="compact" />
                    <v-text-field v-model="form.capacity" type="number" label="Enrollment" variant="outlined" density="compact" />
                </div>

                <v-select
                    v-model="form.teacher_id"
                    :items="teachers"
                    item-title="name"
                    item-value="id"
                    label="Seleccionar Docente"
                    variant="outlined"
                    density="compact"
                />

                <v-select
                    v-model="form.academic_period_id"
                    :items="academicPeriods"
                    item-title="name"
                    item-value="id"
                    label="Periodo Académico"
                    variant="outlined"
                    density="compact"
                />

                <v-select
                    v-model="form.status"
                    :items="['active', 'inactive']"
                    label="Estado"
                    variant="outlined"
                    density="compact"
                />

                <v-btn type="submit" color="primary" :loading="form.processing">
                    Guardar
                </v-btn>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
