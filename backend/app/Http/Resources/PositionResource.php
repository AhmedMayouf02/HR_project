<?php

namespace App\Http\Resources;

use App\Models\Position;
use Illuminate\Http\Request;

/** @mixin Position */
class PositionResource extends ApiResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'department_id' => $this->department_id,
            'title' => $this->title,
            'description' => $this->description,
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
