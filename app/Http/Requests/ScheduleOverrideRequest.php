<?php

namespace App\Http\Requests;

use App\Models\Course;
use App\Models\Room;
use App\Models\ScheduleOverride;
use App\Support\Conflicts;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ScheduleOverrideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'exists:courses,id'],
            'type' => ['required', Rule::in(array_keys(ScheduleOverride::TYPES))],
            'original_date' => ['required', 'date', 'after_or_equal:today'],
            'new_date' => ['required_if:type,rescheduled', 'nullable', 'date', 'after_or_equal:today'],
            'start_time' => ['required_if:type,rescheduled', 'nullable', 'date_format:H:i'],
            'end_time' => ['required_if:type,rescheduled', 'nullable', 'date_format:H:i', 'after:start_time'],
            'room_id' => ['required_if:type,rescheduled', 'nullable', 'exists:rooms,id'],
            'reason' => ['required', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Pilih mata kuliah.',
            'original_date.required' => 'Tanggal semula wajib diisi.',
            'original_date.after_or_equal' => 'Tanggal semula tidak boleh sudah lewat.',
            'new_date.required_if' => 'Tanggal baru wajib diisi untuk kuliah pengganti.',
            'new_date.after_or_equal' => 'Tanggal baru tidak boleh sudah lewat.',
            'start_time.required_if' => 'Jam mulai wajib diisi.',
            'end_time.required_if' => 'Jam selesai wajib diisi.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
            'room_id.required_if' => 'Ruang baru wajib dipilih.',
            'reason.required' => 'Alasan wajib diisi (tampil ke mahasiswa).',
        ];
    }

    public function after(): array
    {
        return [function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }
            $course = Course::findOrFail($this->course_id);
            $original = Carbon::parse($this->original_date);
            $ignore = $this->route('override')?->id;

            if ($original->dayOfWeekIso !== $course->weekday) {
                $v->errors()->add('original_date', "Tanggal semula bukan hari kuliah rutin ({$course->day_name}).");

                return;
            }
            $dupe = ScheduleOverride::where('course_id', $course->id)->whereDate('original_date', $original->toDateString())
                ->when($ignore, fn ($q) => $q->where('id', '!=', $ignore))->exists();
            if ($dupe) {
                $v->errors()->add('original_date', 'Jadwal pada tanggal ini sudah punya pengganti atau pembatalan.');

                return;
            }
            if ($this->type === 'rescheduled') {
                $room = Room::findOrFail($this->room_id);
                if (! $room->is_available) {
                    $v->errors()->add('room_id', "Ruang {$room->name} sedang tidak tersedia.");

                    return;
                }
                if ($room->capacity < $course->student_count) {
                    $v->errors()->add('room_id', "Kapasitas {$room->name} ({$room->capacity}) kurang dari jumlah mahasiswa kelas ({$course->student_count}).");

                    return;
                }
                $clash = Conflicts::override(Carbon::parse($this->new_date), $room->id, $this->start_time, $this->end_time, $course->id, $ignore);
                if ($clash) {
                    $v->errors()->add('start_time', "Ruang {$room->name} bentrok dengan {$clash}.");
                }
            }
        }];
    }
}
