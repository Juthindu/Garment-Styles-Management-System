<script setup>
import AdminLayout from '@/Layouts/Admin/AdminLayout.vue';
import { Head, router } from "@inertiajs/vue3";
import { onMounted, ref, computed, watch } from 'vue';
import { useToast } from 'vue-toastification'
import { fetchAllData, fetchData, store , searchEmployee} from '../../../main';

const props = defineProps({
    data: Object,
    dataLine: Object,
    machineWorkers: Array
});

const formRef = ref(null);
const toast = useToast();
const lines = ref('');
const employees = ref('');
const supervisors = ref('');
const machineWorkers = ref(props.machineWorkers ? props.machineWorkers : null);
const id = ref(props.dataLine.id ? props.dataLine.id : null);
const date = ref(props.dataLine.date ? props.dataLine.date : null);
const line_number = ref(props.dataLine.line_id ? props.dataLine.line_id : null);
const supervisor_id = ref(props.dataLine.employee_id ? props.dataLine.employee_id : null);
const search = ref("");
const filteredEmployees  = ref([]);
const selectedEmployee = ref([]);


const addEmployeeToTable = (emp) => {
    const exists = selectedEmployee.value.find(e => e.id === emp.id);
    if (!exists) {
        selectedEmployee.value.push({
            ...emp,
            id: emp.id
        });
    }
    search.value = '';
};

const removeEmployeeFromTable = (etfNo) => {
    selectedEmployee.value = selectedEmployee.value.filter(
        (emp) => emp.id !== etfNo
    );
};

watch(search, async (newValue) => {
    if (!newValue) {
        filteredEmployees.value = [];
        return;
    }
    try {
        const response = await searchEmployee(route('workers.search', { search: newValue }));
        filteredEmployees.value = response;
        console.log(response);
    } catch (e) {
        console.error('search failed:', e);
        filteredEmployees.value = [];
    }
});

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
    formData.append('line_id', line_number.value);
    formData.append('employee_id', supervisor_id.value);
    selectedEmployee.value.forEach((emp, index) => {
        formData.append(`employees[${index}]`, emp.id);
    });

    store('dailyWorkers.update', formData);
}

function handleCancel() {
    router.visit(route('dailyWorkers.management'));
}

onMounted(async () => {
    fetchAllData('/api/admin/line/all', lines);
    fetchData('/api/admin/employee/employee-search', employees);
    fetchAllData('/api/admin/employee/supervisors', supervisors);

    if (props.data && Array.isArray(props.data)) {
        selectedEmployee.value = props.data.map(emp => {
            const fullEmp = machineWorkers.value.find(e => e.id === emp.employee_id);
            return fullEmp
                ? fullEmp
                : { id: emp.employee_id, etf_no: emp.etf_no || '', first_name: '', last_name: '' };
        });
    }
});
</script>
<template>
    <AdminLayout>

        <Head title="Edit - DAILY WORKER" />

        <!-- Dashboard Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4 class="m-0">EDIT DAILY WORKERS</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a :href="route('admin.dashboard.login')">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a :href="route('dailyWorkers.management')">Daily Worker
                                    Management</a> </li>
                            <li class="breadcrumb-item active">Edit Daily Worker</li>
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
                                        <div class="col-md-3 mb-3">
                                            <label for="Warehouse" class="form-label">Date :</label>
                                            <input type="date" class="form-control" name="date" id="date" v-model="date"
                                                placeholder="Date" required>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="Warehouse" class="form-label">Line Number:</label>
                                            <select v-model="line_number" class="form-control" required>
                                                <option value="" selected="" disabled="">Select Line</option>
                                                <option v-for="line in lines" :key="line.id" :value="line.id">{{
                                                    line.line_number }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="Warehouse" class="form-label">Supervisor:</label>
                                            <select v-model="supervisor_id" class="form-control" required>
                                                <option value="" selected="" disabled="">Select Supervisor</option>
                                                <option v-for="sup in supervisors" :key="sup.id" :value="sup.id">{{
                                                    sup.etf_no }} - {{ sup.first_name }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="form-label">Employee</label>
                                            <div class="input-group mb-3">
                                                <input class="form-control" type="text" placeholder="Search Employee..."
                                                    aria-label="default input example" v-model="search"
                                                    id="search-input">
                                            </div>
                                            <div v-if="search && filteredEmployees.length > 0" class="search-result" id="search_result">
                                                <ol class="product-list">
                                                <li 
                                                    v-for="(emp, index) in filteredEmployees" 
                                                    :key="index"
                                                    @click="addEmployeeToTable(emp)" 
                                                    style="cursor: pointer"
                                                >
                                                    {{ emp.etf_no }} - {{ emp.first_name }}
                                                </li>
                                                </ol>
                                            </div>
                                            <div v-else-if="search && filteredEmployees.length === 0" class="search-result">
                                                <p>No Employee found...</p>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3 ">
                                            <div class="col-12">
                                                <div class="card-body" style="padding: 0px">
                                                    <table class="table table-bordered mt-3">
                                                        <thead>
                                                            <tr>
                                                                <th>ETF No</th>
                                                                <th>First Name</th>
                                                                <th>Last Name</th>
                                                                <th>Position</th>
                                                                <th>NIC</th>
                                                                <th>Phone Number</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="p in selectedEmployee" :key="p.id">
                                                                <td>{{p.etf_no }}</td>
                                                                <td>{{ p.first_name }}</td>
                                                                <td>{{ p.last_name }}</td>
                                                                <td>{{ p.position }}</td>
                                                                <td>{{ p.nic }}</td>
                                                                <td>{{ p.phone_number }}</td>                                                     
                                                                <td class="text-center align-content-center">
                                                                    <a @click="removeEmployeeFromTable(p.id)"
                                                                        style="cursor: pointer; color: #E50046 ;" class="">
                                                                        <i class="fa fa-times-circle" aria-hidden="true"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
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
