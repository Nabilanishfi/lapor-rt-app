<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateBarangRequest extends StoreBarangRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['foto'][0] = 'nullable';

        return $rules;
    }
}
