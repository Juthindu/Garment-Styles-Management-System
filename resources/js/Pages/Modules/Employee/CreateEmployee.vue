<script setup>
import AdminLayout from '@/Layouts/Admin/AdminLayout.vue';
import { Head, router } from "@inertiajs/vue3";
import { onMounted, ref,computed } from 'vue';
import { useToast } from 'vue-toastification'
import { store, fetchAllData } from '../../../main';

const toast = useToast();
const etf_no = ref('');
const first_name = ref('');
const last_name = ref('');
const position = ref('');
const phone_number = ref('');
const address = ref('');
const nic = ref('');
const birthday = ref('');
const status = ref('');
const formRef = ref(null);

async function handleSubmit() {
    const form = formRef.value;
    if (form.checkValidity() === false) {
        toast.error("Please fill out all required fields.");
        form.classList.add('was-validated');
        return;
    }
    const formData = new FormData();
    formData.append('etf_no', etf_no.value);
    formData.append('first_name', first_name.value);
    formData.append('last_name', last_name.value);
    formData.append('position', position.value);
    formData.append('phone_number', phone_number.value);
    formData.append('address', address.value);
    formData.append('nic', nic.value);
    formData.append('birthday', birthday.value);
    formData.append('status', status.value);
    formData.append('email', email.value);

    store('employee.store', formData);
}

function handleCancel() {
    router.visit(route('employee.management'));
}

const roles = ref([]);
const filteredRoles = computed(() => roles.value.filter(role => role.name !== 'Super Admin'));
onMounted(() => {
    fetchAllData('/api/all/roles', roles);
});

</script>
<template>
    <AdminLayout>

        <Head title="Create-Employee" />

        <!-- Dashboard Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4 class="m-0">CREATE EMPLOYEE</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a :href="route('admin.dashboard.login')">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a :href="route('employee.management')">Employee
                                    Management</a></li>
                            <li class="breadcrumb-item active">Employee Create</li>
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
                                            <label for="Warehouse" class="form-label">ETF No :</label>
                                            <input type="text" class="form-control" name="etf_no" id="etf_no"
                                                v-model="etf_no" placeholder="ETF No" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="Warehouse" class="form-label">First Name:</label>
                                            <input type="text" class="form-control" name="firstName" id="firstName"
                                                v-model="first_name" placeholder="First Name" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="Warehouse" class="form-label">Last Name:</label>
                                            <input type="text" class="form-control" name="lastName" id="lastName"
                                                v-model="last_name" placeholder="Last Name" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="Warehouse" class="form-label">Position :</label>
                                            <select class="custom-select d-block " id="productDepartment"
                                                v-model="position" required="">
                                                <option value="" selected="" disabled="">Select Position</option>
                                                <option v-for="role in filteredRoles" :key="role.id" :value="role.name">
                                                    {{ role.name }}
                                                </option>>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="Customer" class="form-label">Phone Number:</label>
                                            <input type="number" class="form-control" name="number" id="number"
                                                v-model="phone_number" placeholder="Phone Number" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="Address" class="form-label">Address:</label>
                                            <input type="text" class="form-control" name="address" id="address"
                                                v-model="address" placeholder="Enter Address" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="Address" class="form-label">NIC:</label>
                                            <input type="text" class="form-control" name="nic" id="nic" v-model="nic"
                                                placeholder="Enter NIC" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">Email:</label>
                                            <input type="email" class="form-control" name="email" id="email"
                                                v-model="email" placeholder="Enter Email">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="Address" class="form-label">Birthday:</label>
                                            <input type="date" class="form-control" name="birthday" id="birthday"
                                                v-model="birthday" placeholder="Enter Birthday" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="Warehouse" class="form-label">Status :</label>
                                            <select class="form-control" name="status" id="status" v-model="status"
                                                required>
                                                <option value="" selected="" disabled="">Select Status</option>
                                                <option value="Permanent">Permanent</option>
                                                <option value="Temporary">Temporary</option>
                                            </select>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="button d-flex justify-content-end"
                                                style="margin-right: 20px; gap: 5px;">
                                                <button type="submit" class="btn btn-primary">Save</button>
                                                <button type="button" class="btn btn-secondary"
                                                    @click="handleCancel">Cancel</button>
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
