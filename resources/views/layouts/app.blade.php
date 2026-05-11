<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IndustryVisit</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body{
            background:
            linear-gradient(
            135deg,
            #0f172a,
            #1e293b,
            #111827
            );

            min-height:100vh;
        }

        .glass{
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(14px);
            border:1px solid rgba(255,255,255,0.1);
        }

        .table-hover:hover{
            background: rgba(255,255,255,0.05);
        }
    </style>
</head>
<body class="text-white">

<div class="container mx-auto p-8">

    <div class="mb-8 flex justify-between items-center">

        <div>
            <h1 class="text-4xl font-bold">
                IndustryVisit
            </h1>

            <p class="text-slate-300 mt-2">
                Smart Guest Book System
            </p>
        </div>

        <a href="{{ route('guests.create') }}"
           class="bg-blue-500 hover:bg-blue-600 transition px-5 py-3 rounded-xl shadow-lg">
            + Tambah Tamu
        </a>

    </div>

    @yield('content')

</div>

@if(session('success'))

<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: "{{ session('success') }}",
        timer: 2000,
        showConfirmButton: false
    });
</script>

@endif

</body>
</html>