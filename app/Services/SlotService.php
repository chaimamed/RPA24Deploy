<?php

namespace App\Services;

use App\Enums\SlotStatus;
use App\Models\License;
use App\Models\Pack;
use App\Models\Slot;
use App\Models\User;

class SlotService
{
    /**
     * @param array<int,int> $packQuantities  [pack_id => count to add]
     */
    public function addSlots(License $license, User $owner, array $packQuantities): int
    {
        $created = 0;
        foreach ($packQuantities as $packId => $count) {
            if ($count <= 0) continue;

            // Ensure pack belongs to license's product
            $pack = Pack::where('id', $packId)->where('product_id', $license->product_id)->firstOrFail();

            for ($i = 0; $i < $count; $i++) {
                Slot::create([
                    'license_id'       => $license->id,
                    'pack_id'          => $pack->id,
                    'owner_user_id'    => $owner->id,
                    'assignee_user_id' => null,
                    'device_id'        => null,
                    'status'           => SlotStatus::Free->value,
                ]);
                $created++;
            }
        }
        return $created;
    }
}