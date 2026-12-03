@extends('admin_panel.layout.app')

@section('content')
<div class="main-content">
    <div class="container-fluid py-4 px-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-battery-three-quarters text-primary me-2"></i>New Battery Charging Job
                </h4>
                <small class="text-muted">Register battery for charging, add Tezaab / Caps services &amp; print token</small>
            </div>
        </div>

        <form action="{{ route('battery-charging.store') }}" method="POST">
            @csrf
            @include('admin_panel.battery_charging._form')
        </form>
    </div>
</div>
@endsection
