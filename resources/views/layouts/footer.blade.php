<!--   Core   -->
<script src="{{asset('argon/assets/js/plugins/jquery/dist/jquery.min.js')}}"></script>
<script src="{{asset('argon/assets/js/plugins/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>
<!--   Optional JS   -->
<script src="{{asset('argon/assets/js/plugins/chart.js/dist/Chart.min.js')}}"></script>
<script src="{{asset('argon/assets/js/plugins/chart.js/dist/Chart.extension.js')}}"></script>
<!--   Argon JS   -->
<script src="{{asset('argon/assets/js/argon-dashboard.min.js?v=1.1.2')}}"></script>
<script src="https://cdn.trackjs.com/agent/v3/latest/t.js"></script>
<!-- jQuery -->
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->

<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


<script src="{{asset('sweetalert/dist/sweetalert2.all.min.js') }}"></script>

@session('succes')
    <script>
        Swal.fire({
            title: "Berhasil",
            text: "{{ session('succes') }}",
            icon: "success"
        });
    </script>
@endsession

@session('error')
    <script>
        Swal.fire({
            title: "Gagal",
            text: "{{ session('error') }}",
            icon: "error"
        });
    </script>
@endsession

<script>
    window.TrackJS &&
        TrackJS.install({
            token: "ee6fab19c5a04ac1a32a645abde4613a",
            application: "argon-dashboard-free"
        });
</script>

</body>

</html>