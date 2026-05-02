<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Form;
use App\Models\FormField;
use App\Models\FormEntry;
use App\Models\EntryValue;

use App\Exports\FormEntriesExport;
use Maatwebsite\Excel\Facades\Excel;

class FormController extends Controller
{
    public function index()
    {
        $forms = Form::withCount('fields')->latest()->get();
        return view('forms.index', compact('forms'));
    }

    public function create()
    {
        return view('forms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fields' => 'required|array|min:1',
            'fields.*.label' => 'required|string|max:255',
            'fields.*.type' => 'required|in:text,date,file',
            'fields.*.is_required' => 'boolean',
        ]);

        $form = Form::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
        ]);

        foreach ($validated['fields'] as $index => $fieldData) {
            $form->fields()->create([
                'label' => $fieldData['label'],
                'type' => $fieldData['type'],
                'is_required' => $fieldData['is_required'] ?? false,
                'order' => $index,
            ]);
        }

        return redirect()->route('forms.index')->with('success', 'Form created successfully!');
    }

    public function show(Form $form)
    {
        $form->load('fields');
        return view('forms.show', compact('form'));
    }

    public function submitResponse(Request $request, Form $form)
    {
        $rules = [];
        foreach ($form->fields as $field) {
            $fieldRule = $field->is_required ? 'required' : 'nullable';
            
            if ($field->type === 'file') {
                $fieldRule .= '|file|max:10240'; // max 10MB
            } elseif ($field->type === 'date') {
                $fieldRule .= '|date';
            } else {
                $fieldRule .= '|string';
            }
            
            $rules["responses.{$field->id}"] = $fieldRule;
        }

        $validated = $request->validate($rules);

        $entry = FormEntry::create([
            'form_id' => $form->id,
        ]);

        foreach ($form->fields as $field) {
            $value = $request->input("responses.{$field->id}");
            
            if ($field->type === 'file' && $request->hasFile("responses.{$field->id}")) {
                $path = $request->file("responses.{$field->id}")->store('submissions', 'public');
                $value = $path;
            }

            if ($value !== null) {
                EntryValue::create([
                    'form_entry_id' => $entry->id,
                    'form_field_id' => $field->id,
                    'value' => $value,
                ]);
            }
        }

        return redirect()->route('forms.show', $form)->with('success', 'Thank you! Your response has been saved successfully.');
    }

    public function entries(Form $form)
    {
        $form->load(['fields', 'entries.values.field']);
        return view('forms.entries', compact('form'));
    }

    public function export(Form $form)
    {
        $fileName = str($form->title)->slug() . '-entries-' . now()->format('Y-m-d') . '.xlsx';
        return Excel::download(new FormEntriesExport($form), $fileName);
    }

    public function dashboard()
    {
        $stats = [
            'total_forms' => Form::count(),
            'total_entries' => FormEntry::count(),
            'recent_forms' => Form::withCount('fields')->latest()->take(5)->get(),
        ];
        
        return view('dashboard', compact('stats'));
    }
}
