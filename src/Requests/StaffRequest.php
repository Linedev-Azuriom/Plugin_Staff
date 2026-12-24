<?php

namespace Azuriom\Plugin\Staff\Requests;

use Azuriom\Plugin\Staff\Models\Tag;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StaffRequest extends FormRequest
{
    /**
     * Ignore the link rows left empty.
     */
    protected function prepareForValidation(): void
    {
        $links = $this->input('link');

        $this->merge(['link' => array_filter(is_array($links) ? $links : [], function ($link) {
            return is_array($link) && (filled($link['url'] ?? null) || filled($link['name'] ?? null));
        })]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', Rule::exists(Tag::class, 'id')],
            'link' => ['nullable', 'array'],
            'link.*.id' => ['nullable', 'integer'],
            'link.*.icon' => ['required', 'string', 'max:100'],
            'link.*.name' => ['required', 'string', 'max:50'],
            'link.*.url' => ['required', 'string', 'max:250'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'link.*.icon' => trans('messages.fields.icon'),
            'link.*.name' => trans('messages.fields.name'),
            'link.*.url' => trans('messages.fields.url'),
        ];
    }
}
