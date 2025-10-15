<script setup>
import AdminLayout from '@/Layouts/Admin/AdminLayout.vue';
import { Head, router } from "@inertiajs/vue3";
import { onMounted, ref } from 'vue';
import { useToast } from 'vue-toastification'
import { update } from '../../../main';

const props = defineProps({
    data:Object
});

const toast = useToast();
const id = ref(props.data.id ? props.data.id : null);
const line_number = ref(props.data.line_number ? props.data.line_number : null);
const number_of_machine = ref(props.data.number_of_machine ? props.data.number_of_machine : null);
const formRef = ref(null);

async function handleSubmit() {
    const form = formRef.value;
    if (form.checkValidity() === false) {
        toast.error("Please fill out all required fields.");
        form.classList.add('was-validated');
        return;
    }
    const formData = new FormData();
    formData.append('id', id.value);
    formData.append('line_number', line_number.value);
    formData.append('number_of_machine', number_of_machine.value);

    update('line.update', formData);
}

function handleCancel() {
    router.visit(route('line.management'));
}

onMounted(() => {

});
</script>

<template>
    <AdminLayout>

        <Head title="Edit-warehouse" />

        <!-- Dashboard Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4 class="m-0">EDIT LINE</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a :href="route('admin.dashboard.login')">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a :href="route('line.management')">Line Management</a></li>
                            <li class="breadcrumb-item active">Line Edit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card card-default">
                            <div class="card-body">
                                <form class="needs-validation" novalidate @submit.prevent="handleSubmit" ref="formRef">
                                    <div class="form-row">
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Line Number :</label>
                                                    <input type="text" class="form-control" name="line_number" id="line_number" v-model="line_number" placeholder="Line Number" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Number Of Machine:</label>
                                                    <input type="text" class="form-control" name="number_of_machine" id="number_of_machine" v-model="number_of_machine" placeholder="Number Of Machine" required>
                                        </div>                                       
                                        <div class="col-md-12">
                                        <div class="button d-flex justify-content-end" style="margin-right: 20px; gap: 5px;">
                                            <button type="submit" class="btn btn-primary">Save</button>
                                            <button type="button" class="btn btn-secondary" @click="handleCancel">Cancel</button>
                                        </div>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </AdminLayout>
</template>

<style scoped>
canvas {
    height: 400px !important;
}
</style>
