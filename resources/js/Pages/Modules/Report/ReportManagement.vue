<script setup>
import AdminLayout from '@/Layouts/Admin/AdminLayout.vue';
import { Head, router } from "@inertiajs/vue3";
import { onMounted, ref, watch } from 'vue';
import { useToast } from 'vue-toastification'
import { store } from '../../../main';

const formRef = ref(null);
const toast = useToast();
const reportName = ref('');
const data = ref([]);
const from = ref('');
const to = ref('');
const lineNumber = ref('');
const styleNumber = ref('');
const etfNo = ref('');
const totalIncentive = ref('');

watch([reportName, from, to, lineNumber, styleNumber,etfNo], async ([newReport, newFrom, newTo, newLineNumber,newStyleNumber,newEtfNo]) => {
    if (!newReport) return;

    try {
        const response = await axios.post(route('report.show'), {
            from: newFrom || null,
            to: newTo || null,
            report_name: newReport,
            line_number: newLineNumber || null,
            style_number: newStyleNumber || null,
            etf_no: newEtfNo || null,
        });
        if(response.data?.lines){
            data.value = response.data.lines;
            totalIncentive.value = response.data.totalIncentive;
        }else{
            data.value = response.data;
        }
    } catch (error) {
        console.error(error);
        toast.error("Failed to fetch report data.");
    }
});

watch(reportName, async (newReport) => {
    from.value = '';
    to.value = '';
    lineNumber.value = '';
    styleNumber.value = '';
    etfNo.value = '';
});

// async function handleSubmit() {
//     const form = formRef.value;
//     if (form.checkValidity() === false) {
//         toast.error("Please fill out all required fields.");
//         form.classList.add('was-validated');
//         return;
//     }

//     try {
//         const response = await axios.post(route('report.generate'), {
//             from: from.value || null,
//             to: to.value || null,
//             report_name: reportName.value,
//             line_number: lineNumber.value || null,
//             style_number: styleNumber.value,
//             line_number: styleNumber.value,
//         });

//     } catch (error) {
//         console.error(error);
//         toast.error("Failed to fetch report data.");
//     }
// }

