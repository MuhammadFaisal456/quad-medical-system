<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CredentialRequestController extends Controller
{
    public function index(): View
    {
        $requests = [
            [
                'id' => 101,
                'provider' => 'Northwell Health',
                'specialty' => 'Family Medicine',
                'status' => 'Pending',
                'submitted_at' => '2026-11-01',
            ],
            [
                'id' => 102,
                'provider' => 'Memorial Sloan Kettering',
                'specialty' => 'Oncology',
                'status' => 'Approved',
                'submitted_at' => '2026-10-28',
            ],
            [
                'id' => 103,
                'provider' => 'Cleveland Clinic',
                'specialty' => 'Cardiology',
                'status' => 'Needs Review',
                'submitted_at' => '2026-10-18',
            ],
        ];

        return view('requests.index', compact('requests'));
    }

    public function create(): View
    {
        return view('requests.create');
    }

    public function store(Request $request): RedirectResponse
    {
        return redirect()->route('requests.index')->with('success', 'Credential request submitted successfully.');
    }

    public function show($id): View
    {
        $request = [
            'id' => $id,
            'provider' => 'Northwell Health',
            'specialty' => 'Family Medicine',
            'status' => 'Pending',
            'submitted_at' => '2026-11-01',
            'license_number' => 'MD-2048-AZ',
            'taxonomy' => '207Q00000X',
            'notes' => 'Documents uploaded and awaiting peer verification.',
        ];

        return view('requests.show', compact('request'));
    }

    public function edit($id): View
    {
        $request = [
            'id' => $id,
            'provider' => 'Northwell Health',
            'specialty' => 'Family Medicine',
            'status' => 'Pending',
            'license_number' => 'MD-2048-AZ',
            'taxonomy' => '207Q00000X',
            'notes' => 'Documents uploaded and awaiting peer verification.',
        ];

        return view('requests.edit', compact('request'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        return redirect()->route('requests.show', $id)->with('success', 'Credential request updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        return redirect()->route('requests.index')->with('success', 'Credential request removed.');
    }
}