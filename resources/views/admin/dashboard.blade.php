@extends('admin.layout.master')

@push('page-style')
    <style>
        .dashboard-hero {
            background:
                radial-gradient(circle at top right, rgba(255, 255, 255, 0.2), transparent 30%),
                linear-gradient(135deg, #0f2f62 0%, #1d4f91 55%, #f5a623 120%);
        }
    </style>
@endpush

@section('page-content')
    <div class="container-fluid py-4">
        Hello
    </div>
@endsection
