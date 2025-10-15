<script setup>
import AdminLayout from '@/Layouts/Admin/AdminLayout.vue';
import DataTable from '@/Components/Admin/DataTable.vue';
import { Head } from "@inertiajs/vue3";
import { onMounted, ref } from 'vue';

const cuttingLayering_table_columns = [
    { field: 'date', title: 'Date' },
    { field: 'etf_no', title: 'ETF NO' },
    { field: 'quantity', title: 'Cutting Quantity' },
    { field: 'type', title: 'Layer Type' },
    { field: 'incentive', title: 'Incentive' },    
    { field: 'actions', title: 'Actions', cellRenderer: false, width: '50px' },
];

onMounted(() => {

});

</script>

<template>
    <AdminLayout>

        <Head title="Cutting Layering Management" />

        <!-- Dashboard Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4 class="m-0">CUTTING LAYERING</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a :href="route('admin.dashboard.login')">Dashboard</a></li>
                            <li class="breadcrumb-item active">Cutting Layering </li>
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
                        <!-- <button class="btn btn-primary mr-2">Export Cutting Numbering</button> -->
                        <!-- <button class="btn btn-primary mr-2">Import Cutting Numbering</button> -->
                        <a :href="route('cutting.layering.create')"><button class="btn btn-primary mr-2">Create Cutting Layering</button></a>
                    </div>
                </div>
                <!-- DataTable Row -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card card-default">
                            <div class="card-body" style="padding: 0px;">
                                <DataTable
                                    title="CUTTING LAYERING TABLE"
                                    fetch_url="/api/cuttingLayering"
                                    :columns="cuttingLayering_table_columns"
                                    table_icon='<i class="nav-icon fas fa-archive" style="font-size: medium;"></i>'
                                    modal_title="Cutting Layer"
                                    edit_route_name = 'cutting.layering.edit'
                                    delete_route_name= 'cutting.layering.delete'
                                    use_view_modal="true"                               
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

