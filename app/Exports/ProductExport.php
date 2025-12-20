<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Product::orderBy('created_at', 'DESC')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Category',
            'Image',
            'Deskripsi',
            'Status Aktif'
        ];
    }

    public function map($product): array
    {
        return [
            ++$this->key,
            $product->name,
            $product->category,
            asset("storage") . '/' . $product->image,
            $product->description,
            $product->actived == 1 ? 'Aktif' : 'Non-Aktif'
        ];
    }
}
