<script setup>
import { ref, computed, watch, onMounted, onBeforeMount } from 'vue';
import axios from 'axios';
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

import { usePermissions } from '@/Composables/usePermissions';
const { can } = usePermissions();

defineProps({
    roles: Array,
});

const form = useForm({
    name: '',
    email: '',
    password: '',
    role: [],
});

const submit = () => {
                form.post(route('users.store'), {
                    onSuccess: () => {
                        Swal.fire({
                            title: 'User Created!🎉',
                            text: 'The user has been created successfully.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        });
                        form.reset();
                    }
                },{
                onError: () => {
                    Swal.fire({
                        title: 'Error! ❌',
                        text: 'There was an error creating the user.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        };
</script>
<template>
    <Layout>

        <Head title="Create User" />
        <PageHeader title="Create User" pageTitle="Users" />

        <div class="row">
            <div class="col-lg-12">
                <div class="card pt-3 pb-3 px-3">
                    <div class="d-flex align-items-center">
                        <a class="flex-grow-1"></a>
                        <div class="flex-shrink-0" >
                            <Link :href="route('users.index')" class="btn btn-secondary mb-3"><i
                                class="ri-arrow-left-line align-bottom me-1"></i>
                            Back to Users</Link>
                        </div>
                    </div>
                    <div class="card-body">
                        <form @submit.prevent="submit">
                            <div class="live-preview">
                                <div class="gy-4 row">
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label for="name" class="form-label">Name</label>
                                            <input type="text" class="form-control" id="name" v-model="form.name" placeholder="Enter name">
                                            <p v-if="form.errors.name" class="text-sm mt-1 text-danger">{{ form.errors.name }}</p>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div><label class="form-label form-label" for="email">E-mail</label>
                                            <div class="form-icon"><input placeholder="example@gmail.com" type="email"
                                                    id="email" v-model="form.email"
                                                    class="form-control form-control-icon form-control"><i
                                                    class="ri-mail-unread-line"></i></div>
                                            <p v-if="form.errors.email" class="text-sm mt-1 text-danger">{{ form.errors.email }}</p>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label for="password" class="form-label">Password</label>
                                            <input type="password" v-model="form.password" class="form-control" id="password"
                                                placeholder="Enter password">
                                                <p v-if="form.errors.password" class="text-sm mt-1 text-danger">{{ form.errors.password }}</p>
                                        </div>
                                    </div>
               

<div class="grid gap-2 mt-3">
                                <label for="roles"
                                    class="text-sm leading-none font-medium select-none peer-disabled:cursor-not-allowed peer-disabled:opacity-50">
                                    Roles:
                                </label>
                                <div v-for="role in roles" class="flex items-center space-x-2">
                                    <div className="form-check mb-3">
                                        <input type="checkbox"
                                            className="form-check-input" 
                                            :value="role"
                                            v-model="form.role" />
                                        <label className="form-check-label" htmlFor="formCheck6">
                                            {{ role }}
                                        </label>
                                    </div>
                                </div>
                                <p v-if="form.errors.role" class="text-red-500 text-sm mt-1">{{
                                    form.errors.roles }}</p>
                            </div>





                                    <div class="col-12 text-center">
                                        <button type="submit" class="btn btn-success">Save</button>
                                    </div>


                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
        


    </Layout>
</template>
