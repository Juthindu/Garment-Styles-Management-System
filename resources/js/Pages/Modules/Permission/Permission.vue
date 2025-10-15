<script setup>
import AdminLayout from '@/Layouts/Admin/AdminLayout.vue';
import DataTable from '@/Components/Admin/DataTable.vue';
import { Head } from "@inertiajs/vue3";
import { onMounted, ref, computed,watch } from 'vue';
import { useToast } from 'vue-toastification'
import { store } from '../../../main';

const roles = ref([]);
const toast = useToast();
const permissions = ref([]);
const selectedPermissions = ref({});
const selectedRole = ref(null);

const formData = ref({
    selectedPermissions: [],
});

const fetchRoles = async () => {
    try {
        const response = await axios.get('/api/all/roles');
        roles.value = response.data;
    } catch (error) {
        console.error('Error fetching roles:', error);
    }
};

const isSuperAdmin = computed(() => {
    const role = roles.value.find((r) => r.id === selectedRole.value);
    return role?.name.toLowerCase() === 'super admin';
});

watch(selectedRole, (newRole) => {
    if (newRole) {
        fetchPermissions(newRole);
    }
});

const fetchRolePermissions = async (roleId) => {
    try {
        const response = await axios.get(`/roles/${roleId}/permissions`);
        const rolePermissions = response.data;

        selectedPermissions.value = {};

        permissions.value.forEach((perm) => {
            selectedPermissions.value[perm.id] = rolePermissions.includes(perm.name);
        });

    } catch (error) {
        toast.error('Failed to fetch role permissions.');
    }
};

const fetchPermissions = async (newRole) => {
    try {
        const response = await axios.get('/permissions');
        permissions.value = response.data;
        fetchRolePermissions(newRole);
    } catch (error) {
        console.error('Error fetching permissions:', error);
    }
};

const savePermissions = async () => {
    if (!selectedRole.value) {
        toast.error('No role selected.');
        return;
    }

    const selectedPermissionNames = permissions.value
        .filter(perm => selectedPermissions.value[perm.id])
        .map(perm => perm.name); 

    if (selectedPermissionNames.length === 0) {
        toast.warning("No permissions selected!");
        return;
    }

    const payload = {
        permissions: selectedPermissionNames
    };

    const roleId = selectedRole.value;

    try {
        const response = await axios.put(`/roles/${roleId}/give-permission`, payload);
        console.log('Permissions saved:', response);
        toast.success('Permissions successfully assigned to the role!');
    } catch (error) {
        console.error('Error saving permissions:', error);
        toast.error(error.response?.data?.message || 'Failed to assign permissions.');
    }
};

onMounted(() => {
    fetchRoles();
});

</script>
<template>
    <AdminLayout>
        <Head title="Permission" />
        <!-- Page Header -->
         <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4 class="m-0">ROLE PERMISSIONS MANAGEMENT</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a :href="route('admin.dashboard.login')">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a href="#">Permissions Management</a></li>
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
                                            <label for="">Role Name :</label>
                                            <select class="form-control" v-model="selectedRole">
                                                <option value="" disabled selected>Select Role</option>
                                                <option v-for="role in roles" :key="role.id" :value="role.id">
                                                    {{ role.name }}
                                                </option>
                                            </select>                                                  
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

        <!-- Permissions Table -->
        <section class="content">
            <div class="container-fluid">
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title text-bold"><i class="fas fa-solid fa-layer-group mr-2"></i>Set Permissions</h3>
                            </div>
                            <div class="card-body">
                                <div class="row d-flex">
                                    <div class="row d-flex">
                                        <div class="col-md-6 col-sm-12 mb-3" v-for="permission in permissions"
                                            :key="permission.id">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" type="checkbox"
                                                    :id="'permission' + permission.id"
                                                    v-model="selectedPermissions[permission.id]"
                                                    :disabled="permission.is_active === 0" />
                                                <label :for="'permission' + permission.id" class="custom-control-label">
                                                    {{ permission.name }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="button d-flex justify-content-end" style="margin-right: 20px; gap: 5px;">
                                            <button type="submit" class="btn btn-primary mt-2 me-3 mb-2 justify-content-end align-items-end"
                                            style="width: 100px;" @click.prevent="savePermissions" :disabled="isSuperAdmin">Save
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>        
    </AdminLayout>
</template>
