<?php

namespace App\Http\Resources;

use App\Models\LeaveType;
use Illuminate\Http\Request;

/** @mixin LeaveType */
class LeaveTypeResource extends ApiResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'days_per_year' => $this->days_per_year,
            'is_paid' => $this->is_paid,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
