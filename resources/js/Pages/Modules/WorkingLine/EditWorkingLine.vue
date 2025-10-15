<script setup>
import AdminLayout from '@/Layouts/Admin/AdminLayout.vue';
import { Head, router } from "@inertiajs/vue3";
import { ref, computed, watch, onBeforeMount} from 'vue';
import { useToast } from 'vue-toastification'
import { update, fetchData, fetchAllData } from '../../../main';

const props = defineProps({
    data:Object
});

const id = ref(props.data.id ? props.data.id : null);
const date = ref(props.data.date ? props.data.date : null);
const line_id = ref(props.data.line_id ? props.data.line_id : null);
const style_id = ref(props.data.style_id ? props.data.style_id: null);
const target_quantity = ref(props.data.target_quantity ? props.data.target_quantity : null);
const today_quantity = ref(props.data.today_quantity ? props.data.today_quantity : null);
const today_efficiency = ref(props.data.today_efficiency ? props.data.today_efficiency : null);
const smv = ref(props.data.smv ? props.data.smv : null);
const lines = ref([]);
const styles = ref([]);
const dailyWorkers =  ref([]);
const formRef = ref(null);
const toast = useToast();

const totalWorkerCount = computed(() => {
  if (!line_id.value || !date.value) return 0;

  const filtered = dailyWorkers.value.filter(worker =>
  
    worker.line_id === line_id.value &&
    worker.date === date.value
  );

  const uniqueEtfs = [...new Set(filtered.map(worker => worker.etf_no))];

  return uniqueEtfs.length;
});

const calculatedEfficiency = computed(() => {
    const today = Number(today_quantity.value);
    const totalSmv = Number(smv.value);
    const totalWorker = totalWorkerCount.value;

    const denominator = totalWorker * 550;
    if (!today || !totalSmv || !totalWorker || denominator === 0) return 0;

    const today_efficiency = ((today * totalSmv) / denominator )* 100;
    console.log("quantity",today);
    console.log("SMV",totalSmv);
    console.log("worker",totalWorker);
    console.log("efficiency",today_efficiency);
    console.log("Daily workers", dailyWorkers.value);
    return today_efficiency.toFixed(2); 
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
    formData.append('line_id', line_id.value);
    formData.append('style_id', style_id.value);
    formData.append('target_quantity', target_quantity.value);
    formData.append('today_quantity', today_quantity.value);
    formData.append('today_efficiency', today_efficiency.value);
    formData.append('smv', smv.value);

    update('workingLine.update', formData);
}

function handleCancel() {
    router.visit(route('workingLine.management'));
}

watch(calculatedEfficiency, (newVal) => {
        today_efficiency.value = newVal;        
    });  

onBeforeMount(() => {
    fetchAllData('/api/admin/line/all', lines);
    fetchAllData('/api/admin/style/all', styles);
    fetchData('/api/admin/dailyWorkers/all', dailyWorkers);
});

</script>

<template>
    <AdminLayout>

        <Head title="Edit-Daily Style" />

        <!-- Dashboard Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4 class="m-0">EDIT STYLE PROGRESS</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a :href="route('admin.dashboard.login')">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a :href="route('workingLine.management')">Daily Style Management</a> </li>
                            <li class="breadcrumb-item active">Daily Style Edit</li>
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
                                                    <label for="Warehouse" class="form-label">Line Number:</label>
                                                    <select class="custom-select d-block " id="productDepartment"
                                                        v-model="line_id" required="">
                                                        <option value="" selected="" disabled="">Select Line</option>
                                                        <option v-for="line in lines" :key="line.id"
                                                            :value="line.id">{{ line.line_number }} </option>
                                                    </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Style Number:</label>
                                                    <select class="custom-select d-block " id="productDepartment"
                                                        v-model="style_id" required="">
                                                        <option value="" selected="" disabled="">Select Style</option>
                                                        <option v-for="style in styles" :key="style.id"
                                                            :value="style.id">{{ style.style_number }}</option>
                                                    </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">SMV (min):</label>
                                                    <input type="text" class="form-control" name="smv" id="smv" v-model="smv" placeholder="SMV" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Today Quantity:</label>
                                                    <input type="text" class="form-control" name="today_quantity" id="today_quantity" v-model="today_quantity" placeholder="Today Quantity">
                                        </div>
                                       
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Today Efficiency:</label>
                                                    <input type="text" class="form-control" name="today_efficiency" id="today_efficiency" v-model="today_efficiency" placeholder="Today Efficiency" readonly>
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
