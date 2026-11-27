@extends('layouts.dashboard')

@push('scripts')
<script src="{{ asset('js/modules/products_module.js') }}"></script>
<script src="{{ asset('js/modules/scanner_module.js') }}"></script>

<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        var token = document.getElementById('csrf_token').content;
        requireModule('ProductAsyncSearch').init("{{ route('admin.products.scan_search') }}", token);
    });

    function toggleFilterPanel() {
        var panel = document.getElementById('product_filter_panel');
        panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
    }
</script>
@endpush

@section('content')
<div class="dashboard-header">
    <div class="dashboard-header__meta">
        <h2>{{ __('messages.dashboard.products.headline') }}</h2>
        <p>{{ __('messages.dashboard.products.description') }}</p>
    </div>

    <div class="dashboard-header__actions">

    @if($missingPriceToolEnabled ?? false)
        <div class="dashboard-header__bulk-pricing">

            <x-bmdc-icon-button href="{{ route('admin.products.index', array_merge(request()->query(), ['missing_price' => request('missing_price') ? null : 1])) }}" aria-label="{{ request('missing_price') ? 'Ver Todos los Productos' : 'Productos Sin Costo / Precio' }}" title="{{ request('missing_price') ? 'Ver Todos los Productos' : 'Productos Sin Costo / Precio' }}">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="24px" width="24px" fill="#000000"><path d="M2,20V4H22V20H2Zm2-2H20V6H4V18Zm0,0V6V18Zm4-1h2V16h1q0.43,0 0.71-0.29T12,15V12q0-0.43-0.29-0.71T11,11H8V10h4V8H10V7H8V8H7Q6.58,8 6.29,8.29T6,9v3q0,0.42 0.29,0.71T7,13h3v1H6v2H8v1Zm8-0.75l2-2H14l2,2ZM14,10h4L16,8l-2,2Z"/></svg>
            </x-bmdc-icon-button>

            <x-bmdc-icon-button href="{{ route('admin.products.bulk_pricing.index', ['missing_price' => 1]) }}" aria-label="Configurar Costos y Precios" title="Configurar Costos y Precios">
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="#000000"><path d="M0 0h24v24H0V0z" fill="none"></path><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.31-8.86c-1.77-.45-2.34-.94-2.34-1.67 0-.84.79-1.43 2.1-1.43 1.38 0 1.9.66 1.94 1.64h1.71c-.05-1.34-.87-2.57-2.49-2.97V5H10.9v1.69c-1.51.32-2.72 1.3-2.72 2.81 0 1.79 1.49 2.69 3.66 3.21 1.95.46 2.34 1.15 2.34 1.87 0 .53-.39 1.39-2.1 1.39-1.6 0-2.23-.72-2.32-1.64H8.04c.1 1.7 1.36 2.66 2.86 2.97V19h2.34v-1.67c1.52-.29 2.72-1.16 2.73-2.77-.01-2.2-1.9-2.96-3.66-3.42z"></path></svg>
            </x-bmdc-icon-button>
        </div>
    @endif

        <x-bmdc-button type="link" href="{{ route('admin.products.create') }}" variant="unelevated">
                <x-slot name="mIcon">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="#ffffff"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                </x-slot>
                {{ __('messages.dashboard.products.new_product_button') }}
        </x-bmdc-button>
    </div>
</div>

