<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { useForm, Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const isEnabled = ref(true);

// Inicializamos el formulario con los campos necesarios
const form = useForm({
    name: '',
    email: '',
    role: 'student',
});

// Función para enviar los datos al servidor
const submit = () => {
    form.post(route('students.store'), {
        onSuccess: () => form.reset(), // Si todo sale bien, limpia el form
    });
};
</script>

<template>
    <Head title="Registrar Estudiante" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">Registrar Estudiante</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <v-sheet class="mx-auto pa-10" width="500" rounded="xl" elevation="2">
                    <v-checkbox v-model="isEnabled" label="Habilitar edición"></v-checkbox>

                    <v-form :disabled="!isEnabled" @submit.prevent="submit">
                        <v-text-field
                            v-model="form.name"
                            label="Nombre del Estudiante"
                            variant="outlined"
                            :error-messages="form.errors.name"
                            required
                        ></v-text-field>

                        <v-text-field
                            v-model="form.email"
                            label="Correo Institucional"
                            variant="outlined"
                            :error-messages="form.errors.email"
                            required
                        ></v-text-field>

                        <v-btn
                            type="submit"
                            color="success"
                            block
                            class="mt-4"
                            :loading="form.processing"
                        >
                            Guardar Registro
                        </v-btn>
                    </v-form>
                </v-sheet>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
