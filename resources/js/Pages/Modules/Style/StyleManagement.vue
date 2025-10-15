<script setup>
import AdminLayout from '@/Layouts/Admin/AdminLayout.vue';
import DataTable from '@/Components/Admin/DataTable.vue';
import { Head } from "@inertiajs/vue3";
import { onMounted, ref } from 'vue';
// Define product table columns
const style_table_columns = [
    { field: 'style_number', title: 'Style Number' },
    { field: 'name', title: 'Name' },
    { field: 'customer', title: 'Customer' },
    { field: 'start_date', title: 'Start Date' },
    { field: 'target_date', title: 'Target Date' },
    { field: 'total_quantity', title: 'Total Quantity' },
    { field: 'complete_quantity', title: 'Complete Quantity' },
    { field: 'description', title: 'Description' },
    { field: 'status', title: 'Status' },
    { field: 'actions', title: 'Actions', cellRenderer: false, width: '50px' },
];


onMounted(() => {

});
</script>

<template>
    <AdminLayout>

        <Head title="Style-Management" />

        <!-- Dashboard Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4 class="m-0">STYLE</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a :href="route('admin.dashboard.login')">Dashboard</a></li>
                            <li class="breadcrumb-item active">Style</li>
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
                        <button class="btn btn-primary mr-2">Export Style</button>
                        <button class="btn btn-primary mr-2">Import Style</button>
                        <a :href="route('style.create')"><button class="btn btn-primary mr-2">Create Style</button></a>
                    </div>
                </div>
                <!-- DataTable Row -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card card-default">
                            <div class="card-body" style="padding: 0px;">
                                <DataTable
                                    title="STYLE TABLE"
                                    fetch_url="/api/style"
                                    :columns="style_table_columns"
                                    table_icon='<i class="nav-icon fas fa-archive" style="font-size: medium;"></i>'
                                    modal_title="Style"
                                    edit_route_name = 'style.edit'
                                    delete_route_name= 'style.delete'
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

