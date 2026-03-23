<?php

namespace App\Http\Requests;

use App\Models\Document;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreDocRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'docs.*' => [
                'required',
                'file',
                function($attribute, $value, $fail) {
                    $doc = Document::query()->where('title', $value->getClientOriginalName())
                        ->where('user_id', Auth::id())
                        ->whereNull('deleted_at')
                        ->exists();
                    if ($doc) {
                        $fail('You already have a document with the name "'.$value->getClientOriginalName().'"');
                    }
                }
            ]
        ];
    }
}
