@extends('layouts.app')
@section('title', 'Create PO')
@section('header', 'New Purchase Order')

@section('content')
<div class="max-w-4xl mx-auto animate-fade-in" x-data="poForm()">
    <form method="POST" action="{{ route('procurement.store') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf
        <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="label-text">Supplier <span class="text-red-500">*</span></label>
                    <select name="supplier_id" required class="input-field">
                        <option value="">Select Supplier</option>
                        @foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="label-text">Project Site</label>
                    <select name="project_id" class="input-field">
                        <option value="">Head Office</option>
                        @foreach($projects as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="label-text">Expected Delivery</label>
                    <input type="date" name="expected_delivery" class="input-field">
                </div>
            </div>

            <!-- Items List -->
            <div class="border-t border-gray-100 pt-6 mt-6">
                <h3 class="font-bold text-gray-900 mb-4">Order Items</h3>
                <template x-for="(item, index) in items" :key="index">
                    <div class="grid grid-cols-12 gap-3 mb-3 items-end">
                        <div class="col-span-4">
                            <label class="text-xs text-gray-500">Item Name</label>
                            <input type="text" :name="`items[${index}][item_name]`" x-model="item.name" required class="input-field text-sm py-2" placeholder="e.g. HP Laptop">
                        </div>
                        <div class="col-span-2">
                            <label class="text-xs text-gray-500">Type</label>
                            <select :name="`items[${index}][type]`" x-model="item.type" class="input-field text-sm py-2">
                                <option value="inventory">Consumable</option>
                                <option value="asset">Fixed Asset</option>
                            </select>
                        </div>
                        <div class="col-span-2">
                            <label class="text-xs text-gray-500">Qty</label>
                            <input type="number" :name="`items[${index}][quantity]`" x-model="item.qty" required min="1" class="input-field text-sm py-2">
                        </div>
                        <div class="col-span-2">
                            <label class="text-xs text-gray-500">Unit Price</label>
                            <input type="number" step="0.01" :name="`items[${index}][unit_price]`" x-model="item.price" required min="0" class="input-field text-sm py-2">
                        </div>
                        <div class="col-span-2 text-right">
                            <button type="button" @click="removeItem(index)" class="text-red-500 hover:text-red-700 text-sm py-2">Remove</button>
                        </div>
                    </div>
                </template>
                
                <button type="button" @click="addItem()" class="mt-2 text-sm font-medium text-brand-600 hover:text-brand-800">+ Add Another Item</button>
            </div>
            
            <div class="border-t border-gray-100 pt-6 flex justify-end">
                <div class="text-right">
                    <div class="text-sm text-gray-500">Estimated Total</div>
                    <div class="text-2xl font-bold text-gray-900" x-text="formatCurrency(total)"></div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('procurement.index') }}" class="px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg">Cancel</a>
            <button type="submit" class="px-6 py-2 text-sm text-white bg-brand-600 rounded-lg hover:bg-brand-700">Save Draft PO</button>
        </div>
    </form>
</div>

<script>
function poForm() {
    return {
        items: [{ name: '', type: 'inventory', qty: 1, price: 0 }],
        addItem() { this.items.push({ name: '', type: 'inventory', qty: 1, price: 0 }); },
        removeItem(index) { this.items.splice(index, 1); },
        get total() { return this.items.reduce((sum, item) => sum + (item.qty * item.price), 0); },
        formatCurrency(value) { return new Intl.NumberFormat('en-ET', { style: 'currency', currency: 'ETB' }).format(value); }
    }
}
</script>
@endsection
