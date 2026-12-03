@extends('admin_panel.layout.app')

@section('content')
<div class="main-content">
    <div class="container-fluid py-4 px-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-pen-to-square text-primary me-2"></i>
                    Edit Scrap Entry — {{ $entry->voucher_no }}
                </h4>
                <small class="text-muted">Update scrap items, weight, rates or payment</small>
            </div>
        </div>

        <form action="{{ route('scrap.update', $entry->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin_panel.scrap._form')
        </form>
    </div>
</div>
@endsection
