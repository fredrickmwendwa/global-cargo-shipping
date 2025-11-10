@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-xl font-semibold mb-4">Edit Shipment</h1>
    @include('shipments._form', ['shipment' => $shipment])
</div>
@endsection
