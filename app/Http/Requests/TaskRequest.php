<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['confirm_past' => $this->boolean('confirm_past')]);
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:150'],
            'due_date' => ['required', 'date'],
            'due_time' => ['required', 'date_format:H:i'],
            'note' => ['nullable', 'string', 'max:500'],
            'confirm_past' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Pilih mata kuliah.',
            'title.required' => 'Judul tugas wajib diisi.',
            'due_date.required' => 'Tanggal tenggat wajib diisi.',
            'due_time.required' => 'Jam tenggat wajib diisi.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $v) {
            if ($v->errors()->isEmpty() && $this->date('due_date')->lt(today()) && ! $this->confirm_past) {
                $v->errors()->add('due_date', 'Tanggal tenggat sudah lewat. Centang "Tetap simpan" bila memang disengaja.');
            }
        }];
    }
}
