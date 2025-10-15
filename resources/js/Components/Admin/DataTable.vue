<script setup lang="ts">
import { ref, watch, onMounted } from 'vue';
import Vue3Datatable from '@bhplugin/vue3-datatable';
import '@bhplugin/vue3-datatable/dist/style.css';
import $ from 'jquery';
import { useToast } from 'vue-toastification'
import axios from 'axios';

const toast = useToast();
const emit = defineEmits(['edit-item']);//new change
const props = withDefaults(
  defineProps<{
    title: string;
    fetch_url: string;
    columns: Array<any>;
    table_icon: string;
    modal_title: string;
    edit_route_name: string;
    delete_route_name: string;
    row_action_route_name?: string;
    row_action_button_text?: string;
    view_route_name?: string;
    use_view_modal?: boolean;
    view_button_text?: string;
    edit_modal?: boolean;
    action?: boolean;
    date_filter?: boolean;
    etf_filter?: boolean;
    style_filter?: boolean;
  }>(),
  {
    action: true 
  }
);

const products = ref([]);
const total = ref(0);
const page = ref(1);
const perPage = ref(10);
const search = ref('');
const loading = ref(false);
const cols = props.columns;
const modal_data = ref(<any | null>(null));
const date = ref('');
const etf = ref('');
const style_number = ref('');
// const addRoute = ref(props.add_route_name || null);
const params = ref({
    sort_column: 'id', // default sort column
    sort_direction: 'asc' // default sort direction /api/products
});

const handleSortChange = (sortData: { sortColumn: string, sortDirection: string }) => {
    params.value.sort_column = sortData.sortColumn;
    params.value.sort_direction = sortData.sortDirection;
    fetchProducts(); // Refetch data with new sorting
};

const fetchProducts = async () => {
    loading.value = true;
    try {
        const response = await fetch(props.fetch_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
            },
            body: JSON.stringify({
                page: page.value,
                per_page: perPage.value,
                search: search.value,
                sort_column: params.value.sort_column,
                sort_direction: params.value.sort_direction
            }),
        });

        const data = await response.json();
        products.value = data.data;
        total.value = data.total;
    } catch (error) {
        console.error('Error fetching products:', error);
    } finally {
        loading.value = false;
    }
};

const fetchProductsByStyleNumber = async () => {
    loading.value = true;
    try {
        const response = await fetch(props.fetch_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
            },
            body: JSON.stringify({
                page: page.value,
                per_page: perPage.value,
                style_number: style_number.value,
                sort_column: params.value.sort_column,
                sort_direction: params.value.sort_direction
            }),
        });

        const data = await response.json();
        products.value = data.data;
        total.value = data.total;
    } catch (error) {
        console.error('Error fetching products:', error);
    } finally {
        loading.value = false;
    }
};

const fetchProductsByDate = async () => {
    loading.value = true;
    try {
        const response = await fetch(props.fetch_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
            },
            body: JSON.stringify({
                page: page.value,
                per_page: perPage.value,
                date: date.value,
                sort_column: params.value.sort_column,
                sort_direction: params.value.sort_direction
            }),
        });

        const data = await response.json();
        products.value = data.data;
        total.value = data.total;
    } catch (error) {
        console.error('Error fetching products:', error);
    } finally {
        loading.value = false;
    }
};

const fetchProductsByEtf = async () => {
    loading.value = true;
    try {
        const response = await fetch(props.fetch_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
            },
            body: JSON.stringify({
                page: page.value,
                per_page: perPage.value,
                etf: etf.value,
                sort_column: params.value.sort_column,
                sort_direction: params.value.sort_direction
            }),
        });

        const data = await response.json();
        products.value = data.data;
        total.value = data.total;
    } catch (error) {
        console.error('Error fetching products:', error);
    } finally {
        loading.value = false;
    }
};
const handlePageChange = (newPage: number) => {
    page.value = newPage;
    console.log("new Page", newPage);
    fetchProducts();
};

const handlePageSizeChange = (newSize: number) => {
    perPage.value = newSize;
    page.value = 1;
    fetchProducts();
};

watch(search, () => {
    page.value = 1;
    fetchProducts();
});

watch(style_number,() => {
    page.value = 1;
    fetchProductsByStyleNumber();
});

watch(date,() => {
    page.value = 1;
    fetchProductsByDate();
});

watch(etf,() => {
    page.value = 1;
    fetchProductsByEtf();
});

