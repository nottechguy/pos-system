<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('primary_barcode')) {
            $trimmed = trim((string) $this->input('primary_barcode'));
            $this->merge([
                'primary_barcode' => $trimmed === '' ? null : $trimmed,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'department_id' => 'required|exists:departments,id',
            'category_id' => 'nullable|exists:product_categories,id',
            'inventory_unit_id' => 'required|exists:measurement_units,id',
            'sale_unit_id' => 'required|exists:measurement_units,id',
            'sku' => 'nullable|string|max:50|unique:products,sku',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'product_type' => 'required|string|max:50',
            'primary_barcode' => 'nullable|string|max:50',
            'allows_fractional_qty' => 'boolean',
            'track_inventory' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'department_id.required' => 'El departamento es obligatorio.',
            'department_id.exists' => 'El departamento seleccionado no es válido.',
            'category_id.exists' => 'La categoría seleccionada no es válida.',
            'inventory_unit_id.required' => 'La unidad de inventario es obligatoria.',
            'inventory_unit_id.exists' => 'La unidad de inventario seleccionada no es válida.',
            'sale_unit_id.required' => 'La unidad de venta es obligatoria.',
            'sale_unit_id.exists' => 'La unidad de venta seleccionada no es válida.',
            'sku.string' => 'El SKU debe ser un texto válido.',
            'sku.max' => 'El SKU no puede exceder los 50 caracteres.',
            'sku.unique' => 'El SKU ingresado ya está registrado en otro producto.',
            'name.required' => 'El nombre del producto es obligatorio.',
            'name.string' => 'El nombre del producto debe ser un texto válido.',
            'name.max' => 'El nombre del producto no puede exceder los 255 caracteres.',
            'product_type.required' => 'El tipo de producto es obligatorio.',
            'product_type.string' => 'El tipo de producto debe ser un texto válido.',
            'product_type.max' => 'El tipo de producto no puede exceder los 50 caracteres.',
            'primary_barcode.string' => 'El código de barras principal debe ser un texto válido.',
            'primary_barcode.max' => 'El código de barras principal no puede exceder los 50 caracteres.',
        ];
    }
}