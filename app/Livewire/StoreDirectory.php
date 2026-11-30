<?php

namespace App\Livewire;

use App\Models\Tenant;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.customer')]
class StoreDirectory extends Component
{
    #[Url(except: '')]
    public string $search = '';

    #[Url(except: 'Semua')]
    public string $city = 'Semua';

    #[Url(except: false)]
    public bool $openOnly = false;

    #[Url(except: 'recommended')]
    public string $sortBy = 'recommended';

    public ?int $selectedStoreId = null;

    public bool $showHowModal = false;

    public function selectCity(string $city): void
    {
        $this->city = $city;
    }

    public function toggleOpenOnly(): void
    {
        $this->openOnly = ! $this->openOnly;
    }

    public function clearSearch(): void
    {
        $this->search = '';
    }

    public function resetAllFilters(): void
    {
        $this->reset(['search', 'city', 'openOnly', 'sortBy']);
    }

    public function openStoreModal(int $storeId): void
    {
        $this->selectedStoreId = $storeId;
    }

    public function closeStoreModal(): void
    {
        $this->selectedStoreId = null;
    }

    public function toggleHowModal(bool $state): void
    {
        $this->showHowModal = $state;
    }

    public function render()
    {
        $hasCityColumn = Schema::hasColumn('tenants', 'city');
        $hasAddressColumn = Schema::hasColumn('tenants', 'address');
        $hasIsOpenColumn = Schema::hasColumn('tenants', 'is_open');
        $hasOpenHoursColumn = Schema::hasColumn('tenants', 'open_hours');

        $cities = collect();
        if ($hasCityColumn) {
            $cities = Tenant::query()
                ->where('status', 'active')
                ->whereNotNull('city')
                ->where('city', '!=', '')
                ->distinct()
                ->orderBy('city')
                ->pluck('city');
        }

        $query = Tenant::query()
            ->where('status', 'active')
            ->withCount(['products', 'reviews'])
            ->withAvg('reviews', 'rating')
            ->with([
                'products' => fn ($q) => $q->latest()->limit(3),
            ]);

        if (filled($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term, $hasCityColumn, $hasAddressColumn) {
                $q->where('name', 'like', $term)
                    ->orWhere('slug', 'like', $term);

                if ($hasCityColumn) {
                    $q->orWhere('city', 'like', $term);
                }
                if ($hasAddressColumn) {
                    $q->orWhere('address', 'like', $term);
                }

                $q->orWhereHas('products', fn ($pq) => $pq->where('name', 'like', $term));
            });
        }

        if ($this->city !== 'Semua' && $hasCityColumn) {
            $query->where('city', $this->city);
        }

        if ($this->openOnly && $hasIsOpenColumn) {
            $query->where('is_open', true);
        }

        match ($this->sortBy) {
            'items' => $query->orderByDesc('products_count'),
            'name' => $query->orderBy('name'),
            default => $query->latest(),
        };

        $stores = $query->get();

        $selectedStore = $this->selectedStoreId
            ? Tenant::query()
                ->where('status', 'active')
                ->withCount('products')
                ->with(['products' => fn ($q) => $q->limit(5)])
                ->find($this->selectedStoreId)
            : null;

        return view('livewire.store-directory', [
            'stores' => $stores,
            'cities' => $cities,
            'selectedStore' => $selectedStore,
            'hasCityColumn' => $hasCityColumn,
            'hasAddressColumn' => $hasAddressColumn,
            'hasIsOpenColumn' => $hasIsOpenColumn,
            'hasOpenHoursColumn' => $hasOpenHoursColumn,
        ]);
    }
}
