<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserExport implements FromCollection, WithHeadings, WithMapping
{
    private $index = 0;

    public function collection()
    {
        // Custom order: admin -> staff -> user
        return User::orderByRaw("FIELD(role, 'admin', 'staff', 'user') ASC")->get();
    }

    public function map($user): array
    {
        return [
            ++$this->index,
            $user->name,
            $user->email,
            $user->role,
            $user->created_at->format('d-m-Y'),
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Email',
            'Role',
            'Tanggal Bergabung',
        ];
    }
}
