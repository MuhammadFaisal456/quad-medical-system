@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-uppercase text-muted fw-semibold mb-2" style="letter-spacing: 0.12em; font-size: 0.72rem;">Operations overview</p>
        <h2 class="mb-0 fw-bold">Medical Credentialing Dashboard</h2>
    </div>
    <a href="{{ route('requests.create') }}" class="btn btn-primary px-4">New request</a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Pending Requests</span>
                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">Live</span>
                </div>
                <h3 class="fw-bold mb-0">{{ $pendingCount }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Approved</span>
                    <span class="badge rounded-pill bg-success-subtle text-success-emphasis">Verified</span>
                </div>
                <h3 class="fw-bold mb-0">{{ $approvedCount }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Rejected</span>
                    <span class="badge rounded-pill bg-danger-subtle text-danger-emphasis">Action needed</span>
                </div>
                <h3 class="fw-bold mb-0">{{ $rejectedCount }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mt-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold">Recent activity</h5>
            <a href="{{ route('requests.index') }}" class="btn btn-link text-decoration-none p-0">View all</a>
        </div>

        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th scope="col">Provider</th>
                        <th scope="col">Specialty</th>
                        <th scope="col">Status</th>
                        <th scope="col">Updated</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Northwell Health</td>
                        <td>Family Medicine</td>
                        <td><span class="badge bg-warning text-dark">Pending</span></td>
                        <td>2 days ago</td>
                    </tr>
                    <tr>
                        <td>Memorial Sloan Kettering</td>
                        <td>Oncology</td>
                        <td><span class="badge bg-success">Approved</span></td>
                        <td>5 days ago</td>
                    </tr>
                    <tr>
                        <td>Cleveland Clinic</td>
                        <td>Cardiology</td>
                        <td><span class="badge bg-danger">Needs review</span></td>
                        <td>1 week ago</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection