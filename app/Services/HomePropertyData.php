<?php
namespace App\Services;
use App\Models\Property;
use Illuminate\Http\Request;
class HomePropertyData
{
    public function get(Request $request): array
    {
        $properties = Property::published()->get();
        $filters = [
            'location' => trim((string) $request->query('location', '')),
            'type' => trim((string) $request->query('type', '')),
            'bedrooms' => trim((string) $request->query('bedrooms', '')),
            'max_price' => trim((string) $request->query('max_price', '')),
        ];

        $featured = $properties
            ->when($filters['location'] !== '', fn ($items) => $items->where('area', $filters['location']))
            ->when($filters['type'] !== '', fn ($items) => $items->where('type', $filters['type']))
            ->when($filters['bedrooms'] !== '', fn ($items) => $items->filter(fn ($property) => $property['bedrooms'] >= (int) $filters['bedrooms']))
            ->when($filters['max_price'] !== '', fn ($items) => $items->filter(fn ($property) => $property['price'] <= (int) $filters['max_price']))
            ->sortByDesc(fn (Property $property) => $property->published_at?->timestamp ?? $property->created_at->timestamp)
            ->take(4);

        return [
            'featuredProperties' => $featured->values(),
            'filters' => $filters,
            'locations' => $properties->pluck('area')->unique()->sort()->values(),
            'types' => $properties->where('is_commercial', false)->pluck('type')->unique()->sort()->values(),
        ];
    }
}


