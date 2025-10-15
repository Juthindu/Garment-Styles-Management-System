<script setup>
import AdminLayout from '@/Layouts/Admin/AdminLayout.vue';
import DataTable from '@/Components/Admin/DataTable.vue';
import { Head } from "@inertiajs/vue3";
import { onMounted, ref } from 'vue';

const props = defineProps({
    data:Object
});

// Define product table columns
const efficiency_table_columns = [
    { field: 'date', title: 'Date' },
    { field: 'etf_no', title: 'ETF ' },
    { field: 'line.line_number', title: 'Line Number' },
    { field: 'style.style_number', title: 'Style Number' },
    { field: 'day_efficiency', title: ' Efficiency %' },
    { field: 'amount', title: 'Amount' },
];
onMounted(() => {

});

</script>

<template>
    <AdminLayout>

        <Head title="Efficiency-Management" />

        <!-- Dashboard Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4 class="m-0">EFFICIENCY</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a :href="route('admin.dashboard.login')">Dashboard</a></li>
                            <li class="breadcrumb-item active">Efficiency</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <!-- <a :href="route('efficiency.export')"><button class="btn btn-primary mr-2">Export Efficiency</button></a> -->
                        <!-- <button class="btn btn-primary mr-2">Import Efficiency</button> -->
                        <!-- <a :href="route('efficiency.create')"><button class="btn btn-primary mr-2">Create Efficiency</button></a> -->
                    </div>
                </div>
                <!-- DataTable Row -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card card-default">
                            <div class="card-body" style="padding: 0px;">
                                <DataTable
                                    title="EFFICIENCY TABLE"
                                    fetch_url="/api/efficiency"
                                    :columns="efficiency_table_columns"
                                    table_icon='<i class="nav-icon fas fa-archive" style="font-size: medium;"></i>'
                                    modal_title="Efficiency"
                                    edit_route_name = 'efficiency.edit'
                                    delete_route_name= 'efficiency.delete'
                                    :action="false"
                                    :date_filter="true"
                                    :etf_filter= "true"
                                    :style_filter="true"
                                />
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

