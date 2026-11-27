@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-uppercase text-muted fw-semibold mb-2" style="letter-spacing: 0.12em; font-size: 0.72rem;">Update record</p>
        <h2 class="mb-0 fw-bold">Edit Credential Request #{{ $request['id'] }}</h2>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('requests.update', $request['id']) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Provider / Organization</label>
                    <input type="text" class="form-control" name="provider" value="{{ $request['provider'] }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Specialty</label>
                    <input type="text" class="form-control" name="specialty" value="{{ $request['specialty'] }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">License Number</label>
                    <input type="text" class="form-control" name="license_number" value="{{ $request['license_number'] }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Taxonomy</label>
                    <input type="text" class="form-control" name="taxonomy" value="{{ $request['taxonomy'] }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea class="form-control" name="notes" rows="5">{{ $request['notes'] }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('requests.show', $request['id']) }}" class="btn btn-outline-secondary">Back</a>
                <button type="submit" class="btn btn-primary">Update Request</button>
            </div>
        </form>
    </div>
</div>
@endsection