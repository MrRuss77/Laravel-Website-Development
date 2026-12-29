<?php

namespace App\Models;

use App\Enums\BloodGroup;
use App\Enums\RequestStatus;
use App\Enums\Urgency;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// "status" is left out of Fillable on purpose, so that a submitted form
// cannot approve its own request.
#[Fillable(['blood_group', 'units_required', 'city', 'hospital_name', 'urgency'])]
class BloodRequest extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'blood_group' => BloodGroup::class,
            'units_required' => 'integer',
            'urgency' => Urgency::class,
            'status' => RequestStatus::class,
        ];
    }

    /**
     * A blood request belongs to the user who made it.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
