<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmailTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->isAdmin();
    }

    public function rules(): array
    {
        $templateId = $this->route('emailTemplate');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:100', Rule::unique('email_templates')->ignore($templateId)],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Template name is required',
            'slug.required' => 'Slug is required',
            'slug.unique' => 'Slug already exists',
            'subject.required' => 'Subject is required',
            'body.required' => 'Template body is required',
            'is_active.required' => 'Status is required',
        ];
    }
}
