<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\CarbonInterface;

/**
 * @property int $patient_id
 * @property string $family_code
 * @property int|null $group_id
 * @property string $emergency_contact
 * @property string $emergency_phone
 * @property string $emergency_relation
 * @property \Illuminate\Support\Carbon $admission_date
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereAdmissionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereEmergencyContact($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereEmergencyPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereEmergencyRelation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereFamilyCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient wherePatientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereUpdatedAt($value)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Prescription> $prescriptions
 * @mixin \Eloquent
 */
class Patient extends Model
{
    use HasFactory;

    /*
    COLUMN NAMES
        - for ensuring universal naming with autofill
    */
    public const PATIENT_ID = 'patient_id';
    public const EMERGENCY_CONTACT = 'emergency_contact';
    public const EMERGENCY_PHONE = 'emergency_phone';
    public const EMERGENCY_RELATION = 'emergency_relation';
    public const ADMISSION_DATE = 'admission_date';
    public const FAMILY_CODE = 'family_code';
    public const GROUP_ID = 'group_id';
    public const MIN_ADMISSION_AGE = 65;
    public const MAX_SEEDED_ADMISSION_YEARS = 5;
    public const DAILY_RATE = 10;
    public const APPOINTMENT_COST = 50;
    public const MEDICATION_COST = 5;

    protected $table = 'patients';

    protected $primaryKey = self::PATIENT_ID;
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        self::EMERGENCY_CONTACT,
        self::EMERGENCY_PHONE,
        self::EMERGENCY_RELATION,
        self::ADMISSION_DATE,
        self::FAMILY_CODE,
        self::GROUP_ID
    ];

    protected $casts = [
        self::ADMISSION_DATE => 'date',
        self::FAMILY_CODE => 'hashed',
    ];

    protected $appends = [
        'patient_name',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, self::PATIENT_ID, User::USER_ID);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, Payment::PATIENT_ID, self::PATIENT_ID);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, Appointment::PATIENT_ID, self::PATIENT_ID);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, Prescription::PATIENT_ID, self::PATIENT_ID);
    }

    public function care_activities(): HasMany
    {
        return $this->hasMany(Care_Activity::class, Care_Activity::PATIENT_ID, self::PATIENT_ID);
    }

    public function care_group(): BelongsTo
    {
        return $this->belongsTo(Care_Group::class, self::GROUP_ID, Care_Group::GROUP_ID);
    }

    public function daysAdmitted(): int
    {
        return (int) $this->{self::ADMISSION_DATE}->diffInDays(today()) + 1;
    }

    public function totalBill(): int
    {
        $total = 0;
        foreach ($this->prescriptions as $presciption) {
            $total += (int)(self::MEDICATION_COST * $presciption->durationInMonths() * $presciption->number_of_meds());
        }
        $total += self::DAILY_RATE * $this->daysAdmitted();
        $completedAppointmentsCount = array_key_exists('completed_appointments_count', $this->attributes)
            ? (int) $this->attributes['completed_appointments_count']
            : $this->appointments()->where(Appointment::COMPLETED, true)->count();
        $total += self::APPOINTMENT_COST * $completedAppointmentsCount;
        return $total;
    }

    public function totalPaid(): float
    {
        if (array_key_exists('payments_sum_payment_amount', $this->attributes)) {
            return (float) ($this->attributes['payments_sum_payment_amount'] ?? 0);
        }

        return (float) $this->payments()->sum(Payment::PAYMENT_AMOUNT);
    }

    public function outstandingBalance(): float
    {
        return round(
            $this->totalBill() - $this->totalPaid(),
            2
        );
    }

    public function getPatientNameAttribute(): string
    {
        return $this->user->fullName();
    }

    public function prescriptionOn(
        CarbonInterface $date
    ): ?Prescription {
        return $this->prescriptions
            ->filter(fn (Prescription $prescription) =>
                $prescription->date->toDateString()
                    <= $date->toDateString()
            )
            ->sortByDesc(Prescription::DATE)
            ->first();
    }

}
