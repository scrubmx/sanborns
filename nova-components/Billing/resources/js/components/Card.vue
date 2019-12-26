<template>
    <section>
        <!-- ENCODE -->
        <div class="flex justify-center items-centers">
            <div class="w-full">
                <heading class="flex items-center mb-3">
                    <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M6 2h9a1 1 0 0 1 .7.3l4 4a1 1 0 0 1 .3.7v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4c0-1.1.9-2 2-2zm9 2.41V7h2.59L15 4.41zM18 9h-3a2 2 0 0 1-2-2V4H6v16h12V9z"></path>
                    </svg>
                    <span class="ml-2">Encode</span>
                </heading>
                <p class="text-90 leading-tight mb-8">
                    Here you can encode sanborns charges and refunds
                </p>
                <div class="flex items-center justify-between">
                    <card class="w-4/5 overflow-y-hidden">
                        <form
                            action="/nova-vendor/billing/charges/encode"
                            method="POST"
                            class="h-full flex flex-col justify-between"
                            enctype="multipart/form-data"
                        >
                            <input type="hidden" name="_token" :value="csrfToken">

                            <div class="flex border-b border-40">
                                <div class="w-1/4 px-8 py-6">
                                    <label for="charges_date" class="inline-block text-80 pt-2 leading-tight mb-2">
                                        File Date
                                    </label>
                                </div>
                                <div class="py-6 px-8 w-3/5">
                                    <input
                                        type="text"
                                        id="charges_date"
                                        name="charges_date"
                                        :placeholder="currentDate"
                                        class="w-full form-control form-input-bordered outline-none flatpickr-input"
                                    >
                                </div>
                            </div>
                            <div class="flex border-b border-40">
                                <div class="w-1/4 px-8 py-6">
                                    <label for="charges_transaction" class="inline-block text-80 pt-2 leading-tight mb-2">
                                        Transaction Type
                                    </label>
                                </div>
                                <div class="py-6 px-8 w-3/5">
                                    <select
                                        name="charges_transaction"
                                        id="charges_transaction"
                                        class="form-control form-select mb-3 w-full"
                                    >
                                        <option value="4120">Charge</option>
                                        <option value="4130">Refund</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex border-b border-40">
                                <div class="w-1/4 px-8 py-6">
                                    <label for="charges_csv" class="inline-block text-80 pt-2 leading-tight mb-2">
                                        CSV File
                                    </label>
                                </div>
                                <div class="py-6 px-8 w-3/5">
                                    <span class="form-file mr-4">
                                        <input
                                            type="file"
                                            accept=".csv"
                                            id="charges_csv"
                                            name="charges_csv"
                                            @change="changeChangesCsv"
                                            class="form-file-input select-none"
                                        >
                                        <label for="charges_csv" class="form-file-btn btn text-white bg-grad-sidebar rounded-lg shadow-md cursor-pointer px-4 py-2">
                                            Choose File
                                        </label>
                                    </span>
                                    <span class="text-gray-50 select-none">{{ labelChargesCsv }}</span>
                                    <p class="help-text help-text mt-2">
                                        CSV file containing:
                                        <code class="d-inline-block bg-40 text-90 rounded px-1">sanborns_id</code> and
                                        <code class="d-inline-block bg-40 text-90 rounded px-1">amount</code> columns.
                                    </p>
                                </div>
                            </div>

                            <div class="px-6 py-4 bg-30">
                                <button type="submit" class="btn btn-default btn-primary block ml-auto">
                                    Encode File
                                </button>
                            </div>
                        </form>
                    </card><!-- charges_csv -->
                </div><!-- .flex -->
            </div><!-- .w-full -->
        </div>

        <!-- CHARGES -->
        <div class="flex justify-center items-centers mt-11">
            <div class="w-full">
                <heading class="flex items-center mb-3">
                    <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M13 5.41V17a1 1 0 01-2 0V5.41l-3.3 3.3a1 1 0 01-1.4-1.42l5-5a1 1 0 011.4 0l5 5a1 1 0 11-1.4 1.42L13 5.4zM3 17a1 1 0 012 0v3h14v-3a1 1 0 012 0v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3z"></path>
                    </svg>
                    <span class="ml-2">Charges</span>
                </heading>
                <p class="text-90 leading-tight mb-8">
                    Here you can encode and import sanborns charges
                </p>
                <div class="flex items-center justify-between">
                    <card class="w-4/5 overflow-y-hidden">
                        <form
                            action="#"
                            method="POST"
                            class="h-full flex flex-col justify-between"
                            @submit.prevent="submitChargesTxt"
                        >

                            <loading-view :loading="loadingChargesTxt">
                                <div class="flex border-b border-40">
                                <div class="w-1/4 px-8 py-6">
                                    <label for="charges_csv" class="inline-block text-80 pt-2 leading-tight mb-2">
                                        Encoded Charges
                                    </label>
                                </div>
                                <div class="py-6 px-8 w-3/5">
                                    <span class="form-file mr-4">
                                        <input
                                            type="file"
                                            accept=".txt"
                                            id="charges_txt"
                                            name="charges_txt"
                                            @change="changeChangesTxt"
                                            class="form-file-input select-none"
                                        >
                                        <label
                                            for="charges_txt"
                                            class="form-file-btn btn text-white bg-grad-sidebar rounded-lg shadow-md cursor-pointer px-4 py-2"
                                        >
                                            Choose File
                                        </label>
                                    </span>
                                    <span class="text-gray-50 select-none">{{ labelChargesTxt }}</span>
                                    <p class="help-text help-text mt-2">Sanborns encoded charges .txt file</p>
                                </div>
                            </div>
                            </loading-view>

                            <div class="px-6 py-4 bg-30">
                                <button
                                    type="submit"
                                    class="btn btn-default btn-primary block ml-auto"
                                    :disabled="loadingChargesTxt"
                                >
                                    Import File
                                </button>
                            </div>
                        </form>
                    </card><!-- charges_txt -->
                </div><!-- .flex -->
            </div><!-- .w-full -->
        </div>

        <!-- RESPONSES -->
        <div class="flex justify-center items-centers mt-11">
            <div class="w-full">
                <heading class="flex items-center mb-3">
                    <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M11 14.59V3a1 1 0 012 0v11.59l3.3-3.3a1 1 0 011.4 1.42l-5 5a1 1 0 01-1.4 0l-5-5a1 1 0 011.4-1.42l3.3 3.3zM3 17a1 1 0 012 0v3h14v-3a1 1 0 012 0v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3z"></path>
                    </svg>
                    <span class="ml-2">Responses</span>
                </heading>
                <p class="text-90 leading-tight mb-8">
                    Here you can import sanborns response files
                </p>
                <div class="flex items-center justify-between">
                    <card class="w-4/5 relative overflow-y-hidden">
                        <form
                            action="#"
                            method="POST"
                            class="h-full flex flex-col justify-between"
                            @submit.prevent="submitResponseTxt"
                        >

                            <loading-view :loading="loadingResponseTxt">
                                <div class="flex border-b border-40">
                                <div class="w-1/4 px-8 py-6">
                                    <label for="filename_uploaded" class="inline-block text-80 pt-2 leading-tight mb-2">
                                        Charges File
                                    </label>
                                </div>
                                <div class="py-6 px-8 w-3/5">
                                    <select
                                        v-model="filenameUploaded"
                                        name="filename_uploaded"
                                        id="filename_uploaded"
                                        class="form-control form-select mb-3 w-full"
                                    >
                                        <option value="" selected="selected" disabled="disabled">
                                            Select the corresponding file
                                        </option>
                                        <option v-for="file in files" :value="file" :key="file">{{ file }}</option>
                                    </select>
                                </div>
                            </div>
                                <div class="flex border-b border-40">
                                <div class="w-1/4 px-8 py-6">
                                    <label for="response_txt" class="inline-block text-80 pt-2 leading-tight mb-2">
                                        Encoded Response
                                    </label>
                                </div>
                                <div class="py-6 px-8 w-3/5">
                                    <span class="form-file mr-4">
                                        <input
                                            type="file"
                                            accept=".txt"
                                            id="response_txt"
                                            name="response_txt"
                                            @change="changeResponseTxt"
                                            :disabled="filesIsEmpty"
                                            class="form-file-input select-none"
                                        >
                                        <label
                                            for="response_txt"
                                            class="form-file-btn btn text-white bg-grad-sidebar rounded-lg shadow-md cursor-pointer px-4 py-2"
                                        >
                                            Choose File
                                        </label>
                                    </span>
                                    <span class="text-gray-50 select-none">{{ labelResponseTxt }}</span>
                                    <p class="help-text help-text mt-2">Sanborns encoded response .txt file</p>
                                </div>
                            </div>
                            </loading-view>

                            <div class="px-6 py-4 bg-30">
                                <button
                                    type="submit"
                                    class="btn btn-default btn-primary block ml-auto"
                                    :disabled="! filenameUploaded || loadingResponseTxt"
                                >
                                    Import File
                                </button>
                            </div>
                        </form>
                    </card><!-- charges_csv -->
                </div><!-- .flex -->
            </div><!-- .w-full -->
        </div>
    </section>
