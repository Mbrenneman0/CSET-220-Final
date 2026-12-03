<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $group_id
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Patient> $patients
 * @property-read int|null $patients_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Care_Group newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Care_Group newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Care_Group query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Care_Group whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Care_Group whereGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Care_Group whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Care_Group extends Model
{
    use HasFactory;

    /*
    COLUMN NAMES
        - for ensuring universal naming with autofill
    */
    public const GROUP_ID = 'group_id';

    protected $table = 'care__groups';
    protected $primaryKey = self::GROUP_ID;

    public function patients(): HasMany
    {
        return $this->hasMany(
            Patient::class,
            Patient::GROUP_ID,
            self::GROUP_ID
        );
    }
}
