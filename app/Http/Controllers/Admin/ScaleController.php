<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Department;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScaleController extends Controller
{
    public function index()
    {
        $departments = Department::where('is_active', true)->get();
        return view('admin.scale.index', compact('departments'));
    }

    public function search(Request $request)
    {
        $term = $request->input('term');
        $departmentId = $request->input('department_id');
        $customerId = $request->input('customer_id');

        $storeId = $request->input('store_id', session('store_id', 1));

        $priceListId = null;
        if ($customerId) {
            $customer = Customer::find($customerId);
            $priceListId = $customer?->price_list_id;
        }

        $query = Product::with(['barcodes', 'currentPrice'])
            ->where('allows_fractional_qty', true)
            ->when($departmentId, function ($q) use ($departmentId) {
                return $q->where('department_id', $departmentId);
            });

        if ($term) {
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('sku', 'like', "%{$term}%")
                  ->orWhereHas('barcodes', function ($q2) use ($term) {
                      $q2->where('barcode', 'like', "%{$term}%");
                  });
            });
        }

        $products = $query->take(50)->get()->map(function ($product) use ($storeId, $customerId, $priceListId) {
            $price = null;

            if ($customerId) {
                $price = DB::table('customer_product_prices')
                    ->where('customer_id', $customerId)
                    ->where('product_id', $product->id)
                    ->value('price');
            }

            if (is_null($price)) {
                $priceQuery = DB::table('product_prices')
                    ->join('price_lists', 'product_prices.price_list_id', '=', 'price_lists.id')
                    ->where('product_prices.product_id', $product->id);

                if ($priceListId) {
                    $priceQuery->where('price_lists.id', $priceListId);
                } else {
                    $priceQuery->where('price_lists.store_id', $storeId);
                }

                $price = $priceQuery->value('product_prices.sale_price');
            }

            if (is_null($price)) {
                $price = $product->sale_price ?? 0.00;
            }

            $primaryBarcode = $product->barcodes->where('is_primary', true)->first()
                ?? $product->barcodes->first();

            return [
                'id' => $product->id,
                'name' => $product->name,
                'barcode' => $primaryBarcode ? $primaryBarcode->barcode : $product->sku,
                'sale_price' => (float) $price,
                'price' => (float) $price,
            ];
        });

        return response()->json($products);
    }
}