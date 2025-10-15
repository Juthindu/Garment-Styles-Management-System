<script setup>
import AdminLayout from '@/Layouts/Admin/AdminLayout.vue';
import { Head, router } from "@inertiajs/vue3";
import { onMounted, ref, watch} from 'vue';
import { useToast } from 'vue-toastification'
import { fetchAllData, store } from '../../../main';

const toast = useToast();
const date = ref('');
const line_number = ref('');
const style_number = ref('');
const today_quantity = ref(0);
const today_efficiency = ref(0);
const lines = ref([]);
const styles = ref([]);
const formRef = ref(null);
const smv = ref('');

async function handleSubmit() {
    const form = formRef.value;
    if (form.checkValidity() === false) {
        toast.error("Please fill out all required fields.");
        form.classList.add('was-validated');
        return;
    }
    const formData = new FormData();
    formData.append('date', date.value);
    formData.append('line_id', line_number.value);
    formData.append('style_id', style_number.value);
    formData.append('today_quantity', today_quantity.value);
    formData.append('today_efficiency', today_efficiency.value);
    formData.append('smv', smv.value);

    store('workingLine.store', formData);
}

function handleCancel() {
    router.visit(route('workingLine.management'));
}

watch(date, async (newDate) => {
    if (!newDate) return;

    try {
        const response = await axios.post(route('style.progress'), {
            date: newDate,
        });

        lines.value = response.data;
    } catch (error) {
        console.error(error);
        toast.error("Failed to fetch report data.");
    }
});


onMounted(() => {
    // fetchAllData('/api/admin/line/all', lines);
    fetchAllData('/api/admin/style/all', styles);
});

</script>
<template>
    <AdminLayout>

        <Head title="Create-DAILY STYLE" />

        <!-- Dashboard Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4 class="m-0">MAKE DAILY STYLE PROGRESS</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a :href="route('admin.dashboard.login')">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a :href="route('workingLine.management')">Daily Style Management</a> </li>
                            <li class="breadcrumb-item active">Make Daily Style Progress</li>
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
                                                        v-model="line_number" required="">
                                                        <option value="" selected="" disabled="">Select Line</option>
                                                        <option v-for="line in lines" :key="line.line.id"
                                                            :value="line.line.id">{{ line.line.line_number }}</option>
                                                    </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">Style Number:</label>
                                                    <select class="custom-select d-block " id="productDepartment"
                                                        v-model="style_number" required="">
                                                        <option value="" selected="" disabled="">Select Style</option>
                                                        <option v-for="style in styles" :key="style.id"
                                                            :value="style.id">{{ style.style_number }}</option>
                                                    </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                                    <label for="Warehouse" class="form-label">SMV (min):</label>
                                                    <input type="text" class="form-control" name="smv" id="smv" v-model="smv" placeholder="SMV" required>
                                        </div>
                                        <div class="col-md-6 mb-3 d-none">
                                                    <label for="Warehouse" class="form-label">Today Complete Quantity:</label>
                                                    <input type="number" class="form-control" name="today_quantity" id="today_quantity" v-model="today_quantity" placeholder="Today Quantity" >
                                        </div>                  
                                        <div class="col-md-6 mb-3 d-none">
                                                    <label for="Warehouse" class="form-label">Today Efficiency:</label>
                                                    <div class="input-group">
                                                        <input type="text"class="form-control"id="today_efficiency":value="today_efficiency"readonly/>
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                    <small class="text-muted">Auto-calculated from quantity inputs</small>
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
