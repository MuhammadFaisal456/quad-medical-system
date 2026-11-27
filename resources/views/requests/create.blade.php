@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-uppercase text-muted fw-semibold mb-2" style="letter-spacing: 0.12em; font-size: 0.72rem;">New submission</p>
        <h2 class="mb-0 fw-bold">Submit Credential Request</h2>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('requests.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Provider / Organization</label>
                    <input type="text" class="form-control" name="provider" value="Northwell Health" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Specialty</label>
                    <input type="text" class="form-control" name="specialty" value="Family Medicine" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">License Number</label>
                    <input type="text" class="form-control" name="license_number" placeholder="e.g. MD-2048-AZ">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Taxonomy</label>
                    <input type="text" class="form-control" name="taxonomy" placeholder="e.g. 207Q00000X">
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea class="form-control" name="notes" rows="5" placeholder="Add context for verification and documentation follow-up."></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('requests.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Request</button>
            </div>
        </form>
    </div>
</div>
@endsection