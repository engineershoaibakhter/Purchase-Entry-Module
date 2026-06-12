<?php

namespace App\Livewire;

use App\Models\Item;
use App\Models\Brand;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PurchaseForm extends Component
{
    public $rows = [];
    public $total = 0;
    public $purchaseId = null;

    protected $rules = [
        'rows.*.item_id' => 'required|exists:items,id',
        'rows.*.brand_id' => 'required|exists:brands,id',
        'rows.*.qty' => 'required|integer|min:1',
        'rows.*.price' => 'required|numeric|min:0',
    ];

    protected $messages = [
        'rows.*.item_id.required' => 'Item is required',
        'rows.*.brand_id.required' => 'Brand is required',
        'rows.*.qty.min' => 'Quantity must be at least 1',
        'rows.*.price.min' => 'Price cannot be negative',
    ];

    public function mount($purchase = null)
    {
        if ($purchase) {
            $this->purchaseId = $purchase->id;
            foreach ($purchase->items as $item) {
                $this->rows[] = [
                    'item_id' => $item->item_id,
                    'brand_id' => $item->brand_id,
                    'qty' => $item->qty,
                    'price' => $item->price,
                ];
            }
            $this->calculateTotal();
        } else {
            $this->addRow();
        }
    }

    public function addRow()
    {
        $this->rows[] = ['item_id' => '', 'brand_id' => '', 'qty' => 1, 'price' => 0];
    }

    public function removeRow($index)
    {
        unset($this->rows[$index]);
        $this->rows = array_values($this->rows);
        $this->calculateTotal();
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
        $this->validateDuplicateCombinations();
        $this->calculateTotal();
    }

    protected function validateDuplicateCombinations()
    {
        $combos = [];
        foreach ($this->rows as $index => $row) {
            if (!empty($row['item_id']) && !empty($row['brand_id'])) {
                $key = $row['item_id'] . '-' . $row['brand_id'];
                if (in_array($key, $combos)) {
                    $this->addError("rows.$index.item_id", 'Duplicate item+brand combination not allowed');
                    $this->addError("rows.$index.brand_id", 'Duplicate item+brand combination not allowed');
                } else {
                    $combos[] = $key;
                }
            }
        }
    }

    public function calculateTotal()
    {
        $this->total = collect($this->rows)->sum(function ($row) {
            return ($row['qty'] ?? 0) * ($row['price'] ?? 0);
        });
    }

    public function save()
    {
        // Authorize: only admin can create/edit
        if (Gate::denies('admin-only')) {
            abort(403);
        }

        $this->validate();
        $this->validateDuplicateCombinations();
        if ($this->getErrorBag()->any()) {
            return;
        }

        DB::transaction(function () {
            $purchase = $this->purchaseId
                ? Purchase::findOrFail($this->purchaseId)
                : new Purchase();

            $purchase->total = $this->total;
            $purchase->save();

            // Delete old items if editing
            if ($this->purchaseId) {
                $purchase->items()->delete();
            }

            foreach ($this->rows as $row) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'item_id' => $row['item_id'],
                    'brand_id' => $row['brand_id'],
                    'qty' => $row['qty'],
                    'price' => $row['price'],
                ]);
            }
        });

        session()->flash('message', 'Purchase saved successfully.');
        return redirect()->route('purchases.index');
    }

    public function render()
    {
        $items = Item::all();
        $brands = Brand::all();
        return view('livewire.purchase-form', compact('items', 'brands'));
    }
}