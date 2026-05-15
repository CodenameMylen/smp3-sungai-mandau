<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session('success'))
<script>
    Swal.fire({ icon: 'success', title: 'Berhasil', text: @json(session('success')), timer: 2200, showConfirmButton: false });
</script>
@endif
@if (session('error'))
<script>
    Swal.fire({ icon: 'error', title: 'Gagal', text: @json(session('error')) });
</script>
@endif
