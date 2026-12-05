<?php

namespace App\Exports;

use App\Models\Posopnameitem;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Item yang sudah dihitung pada satu rak (opname_sub_location_id),
 * kolomnya sama dengan tabel di halaman opname/showitem.
 */
class ShowItemExport extends DefaultValueBinder implements WithCustomValueBinder, FromQuery, WithHeadings, WithMapping, WithColumnFormatting, ShouldAutoSize, WithStyles, WithTitle
{
    private int $no = 0;

    public function __construct(
        private string $opnameSubLocationId,
        private ?string $formNumber = null
    ) {
    }

    public function query()
    {
        return Posopnameitem::query()
            ->select('pos_opname_item.*')
            ->with('item', 'item.posunit')
            ->whereHas('posopnamesublocation', function ($q) {
                $q->where('opname_sub_location_id', $this->opnameSubLocationId);
            })
            ->orderBy('pos_opname_item.opname_item_id');
    }

    public function headings(): array
    {
        return ['No', 'SKU', 'Barcode', 'Nama barang', 'Satuan', 'Jumlah fisik'];
    }

    public function map($row): array
    {
        return [
            ++$this->no,
            (string) optional($row->item)->code,
            // Sama dengan tabel: catatan scan bila ada, selain itu barcode master
            (string) ($row->note ?? optional($row->item)->barcode ?? ''),
            optional($row->item)->name,
            optional(optional($row->item)->posunit)->unit,
            (float) $row->qty_real,
        ];
    }

    public function bindValue(Cell $cell, $value)
    {
        if (in_array($cell->getColumn(), ['B', 'C'], true) && $cell->getRow() > 1) {
            $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function columnFormats(): array
    {
        // SKU & barcode sebagai teks supaya tidak jadi 8.99E+12 atau kehilangan nol di depan
        return [
            'B' => NumberFormat::FORMAT_TEXT,
            'C' => NumberFormat::FORMAT_TEXT,
            'F' => '#,##0.0',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->freezePane('A2');

        return [1 => ['font' => ['bold' => true]]];
    }

    public function title(): string
    {
        // Nama sheet maks 31 karakter dan tanpa karakter khusus
        $name = preg_replace('/[\\\\\/\?\*\[\]:]/', '-', $this->formNumber ?: 'Item rak');

        return mb_substr($name, 0, 31);
    }
}
