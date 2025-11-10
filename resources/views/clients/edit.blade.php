@extends('layouts.app')
@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-xl font-semibold mb-4">Edit Client</h1>
    @include('clients._form', ['client' => $client])
</div>
@endsection
