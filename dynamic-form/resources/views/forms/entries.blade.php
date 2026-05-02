@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark">Entries for: {{ $form->title }}</h1>
        <p class="text-secondary mb-0">Review all submitted responses for this form.</p>
    </div>
    <a href="{{ route('forms.export', $form) }}" class="btn btn-primary d-flex align-items-center px-4 py-2 shadow-sm fw-bold" style="background-color: #1877f2; border: none;">
        <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        Export to Excel
    </a>
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr style="font-size: 11px; text-transform: uppercase; color: #65676b;">
                    <th class="px-4 py-3">Submitted At</th>
                    @foreach($form->fields as $field)
                        <th class="px-4 py-3">{{ $field->label }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($form->entries as $entry)
                    <tr>
                        <td class="px-4 py-4 text-dark font-medium">
                            {{ $entry->created_at->format('M d, Y H:i') }}
                        </td>
                        @foreach($form->fields as $field)
                            @php
                                $valueRecord = $entry->values->firstWhere('form_field_id', $field->id);
                                $value = $valueRecord ? $valueRecord->value : '-';
                            @endphp
                            <td class="px-4 py-4">
                                @if($field->type === 'file' && $value !== '-')
                                    <a href="{{ asset('storage/' . $value) }}" target="_blank" class="btn btn-sm btn-link text-primary fw-bold text-decoration-none d-flex align-items-center">
                                        <svg class="me-1" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                        View
                                    </a>
                                @else
                                    <span class="text-secondary">{{ $value }}</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $form->fields->count() + 1 }}" class="px-4 py-5 text-center text-muted fst-italic">
                            No entries found for this form yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
