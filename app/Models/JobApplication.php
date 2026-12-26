<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $job_opening_id
 * @property string $applicant_name
 * @property string $email
 * @property string $phone
 * @property string|null $city
 * @property string|null $education
 * @property string|null $experience_years
 * @property string|null $cover_letter
 * @property string $cv_path
 * @property string $status
 * @property string|null $notes
 * @property Carbon|null $privacy_agreed_at
 */
class JobApplication extends Model
{
    public const STATUSES = [
        'baru' => 'Baru',
        'ditinjau' => 'Ditinjau',
        'wawancara' => 'Wawancara',
        'diterima' => 'Diterima',
        'ditolak' => 'Ditolak',
    ];

    protected $fillable = [
        'job_opening_id',
        'applicant_name',
        'email',
        'phone',
        'city',
        'education',
        'experience_years',
        'cover_letter',
        'cv_path',
        'status',
        'notes',
        'privacy_agreed_at',
    ];

    protected function casts(): array
    {
        return [
            'privacy_agreed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<JobOpening, $this>
     */
    public function jobOpening(): BelongsTo
    {
        return $this->belongsTo(JobOpening::class);
    }

    public function whatsappNumber(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        if (str_starts_with($digits, '62')) {
            return '62'.ltrim(substr($digits, 2), '0');
        }

        return $digits;
    }

    public function whatsappUrl(): ?string
    {
        $number = $this->whatsappNumber();

        return $number ? 'https://wa.me/'.$number : null;
    }
}
