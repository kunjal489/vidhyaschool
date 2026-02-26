<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Dashboard</title>

    <!-- Fonts -->
    <link href="{{asset('admin/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- SB Admin CSS -->
    <link href="{{asset('admin/css/sb-admin-2.min.css')}}" rel="stylesheet">

    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>

</head>

<body id="page-top">

<div id="wrapper">

    @include('backend.partition.Sidebar')

    <div id="content-wrapper" class="d-flex flex-column">

        <div id="content">

            @include('backend.partition.header')

            @yield('content')

        </div>

        @include('backend.partition.footer')

    </div>

</div>

<!-- jQuery (ONLY ONE) -->
<script src="{{asset('admin/vendor/jquery/jquery.min.js')}}"></script>

<!-- Bootstrap -->
<script src="{{asset('admin/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

<!-- jQuery Easing -->
<script src="{{asset('admin/vendor/jquery-easing/jquery.easing.min.js')}}"></script>

<!-- SB Admin Script -->
<script src="{{asset('admin/js/sb-admin-2.min.js')}}"></script>

<!-- Chart.js -->
<script src="{{asset('admin/vendor/chart.js/Chart.min.js')}}"></script>

<!-- Demo Charts -->
<script src="{{asset('admin/js/demo/chart-area-demo.js')}}"></script>


<!-- SweetAlert2 (ONLY ONCE) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


{{-- ========================================= --}}
{{-- SweetAlert ONLY for DELETE CONFIRMATION --}}
{{-- ========================================= --}}

<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".delete-btn").forEach(button => {

        button.addEventListener("click", function (e) {
            e.preventDefault();

            let form = this.closest("form");

            Swal.fire({
                title: "Are you sure?",
                text: "This record will be deleted permanently!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });

    });

});
</script>


{{-- ========================================= --}}
{{-- TOASTR SUCCESS / ERROR MESSAGE --}}
{{-- ========================================= --}}

@if(session('success'))
<script>
    $(document).ready(function () {
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3000"
        };
        toastr.success("{{ session('success') }}");
    });
</script>
@endif

@if(session('error'))
<script>
    $(document).ready(function () {
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3000"
        };
        toastr.error("{{ session('error') }}");
    });
</script>
@endif
<!-- courses chart  -->


<script>
   @if(isset($labels) && isset($data))

    var courseLabels = @json($labels);
    var courseData = @json($data);

    var ctx = document.getElementById("courseBarChart");
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: courseLabels,
                datasets: [{
                    label: 'Students Per Course',
                    data: courseData,
                    backgroundColor: '#4e73df'
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }
@endif

    var ctx = document.getElementById("myPieChart");
    var myPieChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: courseLabels,
            datasets: [{
                data: courseData,
                backgroundColor: [
                    '#4e73df',
                    '#1cc88a',
                    '#36b9cc',
                    '#f6c23e',
                    '#e74a3b',
                    '#858796'
                ],
            }],
        },
        options: {
            maintainAspectRatio: false,
            cutout: '70%',
        },
    });
</script>


</body>
</html>
