<?php

namespace App\Exports;

use App\Models\Appointment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AppointmentsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Appointment::with(['user', 'staff'])->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'User Name',
            'User Email',
            'Staff Name',
            'Date',
            'Time',
            'Status',
            'Notes',
            'Created At',
        ];
    }

    /**
     * @param Appointment $appointment
     * @return array
     */
    public function map($appointment): array
    {
        return [
            $appointment->id,
            $appointment->user->name,
            $appointment->user->email,
            $appointment->staff ? $appointment->staff->name : 'N/A',
            $appointment->date->format('Y-m-d'),
            $appointment->time,
            ucfirst($appointment->status),
            $appointment->notes ?? 'N/A',
            $appointment->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
