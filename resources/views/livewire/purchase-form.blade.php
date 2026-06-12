<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            @if (session()->has('message'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded text-green-800">
                    {{ session('message') }}
                </div>
            @endif

            <form wire:submit.prevent="save">
                <div class="mb-6">
                    
                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded">
                            <h4 class="text-red-800 font-semibold mb-2">Validation Errors:</h4>
                            <ul class="text-red-700 text-sm space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                   

                    <div class="space-y-3 border rounded bg-gray-50 p-4">
                        @forelse ($rows as $index => $row)
                           <div class="grid grid-cols-5 gap-3 border p-3 rounded bg-white hover:bg-gray-50 transition">
    <!-- Item Select -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Item</label>
        <select wire:model.live="rows.{{ $index }}.item_id"
            class="w-full px-3 py-2 text-sm border @error("rows.$index.item_id") border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <option value="">Select Item</option>
            @foreach ($items as $item)
                <option value="{{ $item->id }}">{{ $item->name }}</option>
            @endforeach
        </select>
        @error("rows.$index.item_id")
            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
        @enderror
    </div>

    <!-- Brand Select -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Brand</label>
        <select wire:model.live="rows.{{ $index }}.brand_id"
            class="w-full px-3 py-2 text-sm border @error("rows.$index.brand_id") border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <option value="">Select Brand</option>
            @foreach ($brands as $brand)
                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
            @endforeach
        </select>
        @error("rows.$index.brand_id")
            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
        @enderror
    </div>

    <!-- Quantity -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
        <input type="number" wire:model.live="rows.{{ $index }}.qty" min="1" placeholder="0"
            class="w-full px-3 py-2 text-sm border @error("rows.$index.qty") border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        @error("rows.$index.qty")
            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
        @enderror
    </div>

    <!-- Price -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
        <input type="number" wire:model.live="rows.{{ $index }}.price" step="0.01" min="0" placeholder="0.00"
            class="w-full px-3 py-2 text-sm border @error("rows.$index.price") border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        @error("rows.$index.price")
            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
        @enderror
    </div>

    <!-- Remove Button -->
    <div class="flex items-end">
        <button type="button" wire:click="removeRow({{ $index }})"
            class="w-full bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg text-sm font-medium transition cursor-pointer">
            Remove
        </button>
    </div>
</div>
                        @empty
                            <div class="text-center py-4 text-gray-500">
                                No rows added yet
                            </div>
                        @endforelse
                    </div>

                    <button type="button" wire:click="addRow"
                        class="mt-4 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-medium transition">
                        + Add Row
                    </button>
                </div>

                <!-- Total Section -->
                <div class="mb-6 p-4 bg-blue-50 rounded border border-blue-300">
                    <p class="text-lg font-semibold">
                        Total: <span class="text-blue-600 text-2xl">${{ number_format($total, 2) }}</span>
                    </p>
                </div>

                <!-- Submit Buttons -->
                <div class="flex gap-3 justify-start">
                   <button type="submit" class=" hover:bg-blue-700 px-8 py-3 rounded font-medium transition cursor-pointer">
                        @if ($purchaseId)
                            <span>✎ Update Purchase</span>
                        @else
                            <span>➕ Create Purchase</span>
                        @endif
                    </button>
                    <a href="{{ route('purchases.index') }}"
                        class="bg-gray-400 hover:bg-gray-500  px-8 py-3 rounded font-medium transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>