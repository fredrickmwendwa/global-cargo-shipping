@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-xl font-semibold mb-4">New Crew Member</h1>
    @include('crew._form')
</div>
@endsection
