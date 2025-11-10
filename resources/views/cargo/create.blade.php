@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-xl font-semibold mb-4">New Cargo</h1>
    @include('cargo._form')
</div>
@endsection
