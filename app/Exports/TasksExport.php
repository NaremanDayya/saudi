<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TasksExport implements FromCollection, WithHeadings, WithMapping
{
    protected $tasks;

    public function __construct($tasks)
    {
        $this->tasks = $tasks;
    }

    public function collection()
    {
        return $this->tasks;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Choices',
            'Created At',
        ];
    }

    public function map($task): array
    {
        return [
            $task->id,
            $task->name,
            implode(', ', $task->choices ?? []),
            $task->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
