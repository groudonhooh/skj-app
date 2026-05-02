@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold text-dark">Create New Form</h1>
    <p class="text-secondary">Design your dynamic data collection form.</p>
</div>

<form action="{{ route('forms.store') }}" method="POST">
    @csrf
    
    <div class="row g-4">
        <!-- Main Form Settings -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h3 class="h6 fw-bold text-dark mb-4 border-bottom pb-3">General Information</h3>
                    <div class="mb-3">
                        <label for="title" class="form-label fw-bold text-secondary small">Form Title</label>
                        <input type="text" name="title" id="title" required placeholder="e.g. Employee Feedback" class="form-control py-2.5">
                    </div>
                    <div class="mb-0">
                        <label for="description" class="form-label fw-bold text-secondary small">Description</label>
                        <textarea name="description" id="description" rows="3" placeholder="Explain the purpose of this form..." class="form-control py-2.5"></textarea>
                    </div>
                </div>
            </div>

            <!-- Fields Card -->
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center border-bottom">
                    <h3 class="h6 fw-bold mb-0 text-dark">Form Fields</h3>
                    <button type="button" id="add-field" class="btn btn-sm btn-primary fw-bold px-3">
                        Add Field
                    </button>
                </div>
                <div id="fields-container" class="card-body p-4 space-y-3">
                    <!-- Initial Field -->
                    <div class="field-item p-4 bg-light border rounded-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-secondary text-uppercase" style="font-size: 10px;">Field Definition</span>
                            <button type="button" class="remove-field btn btn-link p-0 text-muted">
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">Label</label>
                                <input type="text" name="fields[0][label]" required class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">Type</label>
                                <select name="fields[0][type]" class="form-select">
                                    <option value="text">Text Input</option>
                                    <option value="date">Date Picker</option>
                                    <option value="file">File Upload</option>
                                </select>
                            </div>
                            <div class="col-12 mt-2">
                                <div class="form-check">
                                    <input type="checkbox" name="fields[0][is_required]" value="1" class="form-check-input" id="required_0">
                                    <label class="form-check-label fw-bold text-secondary small text-uppercase" for="required_0">Required Field</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Actions -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h3 class="h6 fw-bold text-dark mb-4 text-uppercase tracking-wider">Publishing</h3>
                <div class="d-grid gap-3">
                    <button type="submit" class="btn btn-primary py-3 fw-bold shadow-sm" style="background-color: #1877f2; border: none;">
                        Save and Publish
                    </button>
                    <a href="{{ route('forms.index') }}" class="btn btn-light py-3 fw-bold">
                        Cancel
                    </a>
                </div>
            </div>
            
            <div class="alert alert-info border-0 shadow-sm mb-0">
                <h4 class="h6 fw-bold text-primary mb-2">Pro Tip</h4>
                <p class="small text-muted mb-0">
                    You can add as many fields as you need. Data will be automatically organized in your dashboard.
                </p>
            </div>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('fields-container');
        const addButton = document.getElementById('add-field');
        let fieldIndex = 1;

        addButton.addEventListener('click', function() {
            const fieldHtml = `
                <div class="field-item p-4 bg-light border rounded-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-secondary text-uppercase" style="font-size: 10px;">Field Definition</span>
                        <button type="button" class="remove-field btn btn-link p-0 text-muted">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Label</label>
                            <input type="text" name="fields[${fieldIndex}][label]" required class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Type</label>
                            <select name="fields[${fieldIndex}][type]" class="form-select">
                                <option value="text">Text Input</option>
                                <option value="date">Date Picker</option>
                                <option value="file">File Upload</option>
                            </select>
                        </div>
                        <div class="col-12 mt-2">
                            <div class="form-check">
                                <input type="checkbox" name="fields[${fieldIndex}][is_required]" value="1" class="form-check-input" id="required_${fieldIndex}">
                                <label class="form-check-label fw-bold text-secondary small text-uppercase" for="required_${fieldIndex}">Required Field</label>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', fieldHtml);
            fieldIndex++;
        });

        container.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.remove-field');
            if (removeBtn) {
                const items = container.querySelectorAll('.field-item');
                if (items.length > 1) {
                    removeBtn.closest('.field-item').remove();
                } else {
                    alert('At least one field is required.');
                }
            }
        });
    });
</script>
@endsection
