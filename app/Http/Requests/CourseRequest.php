<?php

namespace App\Http\Requests;

use App\Models\Room;
use App\Support\Conflicts;
use App\Support\Times;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'weekday' => ['required', 'integer', 'between:1,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room_id' => ['required', 'exists:rooms,id'],
            'student_count' => ['required', 'integer', 'between:1,500'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama mata kuliah wajib diisi.',
            'weekday.between' => 'Hari harus Senin sampai Sabtu.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
            'room_id.required' => 'Pilih ruang.',
            'student_count.required' => 'Jumlah mahasiswa wajib diisi.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }
            $room = Room::findOrFail($this->room_id);
            if (! $room->is_available) {
                $v->errors()->add('room_id', "Ruang {$room->name} sedang tidak tersedia.");

                return;
            }
            if ($room->capacity < (int) $this->student_count) {
                $v->errors()->add('room_id', "Kapasitas {$room->name} ({$room->capacity}) kurang dari jumlah mahasiswa ({$this->student_count}).");

                return;
            }
            $clash = Conflicts::course((int) $this->weekday, $room->id, $this->start_time, $this->end_time, $this->route('course')?->id);
            if ($clash) {
                $v->errors()->add('room_id', "Ruang {$room->name} bentrok dengan {$clash->name} ({$clash->day_name} {$clash->start_hm}–{$clash->end_hm}).");

                return;
            }
            $held = Conflicts::courseVsOverride((int) $this->weekday, $room->id, $this->start_time, $this->end_time, $this->route('course')?->id);
            if ($held) {
                $v->errors()->add('room_id', "Ruang {$room->name} sudah dipakai kuliah pengganti {$held->course->name} pada ".Times::label($held->new_date)." ({$held->start_hm}–{$held->end_hm}).");

                return;
            }
            // Mengubah hari akan membuat pengganti/pembatalan yang akan datang tidak cocok lagi dengan hari kuliah rutin.
            $course = $this->route('course');
            if ($course && (int) $this->weekday !== $course->weekday
                && $course->overrides()->whereDate('original_date', '>=', today()->toDateString())->exists()) {
                $v->errors()->add('weekday', 'Mata kuliah ini punya kuliah pengganti atau pembatalan yang akan datang. Hapus dulu atau jangan ubah harinya.');
            }
        }];
    }
}
