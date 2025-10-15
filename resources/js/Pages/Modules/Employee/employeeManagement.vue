<script setup>
import AdminLayout from '@/Layouts/Admin/AdminLayout.vue';
import DataTable from '@/Components/Admin/DataTable.vue';
import { Head } from "@inertiajs/vue3";
import { onMounted } from 'vue';

// Define product table columns
const employee_table_columns = [
    { field: 'etf_no', title: 'ETF NO', isUnique: true }, // Use this as primary
    { field: 'first_name', title: 'First Name' },
    { field: 'last_name', title: 'Last Name' },
    { field: 'position', title: 'Position' },
    { field: 'phone_number', title: 'Phone Number' },
    { field: 'address', title: 'Address' },
    { field: 'nic', title: 'NIC' },
    { field: 'birthday', title: 'Birthday' },
    { field: 'status', title: 'Status' },
    { field: 'actions', title: 'Actions', cellRenderer: false, width: '50px' },
];
onMounted(() => {

});
</script>

<template>
    <AdminLayout>

        <Head title="employee-Management" />

        <!-- Dashboard Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4 class="m-0">EMPLOYEE</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a :href="route('admin.dashboard.login')">Dashboard</a></li>
                            <li class="breadcrumb-item active">Employee</li>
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
                        <a :href="route('employee.report')"><button class="btn btn-primary mr-2">Export Employee</button></a>
                        <!-- <button class="btn btn-primary mr-2">Import Employee</button> -->
                        <a :href="route('employee.create')"><button class="btn btn-primary mr-2">Create Employee</button></a>
                    </div>
                </div>
                <!-- DataTable Row -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card card-default">
                            <div class="card-body" style="padding: 0px;">
                                <DataTable
                                    title="EMPLOYEE TABLE"
                                    fetch_url="/api/employee"
                                    :columns="employee_table_columns"
                                    table_icon='<i class="nav-icon fas fa-archive" style="font-size: medium;"></i>'
                                    modal_title="Employee"
                                    edit_route_name = 'employee.edit'
                                    delete_route_name= 'employee.delete'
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

