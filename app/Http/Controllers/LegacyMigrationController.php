<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Brand;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LegacyMigrationController extends Controller
{
     public function migrate(Request $request)
    {
        $legacyPurchases = [
            ['item_name' => 'Sugar', 'brand_name' => 'ABC', 'qty' => 10, 'price' => 100],
            ['item_name' => 'Salt', 'brand_name' => 'CBA', 'qty' => 8, 'price' => 200],
            // Add more legacy rows if needed – script is idempotent
        ];

        $created = 0;
        $skipped = 0;

        DB::transaction(function () use ($legacyPurchases, &$created, &$skipped) {
            foreach ($legacyPurchases as $legacy) {
                // Find or create item
                $item = Item::firstOrCreate(['name' => $legacy['item_name']]);
                // Find or create brand
                $brand = Brand::firstOrCreate(['name' => $legacy['brand_name']]);

                // Check if exact same purchase_item already exists (idempotency)
                $exists = PurchaseItem::where('item_id', $item->id)
                    ->where('brand_id', $brand->id)
                    ->where('qty', $legacy['qty'])
                    ->where('price', $legacy['price'])
                    ->exists();

                if (!$exists) {
                    $purchase = Purchase::create([
                        'total' => $legacy['qty'] * $legacy['price']
                    ]);
                    PurchaseItem::create([
                        'purchase_id' => $purchase->id,
                        'item_id' => $item->id,
                        'brand_id' => $brand->id,
                        'qty' => $legacy['qty'],
                        'price' => $legacy['price'],
                    ]);
                    $created++;
                } else {
                    $skipped++;
                }
            }
        });

        return redirect()->back()->with('message', "Migration done: $created created, $skipped skipped (duplicates).");
    }
}