</template>

<script>
import flatpickr from "flatpickr";

export default {
    props: ['card', 'resource', 'resourceId', 'resourceName'],

    mounted() {
        this.fetchUploadFiles();

        flatpickr('.flatpickr-input');

        this.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    },

    data() {
        return {
            files: [],
            csrfToken: '',
            filenameUploaded: '',
            loadingChargesTxt: false,
            loadingResponseTxt: false,
            labelChargesCsv: 'no file selected',
            labelChargesTxt: 'no file selected',
            labelResponseTxt: 'no file selected',
        };
    },

    computed: {
        filesIsEmpty() {
            return _.isEmpty(this.files);
        },
        currentDate() {
            let date = new Date();

            return new Date(date.getTime() - (date.getTimezoneOffset() * 60000)).toISOString().slice(0, 10);
        },
    },

    methods: {
        fetchUploadFiles() {
            Nova.request()
                .get('/nova-vendor/billing/charges/files')
                .then((response) => this.files = response.data);
        },
        changeChangesTxt(event) {
            this.labelChargesTxt = _.get(event.target, 'files[0].name', 'no file selected');
        },
        changeChangesCsv(event) {
            this.labelChargesCsv = _.get(event.target, 'files[0].name', 'no file selected');
        },
        changeResponseTxt() {
            this.labelResponseTxt = _.get(event.target, 'files[0].name', 'no file selected');
        },
        submitChargesTxt(event) {
            this.loadingChargesTxt = true;

            Nova.request()
                .post('/nova-vendor/billing/charges/decode', new FormData(event.target))
                .then(() => this.$toasted.show('The charges file was successfully imported!', { type: 'success' }))
                .then(() => this.clearForms())
                .then(() => this.fetchUploadFiles())
                .finally(() => this.loadingChargesTxt = false);
        },
        submitResponseTxt(event) {
             this.loadingResponseTxt = true;

             Nova.request()
                 .post('/nova-vendor/billing/responses/decode', new FormData(event.target))
                 .then(() => this.$toasted.show('The response file was successfully imported!', { type: 'success' }))
                 .then(() => this.clearForms())
                 .then(() => this.fetchUploadFiles())
                 .finally(() => this.loadingResponseTxt = false);
        },
        clearForms() {
            this.filenameUploaded = '';
            this.labelChargesCsv = this.labelChargesTxt = this.labelResponseTxt = 'no file selected';
        },
    },
}
</script>
