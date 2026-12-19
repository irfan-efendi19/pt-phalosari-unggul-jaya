<?php

namespace App\Models;

use App\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $reference_code
 * @property string $name
 * @property string $company
 * @property string $business_type
 * @property string $email
 * @property string $whatsapp
 * @property array<int, string> $interested_products
 * @property string $monthly_volume
 * @property string $destination_city
 * @property string|null $notes
 * @property string $status
 * @property int|null $assigned_to
 * @property string|null $admin_notes
 * @property Carbon|null $privacy_agreed_at
 * @property string|null $ip_address
 */
class QuoteRequest extends Model
{
    use LogsAdminActivity;

    public const STATUSES = [
        'baru' => 'Baru',
        'dihubungi' => 'Dihubungi',
        'negosiasi' => 'Negosiasi',
        'selesai' => 'Selesai',
        'batal' => 'Batal',
    ];

    public const BUSINESS_TYPES = [
        'Restoran / Rumah Makan' => 'Restoran / Rumah Makan',
        'Katering / Jasa Boga' => 'Katering / Jasa Boga',
        'Hotel & Resor' => 'Hotel & Resor',
        'Pabrik Pengolahan (Nugget, Sosis, Bakso)' => 'Pabrik Pengolahan (Nugget, Sosis, Bakso)',
        'UMKM Kuliner' => 'UMKM Kuliner',
        'Distributor / Agen Protein' => 'Distributor / Agen Protein',
        'Lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'reference_code',
        'name',
        'company',
        'business_type',
        'email',
        'whatsapp',
        'interested_products',
        'monthly_volume',
        'destination_city',
        'notes',
        'status',
        'assigned_to',
        'admin_notes',
        'privacy_agreed_at',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'interested_products' => 'array',
            'privacy_agreed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $quote): void {
            if (blank($quote->reference_code)) {
                $quote->reference_code = 'RFQ-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
            }
        });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
