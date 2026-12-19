<?php

namespace App\Http\Requests\Attendance;

use App\Enums\AttendanceStatus;
use App\Http\Requests\ApiRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class UpdateAttendanceRequest extends ApiRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'check_in' => ['nullable', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i', 'after:check_in'],
            'status' => ['sometimes', Rule::enum(AttendanceStatus::class)],
            'notes' => ['nullable', 'string'],
        ];
    }
}
