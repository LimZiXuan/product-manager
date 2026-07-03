<?php

namespace App\Exports;

use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(
        private readonly ?string $status = null,
        private readonly ?int $categoryId = null,
    ) {}

    public function collection(): Collection
    {
        return Product::query()
            ->with('category')
            ->when($this->status === 'enabled', function ($query) {
                return $query->where('enabled', true);
            })
            ->when($this->status === 'disabled', function ($query) {
                return $query->where('enabled', false);
            })
            ->when($this->categoryId, function ($query) {
                return $query->where('category_id', $this->categoryId);
            })
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return ['ID', 'Name', 'Category', 'Description', 'Price', 'Stock', 'Status', 'Created At'];
    }

    public function map($product): array
    {
        return [
            $product->id,
            $product->name,
            $product->category?->name,
            $product->description,
            $product->price,
            $product->stock,
            $product->enabled ? 'Enabled' : 'Disabled',
            $product->created_at?->toDateTimeString(),
        ];
    }
}