<!-- Search & Filter Trigger Bar -->
<div class="form-panel" style="padding: 15px; margin-bottom: 15px;">
    <form action="{{ route('admin.products.index') }}" method="GET">
        <div style="display: flex; gap: 10px; margin-bottom: 10px; align-items: center;">
            <input type="text" name="search" class="form-control" placeholder="{{ __('messages.dashboard.products.search_placeholder') }}" value="{{ request('search') }}" autofocus autocomplete="off" style="flex: 1;">
            
            <x-bmdc-button type="button" variant="outlined" onclick="toggleFilterPanel()">
                <x-slot name="mIcon">
                   <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="#000000"><path d="M0 0h24v24H0V0z" fill="none"></path><path d="M19.43 12.98c.04-.32.07-.64.07-.98 0-.34-.03-.66-.07-.98l2.11-1.65c.19-.15.24-.42.12-.64l-2-3.46c-.09-.16-.26-.25-.44-.25-.06 0-.12.01-.17.03l-2.49 1c-.52-.4-1.08-.73-1.69-.98l-.38-2.65C14.46 2.18 14.25 2 14 2h-4c-.25 0-.46.18-.49.42l-.38 2.65c-.61.25-1.17.59-1.69.98l-2.49-1c-.06-.02-.12-.03-.18-.03-.17 0-.34.09-.43.25l-2 3.46c-.13.22-.07.49.12.64l2.11 1.65c-.04.32-.07.65-.07.98 0 .33.03.66.07.98l-2.11 1.65c-.19.15-.24.42-.12.64l2 3.46c.09.16.26.25.44.25.06 0 .12-.01.17-.03l2.49-1c.52.4 1.08.73 1.69.98l.38 2.65c.03.24.24.42.49.42h4c.25 0 .46-.18.49-.42l.38-2.65c.61-.25 1.17-.59 1.69-.98l2.49 1c.06.02.12.03.18.03.17 0 .34-.09.43-.25l2-3.46c.12-.22.07-.49-.12-.64l-2.11-1.65zm-1.98-1.71c.04.31.05.52.05.73 0 .21-.02.43-.05.73l-.14 1.13.89.7 1.08.84-.7 1.21-1.27-.51-1.04-.42-.9.68c-.43.32-.84.56-1.25.73l-1.06.43-.16 1.13-.2 1.35h-1.4l-.19-1.35-.16-1.13-1.06-.43c-.43-.18-.83-.41-1.23-.71l-.91-.7-1.06.43-1.27.51-.7-1.21 1.08-.84.89-.7-.14-1.13c-.03-.31-.05-.54-.05-.74s.02-.43.05-.73l.14-1.13-.89-.7-1.08-.84.7-1.21 1.27.51 1.04.42.9-.68c.43-.32.84-.56 1.25-.73l1.06-.43.16-1.13.2-1.35h1.39l.19 1.35.16 1.13 1.06.43c.43.18.83.41 1.23.71l.91.7 1.06-.43 1.27-.51.7 1.21-1.07.85-.89.7.14 1.13zM12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm0 6c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"></path></svg>
                </x-slot>
                {{ __('messages.dashboard.products.filters_button') }}
            </x-bmdc-button>

            <x-bmdc-button type="submit" variant="outlined">{{ __('messages.dashboard.products.search_button') }}</x-bmdc-button>

            @if(request('search') || request('filters') || request('department_id'))
                <x-bmdc-button type="link" href="{{ route('admin.products.index') }}" variant="outlined">{{ __('messages.dashboard.products.search_clear_button') }}</x-bmdc-button>
            @endif
        </div>

        <!-- Collapsible Attribute Filter Panel -->
        <div id="product_filter_panel" style="display: {{ request('filters') ? 'block' : 'none' }}; background: #f9fafb; padding: 15px; border-radius: 8px; border: 1px solid #e5e7eb; margin-top: 10px;">
            <h4 style="margin-top: 0; margin-bottom: 10px; font-size: 0.95rem; color: #374151;">Filtrar por Atributos</h4>
            
            <div style="display: flex; flex-wrap: wrap; gap: 20px;">
                <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; font-size: 0.9rem;">
                    <input type="checkbox" name="filters[is_active]" value="1" {{ request('filters.is_active') ? 'checked' : '' }}>
                    <span>Activo</span>
                </label>

                <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; font-size: 0.9rem;">
                    <input type="checkbox" name="filters[allows_fractional_qty]" value="1" {{ request('filters.allows_fractional_qty') ? 'checked' : '' }}>
                    <span>Permite Fracción (Granel/Peso)</span>
                </label>

                <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; font-size: 0.9rem;">
                    <input type="checkbox" name="filters[track_inventory]" value="1" {{ request('filters.track_inventory') ? 'checked' : '' }}>
                    <span>Controla Inventario</span>
                </label>

                <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; font-size: 0.9rem;">
                    <input type="checkbox" name="filters[allow_negative_inventory]" value="1" {{ request('filters.allow_negative_inventory') ? 'checked' : '' }}>
                    <span>Permite Inventario Negativo</span>
                </label>
            </div>

            <!-- Optional Department Quick Select -->
            <div style="margin-top: 12px; display: flex; align-items: center; gap: 10px;">
                <label for="department_filter" style="font-size: 0.85rem; font-weight: 500; color: #4b5563;">Departamento:</label>
                <select name="department_id" id="department_filter" class="form-control" style="max-width: 250px; padding: 4px 8px; font-size: 0.9rem;">
                    <option value="">-- Todos los departamentos --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th>Precio (Público)</th> <!-- Replaced SKU with Price by default -->
            <th>{{ __('messages.dashboard.products.table.name') }}</th>
            <th>{{ __('messages.dashboard.products.table.department') }}</th>
            <th style="text-overflow: ellipsis; max-width: 140px">{{ __('messages.dashboard.products.table.uom') }}</th>
            <th>{{ __('messages.dashboard.products.table.status') }}</th>
            <th>{{ __('messages.dashboard.products.table.actions') }}</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
        <tr>
            <td><strong style="color: green;">${{ number_format($product->sale_price, 2) }}</strong></td>
            <td><strong>{{ $product->name }}</strong></td>
            <td>{{ $product->department ? $product->department->name : '-' }}</td>
            <td>{{ $product->saleUnit ? ucwords(__("messages.measurement_units.{$product->saleUnit->code}.name")) : '-' }}</td>
            <td>
                <span style="color: {{ $product->is_active ? 'green' : 'red' }}; font-weight: bold;">
                    {{ $product->is_active ? __('messages.dashboard.products.status_active') : __('messages.dashboard.products.status_inactive') }}
                </span>
            </td>
            <td class="action-links" data-jscontroller="ProductsUIController">
                <a href="{{ route('admin.products.edit', $product->id) }}">
                    <x-table-action-button type="button" class="" action="edit">{{ __('messages.edit') }}</x-table-action-button>
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align: center; padding: 20px;">{{ __('messages.dashboard.products.no_products_found') }}</td>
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

@endsection