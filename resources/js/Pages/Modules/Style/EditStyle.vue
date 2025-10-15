<script setup>
import AdminLayout from '@/Layouts/Admin/AdminLayout.vue';
import { Head, router } from "@inertiajs/vue3";
import { onMounted, ref, watch } from 'vue';
import { useToast } from 'vue-toastification'
import { update } from '../../../main';

const props = defineProps({
    data:Object
});

const id = ref(props.data.id ? props.data.id : null);
const style_number = ref(props.data.style_number ? props.data.style_number : null);
const name = ref(props.data.name ? props.data.name : null);
const customer = ref(props.data.customer ? props.data.customer : null);
const target_date = ref(props.data.target_date ? props.data.target_date : null);
const start_date = ref(props.data.start_date ? props.data.start_date : null);
const total_quantity = ref(props.data.total_quantity ? props.data.total_quantity : null);
const description = ref(props.data.description ? props.data.description : null);
const status = ref(props.data.status ? props.data.status : null);
const formRef = ref(null);
const toast = useToast();

async function handleSubmit() {
    const form = formRef.value;
    if (form.checkValidity() === false) {
        toast.error("Please fill out all required fields.");
        form.classList.add('was-validated');
        return;
    }
    const formData = new FormData();
    formData.append('id', id.value);
    formData.append('style_number', style_number.value);
    formData.append('name', name.value);
    formData.append('customer', customer.value);
    formData.append('target_date', target_date.value);
    formData.append('start_date', start_date.value);
    formData.append('total_quantity', total_quantity.value);
    formData.append('description', description.value);
    formData.append('status', status.value);

    update('style.update', formData);
}

function handleCancel() {
    router.visit(route('style.management'));
}

onMounted(() => {

});

</script>
<template>
    <AdminLayout>

        <Head title="Edit-Style" />

        <!-- Dashboard Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4 class="m-0">EDIT STYLE</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a :href="route('admin.dashboard.login')">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a :href="route('style.management')">Style Management</a> </li>
                            <li class="breadcrumb-item active">Style Edit</li>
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
                                                    <label for="Warehouse" class="form-label">Style Number :</label>
                                                    <input type="text" class="form-control" name="style_number" id="style_number" v-model="style_number" placeholder="Style Number">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Name:</label>
                                                    <input type="text" class="form-control" name="name" id="name" v-model="name" placeholder="Name" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Buyer:</label>
                                                    <input type="text" class="form-control" name="customer" id="customer" v-model="customer" placeholder="Buyer" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Target Date:</label>
                                                    <input type="date" class="form-control" name="target_date" id="target_date" v-model="target_date" placeholder="Target Date" required>
                                        </div> 
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Start Date:</label>
                                                    <input type="date" class="form-control" name="start_date" id="start_date" v-model="start_date" placeholder="Start Date"required>
                                        </div>                                      
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Total Quantity:</label>
                                                    <input type="text" class="form-control" name="total_quantity" id="total_quantity" v-model="total_quantity" placeholder="Total Quantity" required>
                                        </div>                                                                              
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Status :</label>
                                                     <select class="form-control"name="status"id="status"v-model="status" required>
                                                        <option value="pending">Pending</option>
                                                        <option value="active">Active</option>
                                                        <option value="complete">Complete</option>
                                                    </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Description:</label>
                                                    <input type="textarea" class="form-control" name="description" id="description" v-model="description" placeholder="Description">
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
