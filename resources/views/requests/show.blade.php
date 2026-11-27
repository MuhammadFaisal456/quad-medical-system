@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-uppercase text-muted fw-semibold mb-2" style="letter-spacing: 0.12em; font-size: 0.72rem;">Request overview</p>
        <h2 class="mb-0 fw-bold">Credential Request #{{ $request['id'] }}</h2>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('requests.edit', $request['id']) }}" class="btn btn-outline-primary">Edit</a>
        <form action="{{ route('requests.destroy', $request['id']) }}" method="POST" onsubmit="return confirm('Delete this request?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">Delete</button>
        </form>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success shadow-sm border-0 mb-4">{{ session('success') }}</div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Provider details</h5>
                <dl class="row mb-0">
                    <dt class="col-sm-4">Provider</dt>
                    <dd class="col-sm-8">{{ $request['provider'] }}</dd>

                    <dt class="col-sm-4">Specialty</dt>
                    <dd class="col-sm-8">{{ $request['specialty'] }}</dd>

                    <dt class="col-sm-4">License Number</dt>
                    <dd class="col-sm-8">{{ $request['license_number'] }}</dd>

                    <dt class="col-sm-4">Taxonomy</dt>
                    <dd class="col-sm-8">{{ $request['taxonomy'] }}</dd>

                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8"><span class="badge bg-warning text-dark">{{ $request['status'] }}</span></dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Submission notes</h5>
                <p class="mb-0 text-muted">{{ $request['notes'] }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
