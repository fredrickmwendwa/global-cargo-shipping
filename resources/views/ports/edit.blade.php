@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-xl font-semibold mb-4">Edit Port</h1>
    @include('ports._form', ['port' => $port])
</div>
@endsection
