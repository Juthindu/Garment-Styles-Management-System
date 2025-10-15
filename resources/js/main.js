import { nextTick } from "vue";
import { router } from "@inertiajs/vue3";
import $ from "jquery";
import { useToast } from "vue-toastification";
const toast = useToast();

export const store = (submit_route, form_data) => {
    axios
        .post(route(submit_route), form_data)
        .then((response) => {
            // toast.success("Product Successfully Created");
            toast.success(response.data.message);
            setTimeout(() => {
                console.log(response.data.redirect);
                window.location.href = response.data.redirect;
            }, 1500);
        })
        .catch((error) => {
            console.log(error.response.data);
            toast.error(error.response.data.message);
        });
};

export const update = (update_route, form_data, section_name) => {
    axios
        .post(route(update_route), form_data)
        .then((response) => {
            toast.success(response.data.message);
            setTimeout(() => {
                console.log(response);
                window.location.href = response.data.redirect;
            }, 1500);
        })
        .catch((error) => {
            console.log(error.response.data);
            toast.error(error.response.data.message);
        });
};

export const fetchData = async (url, dataRef) => {
    try {
        const response = await axios.post(url);
        console.log("Data fetched:", response.data);
        dataRef.value = response.data.data;
    } catch (error) {
        console.error(`Error fetching data from ${url}:`, error);
    }
};

export const searchProduct = async (url) => {
    try {
        const response = await axios.get(url);
        return response.data;
    } catch (error) {
            console.error("An error occurred:", error);
        return [];
    }

}
export const fetchAllData = async (url, dataRef) => {
    try {
        const response = await axios.get(url);
       dataRef.value = response.data;
       console.log("Response Data" , response.data);
    } catch (error) {
            console.error("An error occurred:", error);
        return [];
    }

}
export const searchEmployee = async (url) => {
    try {
        const response = await axios.get(url);
        return response.data;
    } catch (error) {
            console.error("An error occurred:", error);
        return [];
    }

}