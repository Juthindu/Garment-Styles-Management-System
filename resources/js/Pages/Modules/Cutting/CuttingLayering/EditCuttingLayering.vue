<script setup>
import AdminLayout from '@/Layouts/Admin/AdminLayout.vue';
import { Head, router } from "@inertiajs/vue3";
import { onMounted, ref} from 'vue';
import { useToast } from 'vue-toastification'
import { fetchAllData, update } from '../../../../main';
const props = defineProps ({
    data:Object
   
}); 
console.log(props.data);

const toast = useToast();
const employees = ref('');

const id = ref(props.data.id? props.data.id:null);
const date = ref(props.data.date? props.data.date:null);
const employee_no = ref(props.data.etf_no? props.data.etf_no:null);
const quantity = ref(props.data.quantity? props.data.quantity:null);
const type = ref(props.data.type? props.data.type:null);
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
    formData.append('date', date.value);
    formData.append('etf_no', employee_no.value);
    formData.append('quantity', quantity.value);
    formData.append('type', type.value);

    update('cutting.layering.update', formData);
}

function handleCancel() {
    router.visit(route('cutting.layering.management'));
}

onMounted(() => {
    // fetchData('/api/admin/employee/employee-search', employees);
    fetchAllData('/api/admin/employee/machineWorkers', employees);
   
});

</script>
<template>
    <AdminLayout>

        <Head title="Edit - CUTTING LAYERING" />

        <!-- Dashboard Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4 class="m-0">EDIT CUTTING LAYERING</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a :href="route('admin.dashboard.login')">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a :href="route('cutting.layering.management')">Cutting Layering Management</a> </li>
                            <li class="breadcrumb-item active">Edit Cutting Layering</li>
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
                                                    <label for="Warehouse" class="form-label">Date :</label>
                                                    <input type="date" class="form-control" name="date" id="date" v-model="date" placeholder="Date" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Employee Number:</label>
                                                    <select class="custom-select d-block " id="productDepartment"
                                                        v-model="employee_no" required="">
                                                        <option value="" selected="" disabled="">Select Employee</option>
                                                        <option v-for="emp in employees" :key="emp.id"
                                                            :value="emp.etf_no">{{ emp.etf_no }}</option>
                                                    </select>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Cutting Layer Quantity:</label>
                                                    <input type="text" class="form-control" name="quantity" id="quantity" v-model="quantity" placeholder="Enter Quantity" required>
                                        </div>
                                           <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Layer Type:</label>
                                                    <select v-model="type" class="form-control" required>
                                                        <option value=""  selected="" disabled="">Select Type</option>
                                                        <option value="manual" selected="">Manual</option>
                                                        <option value="machine" selected="">Machine</option>
                                                    </select>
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
