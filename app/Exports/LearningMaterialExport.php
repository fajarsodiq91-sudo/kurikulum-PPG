<?php

namespace App\Exports;

use App\Models\LearningMaterial;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class LearningMaterialExport implements FromQuery, WithColumnFormatting, WithHeadings, WithMapping
{
    public function query(): Builder
    {
        return LearningMaterial::query()
            ->with(['materialChapter.materialCategory.classGrade', 'materialChapter.materialCategory.semester', 'academicYear'])
            ->orderBy('material_chapter_id')
            ->orderBy('sort_order');
    }

    public function headings(): array
    {
        return [
            'class_grade_code',
            'semester_code',
            'category_name',
            'category_code',
            'chapter_name',
            'chapter_code',
            'material_title',
            'material_code',
            'jenis',
            'week_number',
            'academic_year_code',
            'description',
            'is_active',
        ];
    }

    /**
     * Force these code-like columns to Text format so Excel never silently reinterprets
     * purely numeric codes (e.g. class grade code "0" vs "00") as numbers when the
     * exported file is edited and re-saved, which would break the code lookup on import.
     *
     * @return array<string, string>
     */
    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT,
            'B' => NumberFormat::FORMAT_TEXT,
            'D' => NumberFormat::FORMAT_TEXT,
            'F' => NumberFormat::FORMAT_TEXT,
            'H' => NumberFormat::FORMAT_TEXT,
            'I' => NumberFormat::FORMAT_TEXT,
            'K' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function map($material): array
    {
        $category = $material->materialChapter->materialCategory;

        return [
            $category->classGrade?->code,
            $category->semester?->code,
            $category->name,
            $category->code,
            $material->materialChapter->name,
            $material->materialChapter->code,
            $material->title,
            $material->code,
            $material->jenis,
            $material->week_number,
            $material->academicYear?->code,
            $material->description,
            $material->is_active ? 1 : 0,
        ];
    }
}
