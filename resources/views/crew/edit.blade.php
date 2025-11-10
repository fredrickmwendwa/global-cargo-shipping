@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-xl font-semibold mb-4">Edit Crew Member</h1>
    @include('crew._form', ['crew' => $crew])
</div>
@endsection
