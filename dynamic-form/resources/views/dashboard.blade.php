@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold text-dark">Dashboard Overview</h1>
    <p class="text-secondary">Welcome back! Here's what's happening with your forms.</p>
</div>

<!-- Stats Grid -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center p-4">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4a3 3 0 00-3 3v6a3 3 0 003 3h10a3 3 0 003-3V7a3 3 0 00-3-3H5zm-1 9v-1h5v2H5a1 1 0 01-1-1zm7 1h4a1 1 0 001-1v-1h-5v2zm0-4h5V8h-5v2zM9 8H4v2h5V8z"></path></svg>
                </div>
                <div>
                    <p class="small text-muted fw-bold mb-0 text-uppercase">Total Forms</p>
                    <p class="h4 fw-bold mb-0 text-dark">{{ $stats['total_forms'] }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center p-4">
                <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path></svg>
                </div>
                <div>
                    <p class="small text-muted fw-bold mb-0 text-uppercase">Total Entries</p>
                    <p class="h4 fw-bold mb-0 text-dark">{{ $stats['total_entries'] }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center p-4">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                </div>
                <div class="d-flex align-items-center justify-content-between flex-grow-1">
                    <div>
                        <p class="small text-muted fw-bold mb-0 text-uppercase">Quick Action</p>
                        <h2 class="h5 fw-bold mb-0 text-dark">Create New Form</h2>
                    </div>
                    <a href="{{ route('forms.create') }}" class="btn btn-primary px-4 fw-bold shadow-sm" style="background-color: #1877f2; border: none;">
                        Start Building
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Forms Card -->
<div class="row">
    <div class="col-lg-9 col-xl-8">
        <div class="card border-0 shadow-sm overflow-hidden">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold mb-0 text-dark">Recent Forms</h2>
        <a href="{{ route('forms.index') }}" class="small fw-semibold text-primary text-decoration-none">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr style="font-size: 11px; text-transform: uppercase; color: #65676b;">
                    <th class="px-3 py-2">Title</th>
                    <th class="px-3 py-2">Fields</th>
                    <th class="px-3 py-2 text-nowrap">Created</th>
                    <th class="px-3 py-2 text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stats['recent_forms'] as $form)
                    <tr>
                        <td class="px-3 py-2 fw-semibold text-dark text-truncate" style="max-width: 200px;">{{ $form->title }}</td>
                        <td class="px-3 py-2 text-secondary small">{{ $form->fields_count }} fields</td>
                        <td class="px-3 py-2 text-secondary small text-nowrap">{{ $form->created_at->diffForHumans() }}</td>
                        <td class="px-3 py-2 text-end">
                            <div class="d-flex justify-content-end gap-2 align-items-center">
                                <a href="{{ route('forms.export', $form) }}" class="btn btn-sm btn-outline-success d-flex align-items-center gap-1 fw-bold" style="font-size: 11px;">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    EXCEL
                                </a>
                                <a href="{{ route('forms.show', $form) }}" class="btn btn-sm btn-link fw-bold text-decoration-none">Open</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-5 text-center text-muted fst-italic">No forms created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