</script>
<template>
    <AdminLayout>

        <Head title="Create - DAILY WORKER" />

        <!-- Dashboard Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4 class="m-0">GENERATE REPORTS</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a :href="route('admin.dashboard.login')">Dashboard</a></li>
                            <li class="breadcrumb-item active">Generate Reports</li>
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
                                            <label for="Warehouse" class="form-label">Report name:</label>
                                            <select v-model="reportName" class="form-control" required>
                                                <option value="" selected="" disabled="">Select Report name</option>
                                                <option value="lines" selected="">Lines</option>
                                                <option value="styles" selected="">Styles</option>
                                                <option value="working_line" selected="">Working Line</option>
                                                <option value="progress" selected="">Daily Style Progress</option>
                                                <option value="efficiency" selected="">Incentive Report</option>
                                                <option value="packing" selected="">Packing</option>
                                                <option value="cutting" selected="">Cutting Numbering</option>
                                                <option value="cutting_layering" selected="">Cutting Layering</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="Warehouse" class="form-label">Date(From) :</label>
                                            <input type="date" class="form-control" name="date" id="date" v-model="from"
                                                placeholder="Date">
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="Warehouse" class="form-label">Date(To) :</label>
                                            <input type="date" class="form-control" name="date" id="date" v-model="to"
                                                placeholder="Date">
                                        </div>
                                        <div class="col-md-6 mb-3"  v-if="reportName === 'lines' || reportName === 'progress' || reportName === 'efficiency'">
                                            <label for="Warehouse" class="form-label">Line Number :</label>
                                            <input type="text" class="form-control" id="lineNumber" v-model="lineNumber"
                                                placeholder="Line Number" />
                                        </div>
                                        <div class="col-md-6 mb-3" v-if="reportName == 'progress' || reportName === 'efficiency' || reportName === 'styles'">
                                            <label for="Warehouse" class="form-label">Style Number :</label>
                                            <input type="text" class="form-control" id="styleNumber" v-model="styleNumber"
                                                placeholder="Style Number" />
                                        </div>
                                        <div class="col-md-6 mb-3" v-if="reportName == 'working_line' || reportName === 'efficiency'">
                                            <label for="Warehouse" class="form-label">ETF Number :</label>
                                            <input type="text" class="form-control" id="etfNo" v-model="etfNo"
                                                placeholder="ETF Number" />
                                        </div>
                                        <div class="col-md-6 mb-3" v-if="reportName == 'efficiency'">
                                            <label for="totalIncentive" class="form-label">Total Incentive :</label>
                                            <input type="text" class="form-control" id="etfNo" v-model="totalIncentive"
                                                placeholder="Total Incentive" disabled/>
                                        </div>
                                        <div class="col-md-12 mb-3 ">
                                            <div class="col-12">
                                                <div class="card-body" style="padding: 0px">
                                                    <div style="max-height: 300px; overflow-y: auto;">
                                                        <table class="table table-bordered mt-3"
                                                            v-if="reportName == 'lines'">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Line Number</th>
                                                                    <th>Number of Employees</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(p, index) in data" :key="index">
                                                                    <td>{{ index + 1 }}</td>
                                                                    <td>{{ p.line_number }}</td>
                                                                    <td>{{ p.number_of_machine }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table class="table table-bordered mt-3"
                                                            v-if="reportName == 'styles'">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Style number</th>
                                                                    <th>Style Name</th>
                                                                    <th>Customer</th>
                                                                    <th>Target date</th>
                                                                    <th>Total Quantity</th>
                                                                    <th>Complete Quantity</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(p, index) in data" :key="index">
                                                                    <td>{{ index + 1 }}</td>
                                                                    <td>{{ p.style_number }}</td>
                                                                    <td>{{ p.name }}</td>
                                                                    <td>{{ p.customer }}</td>
                                                                    <td>{{ p.target_date }}</td>
                                                                    <td>{{ p.total_quantity }}</td>
                                                                    <td>{{ p.complete_quantity }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table class="table table-bordered mt-3"
                                                            v-if="reportName == 'working_line'">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Line number</th>
                                                                    <th>Number Of Machine</th>
                                                                    <th>Date</th>
                                                                    <th>Supervisor</th>
                                                                    <th>workers</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(p, index) in data" :key="index">
                                                                    <td>{{ index + 1 }}</td>
                                                                    <td>{{ p.line.line_number }}</td>
                                                                    <td>{{ p.line.number_of_machine }}</td>
                                                                    <td>{{ p.date }}</td>
                                                                    <td>{{ p.employee.etf_no }}</td>
                                                                    <td><span v-for="w in p.workers" :key="w.id">{{
                                                                            w.employee.etf_no}} ,</span></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table class="table table-bordered mt-3"
                                                            v-if="reportName == 'progress'">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Date</th>
                                                                    <th>Line Number</th>
                                                                    <th>Style Number</th>
                                                                    <th>Today Quantity</th>
                                                                    <th>Today Efficiency %</th>
                                                                    <th>SMV (min)</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(p, index) in data" :key="index">
                                                                    <td>{{ index + 1 }}</td>
                                                                    <td>{{ p.date }}</td>
                                                                    <td>{{ p.line.line_number }}</td>
                                                                    <td>{{ p.style.style_number }}</td>
                                                                    <td>{{ p.today_quantity }}</td>
                                                                    <td>{{ p.today_efficiency }}</td>
                                                                    <td>{{ p.smv }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table class="table table-bordered mt-3"
                                                            v-if="reportName == 'efficiency'">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Date</th>
                                                                    <th>ETF</th>
                                                                    <th>Line Number</th>
                                                                    <th>Style Number</th>
                                                                    <th>Efficiency %</th>
                                                                    <th>Incentive</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(p, index) in data" :key="index">
                                                                    <td>{{ index + 1 }}</td>
                                                                    <td>{{ p.date }}</td>
                                                                    <td>{{ p.etf_no }}</td>
                                                                    <td>{{ p.line.line_number }}</td>
                                                                    <td>{{ p.style.style_number }}</td>
                                                                    <td>{{ p.day_efficiency }}</td>
                                                                    <td>Rs .{{ p.amount }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table class="table table-bordered mt-3"
                                                            v-if="reportName == 'packing'">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Date</th>
                                                                    <th>Quantity</th>
                                                                    <th>Incentive</th>
                                                                    <th>Employees</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(p, index) in data" :key="index">
                                                                    <td>{{ index + 1 }}</td>
                                                                    <td>{{ p.date }}</td>
                                                                    <td>{{ p.quantity }}</td>
                                                                    <td>{{ p.incentive }}</td>
                                                                    <td><span v-for="w in p.packing_employees"
                                                                            :key="w.id">{{ w.etf_no }} ,</span></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table class="table table-bordered mt-3"
                                                            v-if="reportName == 'cutting'">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Date</th>
                                                                    <th>ETF NO</th>
                                                                    <th>Cutting Quantity</th>
                                                                    <th>Incentive</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(p, index) in data" :key="index">
                                                                    <td>{{ index + 1 }}</td>
                                                                    <td>{{ p.date }}</td>
                                                                    <td>{{ p.etf_no }}</td>
                                                                    <td>{{ p.quantity }}</td>
                                                                    <td>{{ p.incentive }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table class="table table-bordered mt-3"
                                                            v-if="reportName == 'cutting_layering'">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Date</th>
                                                                    <th>ETF NO</th>
                                                                    <th>Cutting Quantity</th>
                                                                    <th>Layer Type</th>
                                                                    <th>Incentive</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(p, index) in data" :key="index">
                                                                    <td>{{ index + 1 }}</td>
                                                                    <td>{{ p.date }}</td>
                                                                    <td>{{ p.etf_no }}</td>
                                                                    <td>{{ p.quantity }}</td>
                                                                    <td>{{ p.type }}</td>
                                                                    <td>{{ p.incentive }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="button d-flex justify-content-end"
                                                style="margin-right: 20px; gap: 5px;">
                                                <a :href="route('report.generate', { from: from, to: to, report_name: reportName, lineNumber: lineNumber, styleNumber: styleNumber, etfNo,etfNo })"
                                                    class="btn btn-primary">
                                                    Export Report
                                                </a>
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
