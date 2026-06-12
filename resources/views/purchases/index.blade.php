<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Purchases Management</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            @if (session()->has('message'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded text-green-800">
                    {{ session('message') }}
                </div>
            @endif

            @can('admin-only')
                <div class="mb-6 flex gap-2 flex-wrap">
                    <a href="{{ route('purchases.create') }}" class="bg-blue-600 hover:bg-blue-700  px-6 py-3 rounded font-medium transition cursor-pointer shadow-md hover:shadow-lg">➕ New Purchase</a>
                    <form action="{{ route('legacy.migrate') }}" method="POST" class="inline-block">
                        @csrf
                        <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 px-6 py-3 rounded font-medium transition cursor-pointer shadow-md hover:shadow-lg">⚡ Run Legacy Migration</button>
                    </form>
                </div>
            @endcan

            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                @if($purchases->count())
                    <div class="overflow-x-auto">
                        <table class="w-full">
                           <thead class="bg-gradient-to-r from-gray-50 to-gray-100 border-b-2 border-gray-200">
    <tr>
        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">ID</th>
        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Item</th>
        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Brand</th>
        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Quantity</th>
        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Total</th>
        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Date</th>
        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Actions</th>
    </tr>
</thead>
<tbody class="divide-y divide-gray-200">
    @foreach($purchases as $purchase)
    <tr class="hover:bg-blue-50 transition duration-200">
        <td class="px-6 py-5 text-sm font-medium text-gray-900">
            <span class="inline-flex items-center py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                #{{ $purchase->id }}
            </span>
        </td>
        
        <!-- Item Column -->
        <td class="px-6 py-5 text-sm text-gray-700">
            <div class="space-y-1.5">
                @foreach($purchase->items as $item)
                    <div class="flex items-center text-sm">
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-green-500 mr-2"></span>
                        <span class="font-medium">{{ $item->item->name }}</span>
                    </div>
                @endforeach
            </div>
        </td>
        
        <!-- Brand Column -->
        <td class="px-6 py-5 text-sm text-gray-700">
            <div class="space-y-1.5">
                @foreach($purchase->items as $item)
                    <div class="flex items-center text-sm">
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-purple-500 mr-2"></span>
                        <span class="text-gray-600">{{ $item->brand->name }}</span>
                    </div>
                @endforeach
            </div>
        </td>
        
        <!-- Quantity Column -->
        <td class="px-6 py-5 text-sm text-gray-700">
            <div class="space-y-1.5">
                @foreach($purchase->items as $item)
                    <div class="flex items-center text-sm">
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-orange-500 mr-2"></span>
                        <span class="font-semibold text-gray-800">×{{ $item->qty }}</span>
                    </div>
                @endforeach
            </div>
        </td>
        
        <!-- Total Column -->
        <td class="px-6 py-5 text-sm font-semibold text-green-600">
            ${{ number_format($purchase->total, 2) }}
        </td>
        
        <!-- Date Column -->
        <td class="px-6 py-5 text-sm text-gray-600">
            {{ $purchase->created_at->format('M d, Y') }}
        </td>
        
        <!-- Actions Column -->
        <td class="px-6 py-5 text-sm">
            @can('admin-only')
                <div class="flex gap-2">
                    <a href="{{ route('purchases.edit', $purchase) }}" class="inline-flex items-center justify-center py-2 rounded bg-blue-100 text-blue-700 hover:bg-blue-200 transition cursor-pointer text-xs font-semibold hover:shadow-md" title="Edit purchase">
                        ✎
                    </a>
                    <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this purchase?');">
                        @csrf 
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center justify-center px-3 py-2 rounded bg-red-100 text-red-700 hover:bg-red-200 transition cursor-pointer text-xs font-semibold hover:shadow-md" title="Delete purchase">
                            ✕
                        </button>
                    </form>
                </div>
            @else
                <span class="inline-flex items-center py-2 rounded bg-gray-100 text-gray-700 text-xs font-semibold">
                    👁 View Only
                </span>
            @endcan
        </td>
    </tr>
    @endforeach
</tbody>
                        </table>
                    </div>
                @else
                    <div class="px-6 py-16 text-center">
                        
                        <h3 class="mt-4 text-lg font-medium text-gray-900">No purchases yet</h3>
                        <p class="mt-2 text-sm text-gray-500">Get started by creating your first purchase.</p>
                        @can('admin-only')
                            <div>
                                <a href="{{ route('purchases.create') }}" class="inline-flex items-center px-6 py-3 border border-transparent rounded-md shadow-md text-sm font-semibold  bg-blue-600 hover:bg-blue-700 transition cursor-pointer">
                                    ➕ Create First Purchase
                                </a>
                            </div>
                        @endcan
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>