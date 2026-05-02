@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="text-center mb-5">
                <h1 class="h2 fw-bold text-dark">{{ $form->title }}</h1>
                @if($form->description)
                    <p class="text-muted mt-2">{{ $form->description }}</p>
                @endif
            </div>

            @if(session('success'))
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-5 text-center">
                        <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center mb-4" style="width: 64px; height: 64px;">
                            <svg width="32" height="32" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        </div>
                        <h3 class="h4 fw-bold mb-1">Success!</h3>
                        <p class="text-muted">{{ session('success') }}</p>
                        
                        <div class="d-grid gap-2 mt-4">
                            <a href="{{ route('forms.show', $form) }}" class="btn btn-primary fw-bold py-3">Submit Another Response</a>
                            <a href="{{ route('dashboard') }}" class="btn btn-light fw-bold py-3">Back to Dashboard</a>
                        </div>
                    </div>
                </div>
            @else
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('forms.responses.store', $form) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            @foreach($form->fields as $field)
                                <div class="mb-4">
                                    <label for="field_{{ $field->id }}" class="form-label fw-bold text-secondary small text-uppercase">
                                        {{ $field->label }}
                                        @if($field->is_required)
                                            <span class="text-danger">*</span>
                                        @endif
                                    </label>
                                    
                                    @if($field->type === 'text')
                                        <input type="text" name="responses[{{ $field->id }}]" id="field_{{ $field->id }}" 
                                            {{ $field->is_required ? 'required' : '' }}
                                            class="form-control py-2.5">
                                    
                                    @elseif($field->type === 'date')
                                        <input type="date" name="responses[{{ $field->id }}]" id="field_{{ $field->id }}" 
                                            {{ $field->is_required ? 'required' : '' }}
                                            class="form-control py-2.5">
                                    
                                    @elseif($field->type === 'file')
                                        <input type="file" name="responses[{{ $field->id }}]" id="field_{{ $field->id }}" 
                                            {{ $field->is_required ? 'required' : '' }}
                                            class="form-control py-2.5">
                                    @endif
                                </div>
                            @endforeach

                            <div class="pt-4 border-top">
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm" style="background-color: #1877f2; border: none;">
                                    Submit Response
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
