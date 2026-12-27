<?php

namespace App\Exports;

use App\Models\Farmer;
use App\Models\Crop;
use App\Models\Field;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        $data = [];

        foreach (Farmer::all() as $farmer) {
            $data[] = [
                'Farmer',
                $farmer->name,
                $farmer->phone,
                $farmer->email,
                $farmer->address,
            ];
        }

        foreach (Crop::all() as $crop) {
            $data[] = [
                'Crop',
                $crop->name,
                $crop->type,
                $crop->season,
                $crop->description,
            ];
        }

        foreach (Field::with('farmer')->get() as $field) {
            $data[] = [
                'Field',
                $field->name,
                $field->location,
                $field->area,
                $field->farmer->name ?? 'Not Assigned',
            ];
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'Type',
            'Name',
            'Phone / Location',
            'Email / Area',
            'Address / Details',
        ];
    }
}