const viewProduct = (row: any) => {
    console.log("bbbbbbbb",row);
    // if (Array.isArray(row.workers)) {
    //         row.workers = row.workers.map(w => w.etf_no).join(', ');
    //         row.line = row.line.map(l => l.line_number).join(', ');
    //         // row.created_at = row.created_at;
    //     }
    if (Array.isArray(row.workers)) {
    row.workers = row.workers.map(w => w.etf_no).join(', ');
    }

    // handle line object
    if (row.line && row.line.line_number) {
        row.line = row.line.line_number;
    }

    if (row.style && row.style.style_number) {
        row.style = row.style.style_number;
    }
        
    if (props.use_view_modal) {
        modal_data.value = row;
        $('#viewModal').modal('show');
    } else if (props.view_route_name) {
        const url = route(props.view_route_name, { id: row.id });
        window.location.href = url;
    } else {
        modal_data.value = row;
        $('#editModa').modal('show');
    }

};

const editProduct = (row: any) => {//new changes
    if (props.edit_modal) {
        emit('edit-item', row);
    } else {
        const url = route(props.edit_route_name, { id: row.id });
        window.location.href = url;
    }
};

const confirmDeleteProduct = (row: any) => {
    modal_data.value = row;
    $('#deleteModal').modal('show');
}

const deleteProduct = () => {
    if (modal_data.value != null) {
        const formData = new FormData();
        // formData.append('product_id', modal_data.value.id);
        formData.append('id', modal_data.value.id);

        axios.post(route(props.delete_route_name), formData)
            .then((response) => {
                fetchProducts();
                toast.success(response.data.message);
            }).catch((error => {
                toast.error(error.response.data.error_message);
            }));
    }
};

// New function for handling the general row action
const handleRowAction = (row: any) => {
    if (props.row_action_route_name) {
        const url = route(props.row_action_route_name, { id: row.id });
        window.location.href = url;
    }
};

// Global "Add New" button handler (if you decide to use it)
// const handleGlobalAdd = () => {
//     if (props.add_route_name) {
//         const url = route(props.add_route_name); // Assuming no ID for a global add route
//         window.location.href = url;
//     }
// };

onMounted(fetchProducts);
</script>

<template>
    <div class="container-fluid">
        <div class="row justify-content-between mt-3">
            <div class="col-4">
                <span v-html="props.table_icon"></span>
                {{ props.title }}
            </div>
            <div class="col-2" v-if="date_filter">
                <input v-model="date" type="date" placeholder="date" class="form-control mb-3" />
            </div>
            <div class="col-2"  v-if="etf_filter">
                <input v-model="etf" type="text" placeholder="Employee Etf....." class="form-control mb-3" />
            </div>
            <div class="col-2"  v-if="style_filter">
                <input v-model="style_number" type="text" placeholder="Style Number ........" class="form-control mb-3" />
            </div>
            <div class="col-2">
                <input v-model="search" type="text" placeholder="Search ........" class="form-control mb-3" />
            </div>
        </div>
        <vue3-datatable :rows="products" :columns="cols" :totalRows="total" :currentPage="page" :pageSize="perPage"
            :isServerMode="true" :loading="loading" :sortable="true" :sortColumn="params.sort_column"
            :sortDirection="params.sort_direction" @change="handlePageChange" @page-size-change="handlePageSizeChange"
            @sort="handleSortChange" skin="bh-table-hover">

            <template #[`actions`]="slotProps" v-if="props.action">
                <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-primary mr-2" @click="viewProduct(slotProps.value)">View</button>
                    <button class="btn btn-sm btn-warning mr-2" @click="editProduct(slotProps.value)">Edit</button>
                    <button class="btn btn-sm btn-danger mr-2"
                        @click="confirmDeleteProduct(slotProps.value)">Delete</button>
                    <!-- <button v-if="slotProps.value" class="btn btn-sm btn-danger mr-2" @click="confirmAddRoute(slotProps.value)">{{ x }}</button> -->
                    <button v-if="props.row_action_route_name && props.row_action_button_text"
                        class="btn btn-sm btn-info" @click="handleRowAction(slotProps.value)">
                        {{ props.row_action_button_text }}
                    </button>
                </div>
            </template>

            <template #loading>
                <div class="text-center py-4">Loading...</div>
            </template>
        </vue3-datatable>
    </div>

    <!-- Edit modal -->
    <div class="modal fade" id="editModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">{{ modal_title }} Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-striped">
                        <tbody>
                            <tr v-for="(value, key) in modal_data" :key="key">
                                <th scope="row">{{ key }}</th>
                                <td>{{ value }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete modal -->
    <div class="modal fade" id="deleteModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">{{ modal_title }} Delete</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <P>Are you sure you want to delete this item? This action cannot be undone.</P>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" @click="deleteProduct()"
                        data-dismiss="modal">Confirm</button>
                </div>
            </div>
        </div>
    </div>

     <!-- View modal -->
    <div class="modal fade" id="viewModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewModalLabel">{{ modal_title }}View Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-striped">
                        <tbody>
                            <tr v-for="(value, key) in modal_data" :key="key">
                                <th scope="row">{{ key }}</th>
                                <td>{{ value }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.container {
    max-width: 900px;
}
</style>
