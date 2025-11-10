@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-xl font-semibold mb-4">Edit Ship</h1>
    @include('ships._form', ['ship' => $ship])
</div>
@endsection
