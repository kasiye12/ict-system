<?php
namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditableObserver
{
    public function created(Model $m): void { $this->write($m, 'created', null, $m->getAttributes()); }
    public function updated(Model $m): void {
        $changes = $m->getChanges();
        $orig = [];
        foreach (array_keys($changes) as $k) { $orig[$k] = $m->getOriginal($k); }
        $this->write($m, 'updated', $orig, $changes);
    }
    public function deleted(Model $m): void { $this->write($m, 'deleted', $m->getOriginal(), null); }
    private function write(Model $m, string $a, ?array $o, ?array $n): void {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $a,
            'auditable_type' => get_class($m),
            'auditable_id' => $m->getKey(),
            'old_values' => $o,
            'new_values' => $n,
            'ip' => request()->ip(),
        ]);
    }
}
