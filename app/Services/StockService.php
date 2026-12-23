<?php
namespace App\Services;

use App\Models\InventoryItem;
use App\Models\StockTransaction;
use App\Models\User;
use App\Notifications\LowStockNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use RuntimeException;

class StockService
{
    public function record(
        InventoryItem $item, string $type, string $direction, int $quantity, float $unitCost = 0,
        ?string $referenceType = null, ?int $referenceId = null, ?string $destination = null,
        ?string $reason = null, ?int $userId = null
    ): StockTransaction {
        if ($quantity <= 0) throw new RuntimeException('Quantity must be greater than zero.');
        
        $txn = DB::transaction(function () use ($item, $type, $direction, $quantity,
            $unitCost, $referenceType, $referenceId, $destination, $reason, $userId) {

            $locked = InventoryItem::lockForUpdate()->find($item->id);
            $current = $locked->qty_on_hand;
            $newBalance = $direction === 'in' ? $current + $quantity : $current - $quantity;

            if ($newBalance < 0) {
                throw new RuntimeException("Insufficient stock for {$locked->name}. Available: {$current}, Requested: {$quantity}");
            }

            $txn = StockTransaction::create([
                'txn_no' => StockTransaction::nextNumber(),
                'inventory_item_id' => $locked->id, 'type' => $type, 'direction' => $direction,
                'quantity' => $quantity, 'unit_cost' => $unitCost, 'balance_after' => $newBalance,
                'reference_type' => $referenceType, 'reference_id' => $referenceId,
                'destination' => $destination, 'reason' => $reason, 'user_id' => $userId ?? auth()->id(),
            ]);

            $locked->update(['qty_on_hand' => $newBalance]);

            // Check for Low Stock Alert
            if ($direction === 'out' && $newBalance <= $locked->min_stock) {
                $storekeepers = User::role(['Admin', 'Storekeeper'])->get();
                Notification::send($storekeepers, new LowStockNotification($locked));
            }

            return $txn;
        });
        return $txn;
    }
}
