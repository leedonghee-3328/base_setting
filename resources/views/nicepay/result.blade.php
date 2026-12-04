{{-- Scripts --}}
<script type="text/javascript">

    @empty($msg)
        alert('FAIL');
    @else
        alert('{{ $msg }}');
    @endempty

    location.replace('{{ env('APP_URL') }}');
</script>