<template>
    <button type="submit" @click.prevent="onClick">
        <slot></slot>
    </button>
</template>

<script>
import swal from 'sweetalert';

export default {
    props: {
        text: {
            type: String,
            default: '¿Seguro que deseas realizar esta acción?',
        },
    },

    methods: {
        onClick(event) {
            swal({
                title: 'Confirmar',
                text: this.text,
                dangerMode: true,
                buttons: {
                    cancel: 'Cancelar',
                    confirm: {
                        text: 'Continuar',
                        value: true,
                    },
                },
            }).then((confirmed) => {
                if (confirmed) {
                    $(event.target).closest('form').submit();
                }
            });
        },
    },
};
</script>
