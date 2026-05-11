@extends('layouts.app')

@section('content')

<div class="glass p-6 rounded-3xl shadow-2xl">

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead>
                <tr class="border-b border-slate-600">

                    <th class="p-4">Nama</th>
                    <th>Instansi</th>
                    <th>Tanggal</th>
                    <th>Keperluan</th>
                    <th>Kontak</th>
                    <th>Aksi</th>

                </tr>
            </thead>

            <tbody>

                @forelse($guests as $guest)

                <tr class="table-hover transition border-b border-slate-700">

                    <td class="p-4">
                        {{ $guest->name }}
                    </td>

                    <td>
                        {{ $guest->institution }}
                    </td>

                    <td>
                        {{ $guest->visit_date }}
                    </td>

                    <td>
                        {{ $guest->purpose }}
                    </td>

                    <td>
                        {{ $guest->phone }}
                    </td>

                    <td class="flex gap-2 p-4">

                        <a href="{{ route('guests.edit',$guest->id) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 px-4 py-2 rounded-xl transition">
                            Edit
                        </a>

                        <form action="{{ route('guests.destroy',$guest->id) }}"
                              method="POST"
                              class="delete-form">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-xl transition">
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center p-10 text-slate-400">
                        Data kosong
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">
        {{ $guests->links() }}
    </div>

</div>

<script>

    const forms = document.querySelectorAll('.delete-form');

    forms.forEach(form => {

        form.addEventListener('submit', function(e){

            e.preventDefault();

            Swal.fire({
                title: 'Yakin hapus data?',
                text: "Data tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus!',
            }).then((result) => {

                if(result.isConfirmed){
                    form.submit();
                }

            });

        });

    });

</script>

@endsection