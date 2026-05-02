@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-10 col-xl-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold text-dark">Forms Management</h1>
                <p class="text-secondary mb-0">List of all dynamic forms created.</p>
            </div>
            <a href="{{ route('forms.create') }}" class="btn btn-primary d-flex align-items-center px-4 py-2 shadow-sm fw-bold" style="background-color: #1877f2; border: none;">
                <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                New Form
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
                <svg class="me-2" width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr style="font-size: 11px; text-transform: uppercase; color: #65676b;">
                            <th class="px-3 py-2">Title</th>
                            <th class="px-3 py-2">Fields</th>
                            <th class="px-3 py-2">Created Date</th>
                            <th class="px-3 py-2 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($forms as $form)
                            <tr>
                                <td class="px-3 py-3 fw-semibold text-dark text-truncate" style="max-width: 250px;">{{ $form->title }}</td>
                                <td class="px-3 py-3">
                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 uppercase" style="font-size: 10px;">
                                        {{ $form->fields_count }} Fields
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-secondary small">{{ $form->created_at->format('M d, Y') }}</td>
                                <td class="px-3 py-3 text-end">
                                    <div class="d-flex justify-content-end gap-2 align-items-center">
                                        <a href="{{ route('forms.export', $form) }}" class="btn btn-sm btn-outline-success d-flex align-items-center gap-1 fw-bold" style="font-size: 11px;">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            EXCEL
                                        </a>
                                        <a href="{{ route('forms.entries', $form) }}" class="btn btn-sm btn-link text-success fw-bold text-decoration-none">Entries</a>
                                        <a href="{{ route('forms.show', $form) }}" class="btn btn-sm btn-link text-primary fw-bold text-decoration-none">Open</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-5 text-center">
                                    <div class="py-5">
                                        <svg class="text-secondary opacity-25 mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        <h3 class="h5 fw-bold text-dark">No forms yet</h3>
                                        <p class="text-secondary small mb-4">Get started by creating your first form.</p>
                                        <a href="{{ route('forms.create') }}" class="btn btn-primary px-4 fw-bold">Create Form</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
