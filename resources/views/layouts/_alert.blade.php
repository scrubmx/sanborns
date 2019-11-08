{{-- success --}}
@if(session()->has('success'))
<script>
    swal({
        title: "Éxito",
        text: "{{ session('success') }}",
        timer: 4500,
        type: "success",
        icon: "success",
        showConfirmButton: false
    });
</script>
@endif

@if(session('status'))
<script>
    swal({
        text: "{{ session('status') }}",
        timer: 4500000,
        type: "info",
        icon: "info",
        showConfirmButton: false
    });
</script>
@endif
