<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CompaniesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $companies;

    public function __construct($companies)
    {
        $this->companies = $companies;
    }

    public function collection()
    {
        return $this->companies;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Employees Count',
            'Created At',
        ];
    }

    public function map($company): array
    {
        return [
            $company->id,
            $company->name,
            $company->employees_count ?? 0,
            $company->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
