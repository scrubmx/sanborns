<template>
    <div class="flex justify-center items-centers">
        <div class="w-full max-w-xl">
            <heading class="flex mb-3">Billing</heading>
            <p class="text-90 leading-tight mb-8">
                Here you can import sanborns reconciliation and response files
            </p>

            <loading-card :loading="loading" class="card relative overflow-hidden w-1/3"></loading-card>

            <div class="flex items-center justify-between">
                <card>
                    <div class="card relative metric px-6 py-4 relative card-panel">
                        <div class="mb-4">
                            <h3 class="mr-3 d-block text-base text-80 font-bold">Reconciliation</h3>
                            <p class="mt-2 text-sm text-90 font-semibold">
                                Upload the reconciliation file to import it's contents to the database
                            </p>
                        </div>
                        <form action="#" method="POST" role="form">
                            <span class="form-file mr-4">
                                <input type="file" id="reconciliation" name="reconciliation" class="form-file-input select-none">
                                <label for="reconciliation" class="form-file-btn btn btn-default btn-primary select-none">
                                    Choose File
                                </label>
                            </span>
                            <span class="text-gray-50 select-none">no file selected</span>
                            <div class="help-text help-text mt-2"><!-- display error messages --></div>
                        </form>
                    </div>
                </card><!-- reconciliation -->

                <card>
                    <div class="card relative metric px-6 py-4 relative card-panel">
                        <div class="mb-4">
                            <h3 class="mr-3 d-block text-base text-80 font-bold">Response</h3>
                            <p class="mt-2 text-sm text-90 font-semibold">
                                Upload the response file to import it's contents to the database
                            </p>
                        </div>
                        <form action="#" method="POST" role="form">
                            <span class="form-file mr-4">
                                <input type="file" id="response" name="response" class="form-file-input select-none">
                                <label for="response" class="form-file-btn btn btn-default btn-primary select-none">
                                    Choose File
                                </label>
                            </span>
                            <span class="text-gray-50 select-none">no file selected</span>
                            <div class="help-text help-text mt-2"><!-- display error messages --></div>
                        </form>
                    </div>
                </card><!-- response -->
            </div><!-- .flex -->

            <resource-table
                resourceName="Charges"
                :resources='[{"id":1,"sanborns_id":123456,"amount":2444,"transaction_code":412,"response_code":null,"store":860,"sku":860,"defer_days":0,"payment_plan":"intro","sequence":"0000","reference":"23456","sale_date":"2019-11-28 00:00:00","created_at":"2019-11-28 15:39:50","updated_at":"2019-11-28 15:39:50","status":"pending"}]'
                singularName="Charge"
            >
                <!-- <resource-table-row></resource-table-row> -->
            </resource-table>
        </div><!-- .w-full -->
    </div>
</template>

<script>
export default {
    props: [
        'card',

        // The following props are only available on resource detail cards...
        // 'resource',
        // 'resourceId',
        // 'resourceName',
    ],

    mounted() {
        this.$toasted.show('It worked!', { type: 'success' });
    },

    methods: {
        //
    },
}
</script>
