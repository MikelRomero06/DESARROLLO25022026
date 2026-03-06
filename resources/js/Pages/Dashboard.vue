<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard de Mikel
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <v-card class="mx-auto" elevation="2">
                    <v-card-title class="bg-grey-lighten-3">
                        Bienvenido
                    </v-card-title>

                    <v-card-text class="py-6 text-h6">
                        Hola Mikel, este es tu contenido dinámico.
                    </v-card-text>

                    <v-divider></v-divider>

                    <v-card-actions class="pa-4">
                        <v-btn
                            prepend-icon=""
                            variant="tonal"
                            color="primary"
                        >
                            Aceptar
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
