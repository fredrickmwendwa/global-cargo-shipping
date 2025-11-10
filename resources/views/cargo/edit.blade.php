@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-xl font-semibold mb-4">Edit Cargo</h1>
    @include('cargo._form', ['cargo' => $cargo])
</div>
@endsection
