@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-uppercase text-muted fw-semibold mb-2" style="letter-spacing: 0.12em; font-size: 0.72rem;">Credential queue</p>
        <h2 class="mb-0 fw-bold">My Requests</h2>
    </div>
    <a href="{{ route('requests.create') }}" class="btn btn-primary px-4">Submit Request</a>
</div>

@if (session('success'))
    <div class="alert alert-success shadow-sm border-0 mb-4">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Request ID</th>
                        <th scope="col">Provider</th>
                        <th scope="col">Specialty</th>
                        <th scope="col">Submitted</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requests as $request)
                        <tr>
                            <td>#{{ $request['id'] }}</td>
                            <td>{{ $request['provider'] }}</td>
                            <td>{{ $request['specialty'] }}</td>
                            <td>{{ \Carbon\Carbon::parse($request['submitted_at'])->format('M d, Y') }}</td>
                            <td>
                                @php
                                    $statusClass = match ($request['status']) {
                                        'Approved' => 'bg-success',
                                        'Pending' => 'bg-warning text-dark',
                                        default => 'bg-danger',
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }} rounded-pill">{{ $request['status'] }}</span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('requests.show', $request['id']) }}" class="btn btn-outline-primary">View</a>
                                    <a href="{{ route('requests.edit', $request['id']) }}" class="btn btn-outline-secondary">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection