<?php

namespace App\Exports;

use App\Models\Form;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class FormEntriesExport implements FromCollection, WithHeadings, WithMapping, WithDrawings, WithStyles
{
    protected $form;
    protected $entries;

    public function __construct(Form $form)
    {
        $this->form = $form;
        // Pre-fetch entries to avoid multiple queries
        $this->entries = $this->form->entries()->with('values')->get();
    }

    public function collection()
    {
        return $this->entries;
    }

    public function headings(): array
    {
        $headers = ['Submission Date'];
        foreach ($this->form->fields as $field) {
            $headers[] = $field->label;
        }
        return $headers;
    }

    public function map($entry): array
    {
        $row = [$entry->created_at->format('Y-m-d H:i:s')];
        
        foreach ($this->form->fields as $field) {
            if ($field->type === 'file') {
                // Return empty string for images so they don't overlap with text
                $row[] = '';
            } else {
                $valueRecord = $entry->values->firstWhere('form_field_id', $field->id);
                $row[] = $valueRecord ? $valueRecord->value : '-';
            }
        }

        return $row;
    }

    public function drawings()
    {
        $drawings = [];
        $fields = $this->form->fields;

        foreach ($this->entries as $rowIndex => $entry) {
            $actualRow = $rowIndex + 2; // +1 for 1-based, +1 for header
            
            foreach ($fields as $colIndex => $field) {
                if ($field->type === 'file') {
                    $valueRecord = $entry->values->firstWhere('form_field_id', $field->id);
                    
                    if ($valueRecord && $valueRecord->value) {
                        $path = storage_path('app/public/' . $valueRecord->value);
                        
                        if (file_exists($path)) {
                            $drawing = new Drawing();
                            $drawing->setName($field->label);
                            $drawing->setDescription($field->label);
                            $drawing->setPath($path);
                            $drawing->setHeight(50);
                            // Column A is 1, so field at index 0 is Column B (2)
                            $coordinates = Coordinate::stringFromColumnIndex($colIndex + 2) . $actualRow;
                            $drawing->setCoordinates($coordinates);
                            $drawing->setOffsetX(5);
                            $drawing->setOffsetY(5);
                            $drawings[] = $drawing;
                        }
                    }
                }
            }
        }

        return $drawings;
    }

    public function styles(Worksheet $sheet)
    {
        $count = $this->entries->count();
        // Set row height for all data rows to accommodate images
        for ($i = 2; $i <= $count + 1; $i++) {
            $sheet->getRowDimension($i)->setRowHeight(60);
        }

        // Auto size for date column
        $sheet->getColumnDimension('A')->setAutoSize(true);
        
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
