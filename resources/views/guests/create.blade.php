@extends('layouts.app')

@section('content')

<div class="glass p-8 rounded-3xl shadow-2xl max-w-3xl mx-auto">

    <h2 class="text-3xl font-bold mb-6">
        Tambah Data Tamu
    </h2>

    <form action="{{ route('guests.store') }}"
          method="POST">

        @csrf

        @include('guests.form')

        <button type="submit"
                class="mt-6 bg-blue-500 hover:bg-blue-600 transition px-6 py-3 rounded-xl">
            Simpan Data
        </button>

    </form>

</div>

@endsection