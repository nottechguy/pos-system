@extends('layouts.dashboard')

@section('content')
<div class="dashboard-header">
    <div class="dashboard-header__meta">
        <h2>Configuración Masiva de Costos y Precios</h2>
        <p>Asigna costo y precio de venta a los productos con valores faltantes o en cero.</p>
    </div>
    <div class="dashboard-header__actions">
        <x-bmdc-button type="link" href="{{ route('admin.products.index') }}" variant="outlined">
            Volver a Productos
        </x-bmdc-button>
    </div>
</div>

<div class="form-panel">
    <form action="{{ route('admin.products.bulk_pricing.store') }}" method="POST">
        @csrf

        <div class="form-group" style="max-width: 320px; margin-bottom: 20px;">
            <label for="price_list_id">Lista de Precios *</label>
            <select name="price_list_id" id="price_list_id" class="form-control" required>
                @foreach($priceLists as $list)
                    <option value="{{ $list->id }}" {{ (int) old('price_list_id', $defaultPriceList?->id) === $list->id ? 'selected' : '' }}>
                        {{ $list->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>SKU</th>
                    <th>Costo ($)</th>
                    <th>Precio Venta ($)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $index => $product)
                    @php
                        $priceRow = $product->prices->firstWhere('price_list_id', $defaultPriceList?->id) ?? $product->prices->first();
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $product->id }}">
                        </td>
                        <td>{{ $product->sku }}</td>
                        <td>
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="items[{{ $index }}][cost_price]"
                                class="form-control"
                                value="{{ old("items.$index.cost_price", $priceRow?->cost_price) }}"
                                placeholder="0.00"
                                style="width: 130px;"
                            >
                        </td>
                        <td>
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="items[{{ $index }}][sale_price]"
                                class="form-control"
                                value="{{ old("items.$index.sale_price", $priceRow?->sale_price) }}"
                                placeholder="0.00"
                                style="width: 130px;"
                            >
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 20px;">
                            No hay productos pendientes de costo o precio.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 20px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px;">
            @if($products->total() > 0)
                <div style="font-size: 0.9rem; color: var(--text-muted, #4b5563);">
                    Mostrando <strong>{{ $products->firstItem() }}–{{ $products->lastItem() }}</strong> de <strong>{{ number_format($products->total()) }}</strong> {{ $products->total() === 1 ? 'producto' : 'productos' }}
                </div>
            @else
                <div style="font-size: 0.9rem; color: var(--text-muted, #4b5563);">
                    0 productos
                </div>
            @endif

            <div>
                {{ $products->links('partials.custom-pagination') }}
            </div>
        </div>

        @if($products->count() > 0)
            <div class="form-group form-group-send" style="margin-top: 20px;">
                <x-bmdc-button type="submit" variant="raised">Guardar Costos y Precios</x-bmdc-button>
            </div>
        @endif
    </form>
</div>
@endsection