<template>
    <card class="mt-8">
        <resource-table
            :actionsAreAvailable="false"
            :authorizedToRelate="false"
            resourceName="charges"
            :resources='[{"authorizedToCreate": true, "authorizedToDelete": true, "authorizedToForceDelete": false, "authorizedToRestore": false, "authorizedToUpdate": true, "authorizedToView": true, "fields": [{"component":"text-field","prefixComponent":true,"indexName":"ID","name":"ID","attribute":"id","value":1,"panel":null,"sortable":true,"nullable":false,"readonly":false,"textAlign":"left","sortableUriKey":"id","stacked":false}, {"component":"text-field","prefixComponent":true,"indexName":"Sanborns ID","name":"Sanborns ID","attribute":"sanborns_id","value":123456,"panel":null,"sortable":true,"nullable":false,"readonly":false,"textAlign":"left","sortableUriKey":"sanborns_id","stacked":false}, {"component":"text-field","prefixComponent":true,"indexName":"Amount","name":"Amount","attribute":"amount","value":2444,"panel":null,"sortable":false,"nullable":false,"readonly":false,"textAlign":"left","sortableUriKey":"amount","stacked":false}, {"component":"date","prefixComponent":true,"indexName":"Sale Date","name":"Sale Date","attribute":"sale_date","value":"2019-11-28","panel":null,"sortable":false,"nullable":false,"readonly":false,"textAlign":"left","sortableUriKey":"sale_date","stacked":false}, {"component":"text-field","prefixComponent":true,"indexName":"Transaction Code","name":"Transaction Code","attribute":"transaction_code","value":412,"panel":null,"sortable":false,"nullable":false,"readonly":false,"textAlign":"left","sortableUriKey":"transaction_code","stacked":false}, {"component":"text-field","prefixComponent":true,"indexName":"Response Code","name":"Response Code","attribute":"response_code","value":null,"panel":null,"sortable":false,"nullable":false,"readonly":false,"textAlign":"left","sortableUriKey":"response_code","stacked":false}, {"component":"text-field","prefixComponent":true,"indexName":"Reference","name":"Reference","attribute":"reference","value":"23456","panel":null,"sortable":false,"nullable":false,"readonly":false,"textAlign":"left","sortableUriKey":"reference","stacked":false} ], "id": {"attribute": "id", "component": "text-field", "indexName": "ID", "name": "ID", "nullable": false, "panel": null, "prefixComponent": true, "readonly": false, "sortable": true, "sortableUriKey": "id", "stacked": false, "textAlign": "left", "value": 1 }, "softDeleted": false, "softDeletes": false, "selectedResourceIds": [], "selectedResources": [], "shouldShowCheckboxes": true, "viaRelationship": "", "viaResource": "", "viaResourceId": ""}]'
            singularName="Charge"
        >
        </resource-table>
    </card>
</template>

<script>
export default {
    //
};
</script>
