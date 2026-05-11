@extends('layouts.app')

@section('content')

<div class="glass p-8 rounded-3xl shadow-2xl max-w-3xl mx-auto">

    <h2 class="text-3xl font-bold mb-6">
        Edit Data Tamu
    </h2>

    <form action="{{ route('guests.update',$guest->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        @include('guests.form')

        <button type="submit"
                class="mt-6 bg-yellow-500 hover:bg-yellow-600 transition px-6 py-3 rounded-xl">
            Update Data
        </button>

    </form>

</div>

@endsection