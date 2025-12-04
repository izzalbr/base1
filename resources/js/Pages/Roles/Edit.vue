<script setup>
import { ref, computed, watch, onMounted, onBeforeMount } from 'vue';
import Swal from "sweetalert2";

// Importações de Componentes e Bibliotecas
import { Link, Head, useForm } from '@inertiajs/vue3';
import {
    FileTextIcon,
    CheckSquareIcon,
    ClockIcon,
    XOctagonIcon
} from "@zhuowenli/vue-feather-icons";
import Multiselect from "@vueform/multiselect";
import "@vueform/multiselect/themes/default.css";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

import Layout from "@/Layouts/main.vue";
import PageHeader from "@/Components/page-header.vue";
import animationData from "@/Components/widgets/msoeawqm.json";
import animationData1 from "@/Components/widgets/gsqxdxog.json";
import Lottie from "@/Components/widgets/lottie.vue"; // Renomeado lottie para Lottie


 
const props = defineProps({
    role: Object,
    permissions: Array,
    rolePermissions: Array,
});

const form = useForm({
    name: props.role.name,
    permissions: props.rolePermissions || [],
});



const submit = () => {
    form.put(route('roles.update', props.role.id), {
        onSuccess: () => {
            Swal.fire({
                title: 'Role Edited!🎉',
                text: 'The role has been edited successfully.',
                icon: 'success',
                confirmButtonText: 'OK'
            });
            form.reset();
        }
    }, {
        onError: () => {
            Swal.fire({
                title: 'Error! ❌',
                text: 'There was an error editing the role.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
};
</script>
<template>
    <Layout>

        <Head title="Edit Role" />
        <PageHeader title="Edit Role" pageTitle="Roles" />

        <div class="row">
            <div class="col-lg-12">
                <div class="card pt-3 pb-3 px-3">
                    <div class="d-flex align-items-center">
                        <a class="flex-grow-1"></a>
                        <div class="flex-shrink-0">
                            <Link :href="route('roles.index')" class="btn btn-secondary mb-3"><i
                                class="ri-arrow-left-line align-bottom me-1"></i>
                            Back to Roles</Link>
                        </div>
                    </div>
                    <div class="overflow-x-auto p-3" style="margin: auto 0px;">
                        <form @submit.prevent="submit" class="space-y-6 mt-4 max-w-md mx-auto col-12 col-md-7">
                            
                            <div class="grid gap-2">
                                <label for="name" class="form-label text-sm leading-none font-medium select-none peer-disabled:cursor-not-allowed peer-disabled:opacity-50">Name</label>
                                <input type="text"
                                    id="name"
                                    name="name"
                                    v-model="form.name"
                                    class="form-control form-label mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-base shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Enter name" />
                                <p v-if="form.errors.name" class="text-sm mt-1 text-danger">{{ form.errors.name }}</p>
                            </div>

                            <div class="grid gap-2 mt-3">
                                <label for="permissions"
                                    class="text-sm leading-none font-medium select-none peer-disabled:cursor-not-allowed peer-disabled:opacity-50">
                                    Permission:
                                </label>
                                <div v-for="permission in permissions" class="flex items-center space-x-2">
                                    <div className="form-check mb-3">
                                        <input type="checkbox"
                                            className="form-check-input" 
                                            :value="permission"
                                            v-model="form.permissions" />
                                        <label className="form-check-label" htmlFor="formCheck6">
                                            {{ permission }}
                                        </label>
                                    </div>
                                </div>
                                <p v-if="form.errors.permissions" class="text-red-500 text-sm mt-1">{{
                                    form.errors.permissions }}</p>
                            </div>

                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-success">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>



    </Layout>
</template>
