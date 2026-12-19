<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Base class for every API form request.
 *
 * Validation errors come back as 422 with the Arabic messages in lang/ar.
 * From Sprint 1, override authorize() with a permission check, e.g.
 * `return $this->user()->can('employees.create');`.
 */
abstract class ApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
}
