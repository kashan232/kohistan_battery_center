@extends('admin_panel.layout.app')

@section('content')
<div class="main-content">
    <div class="container-fluid py-4 px-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-pen-to-square text-primary me-2"></i>Update Charging Job — {{ $charging->token_no }}
                </h4>
                <small class="text-muted">Add extra services (Tezaab, Caps), update status or settle final payment</small>
            </div>
        </div>

        <form action="{{ route('battery-charging.update', $charging->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin_panel.battery_charging._form')
        </form>
    </div>
</div>
@endsection
