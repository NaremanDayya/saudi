<?php

namespace App\Exports;

use App\Models\Company;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CompaniesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Company::withCount('employees')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Company Name',
            'Employees Count',
            'Created At',
        ];
    }

    public function map($company): array
    {
        return [
            $company->id,
            $company->name,
            $company->employees_count,
            $company->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
