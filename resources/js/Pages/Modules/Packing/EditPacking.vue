<script setup>
import AdminLayout from '@/Layouts/Admin/AdminLayout.vue';
import { Head, router } from "@inertiajs/vue3";
import { onMounted, ref,computed} from 'vue';
import { useToast } from 'vue-toastification'
import { fetchAllData, update } from '../../../main';
const props = defineProps({
    data:Object,
    
});
console.log("bbb",props.data);

const formRef = ref(null);
const toast = useToast();
const id = ref(props.data.id? props.data.id: null);
const date = ref(props.data.date? props.data.date: null);
const quantity = ref(props.data.quantity? props.data.quantity: null);
const search = ref("");
const machineWorkers = ref([]);
const selectedEmployee = ref([]);

const addPackageToTable = (emp) => {
  const exists = selectedEmployee.value.find(e => e.etf_no === emp.etf_no);
  if (!exists) {
    selectedEmployee.value.push({
      ...emp,
      etf_no: emp.etf_no
    });
  }
  search.value = '';
};

const removePackageFromTable = (etfNo) => {
    selectedEmployee.value = selectedEmployee.value.filter(
        (emp) => emp.etf_no !== etfNo
    );
};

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
    formData.append('quantity', quantity.value);
    selectedEmployee.value.forEach((emp, index) => {
    formData.append(`employees[${index}]`, emp.etf_no);
    });
    update('packing.update', formData);
}

function handleCancel() {
    router.visit(route('packing.management'));
}

const filteredPackage = computed(() => {
  if (!search.value) return [];
  return machineWorkers.value.filter(emp =>
    emp.etf_no.toLowerCase().includes(search.value.toLowerCase()) ||
    emp.first_name.toLowerCase().includes(search.value.toLowerCase()) ||
    emp.last_name.toLowerCase().includes(search.value.toLowerCase())    
  );
});

onMounted(async () => {
    await fetchAllData('/api/admin/employee/machineWorkers', machineWorkers);

    if (props.data.packing_employees && Array.isArray(props.data.packing_employees)) {
        selectedEmployee.value = props.data.packing_employees.map(emp => {
            const fullEmp = machineWorkers.value.find(e => e.etf_no === emp.etf_no);
            return fullEmp
                ? fullEmp
                : { etf_no: emp.etf_no };
        });
    }
});

</script>
<template>
    <AdminLayout>

        <Head title="Edit - PACKING" />

        <!-- Dashboard Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4 class="m-0">EDIT PACKING</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a :href="route('admin.dashboard.login')">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a :href="route('packing.management')"> Package Management</a> </li>
                            <li class="breadcrumb-item active">Edit Package</li>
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
                                                    <label for="Warehouse" class="form-label">Quantity :</label>
                                                    <input type="text" class="form-control" name="quantity" id="date" v-model="quantity" placeholder="Enter Packing Quantity" required>
                                        </div>                                        
                                        <div class="col-md-12 mb-3">
                                            <label for="form-label">Employee</label>
                                            <div class="input-group mb-3">
                                                <input class="form-control" type="text" placeholder="Search Employee..."
                                                    aria-label="default input example" v-model="search"
                                                    id="search-input">
                                            </div>
                                            <div v-if="search && filteredPackage.length > 0" class="search-result" id="search_result">
                                                <ol class="product-list">
                                                <li 
                                                    v-for="(emp, index) in filteredPackage" 
                                                    :key="index"
                                                    @click="addPackageToTable(emp)" 
                                                    style="cursor: pointer"
                                                >
                                                    {{ emp.etf_no }} - {{ emp.first_name }}
                                                </li>
                                                </ol>
                                            </div>
                                            <div v-else-if="search && filteredPackage.length === 0" class="search-result">
                                                <p>No products found...</p>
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
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="p in selectedEmployee" :key="p.etf_no">
                                                                <td>{{p.etf_no }}</td>
                                                                <td>{{ p.first_name }}</td>
                                                                <td>{{ p.last_name }}</td>
                                                                <td>{{ p.position }}</td>
                                                                <td>{{ p.nic }}</td>
                                                                <td>{{ p.phone_number }}</td>                                                     
                                                                <td class="text-center align-content-center">
                                                                    <a @click="removePackageFromTable(p.etf_no)"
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
