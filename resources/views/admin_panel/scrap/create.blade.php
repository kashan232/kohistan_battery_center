@extends('admin_panel.layout.app')

@section('content')
<div class="main-content">
    <div class="container-fluid py-4 px-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-recycle text-warning me-2"></i>
                    {{ $entryType === 'sale' ? 'Sell Scrap Batteries' : 'Add / Buy Scrap Batteries' }}
                </h4>
                <small class="text-muted">
                    {{ $entryType === 'sale' ? 'Record scrap sold to dealer/factory & deduct from scrap stock' : 'Buy old scrap batteries for cash & add to scrap stock' }}
                </small>
            </div>
        </div>

        <form action="{{ route('scrap.store') }}" method="POST">
            @csrf
            @include('admin_panel.scrap._form')
        </form>
    </div>
</div>
@endsection
