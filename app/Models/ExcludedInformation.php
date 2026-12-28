<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class ExcludedInformation extends Model
{
    protected $table = 'informasi_dikecualikan';

    protected $fillable = [
        'code',
        'title',
        'responsible_unit',
        'legal_basis',
        'consequence_if_opened',
        'benefit_if_closed',
        'public_interest_consideration',
        'test_result',
        'exclusion_status',
        'examiner_name',
        'examiner_position',
        'tested_at',
        'approved_by_name',
        'approved_by_position',
        'exclusion_period',
        'decision_number',
        'previous_classification',
        'new_classification',
        'classification_change_reason',
        'previous_decision_number',
        'classification_changed_at',
        'version',
        'year',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'tested_at' => 'date',
            'classification_changed_at' => 'date',
            'version' => 'integer',
        ];
    }

    public function generatedDocuments(): MorphMany
    {
        return $this->morphMany(GeneratedDocument::class, 'documentable')->latest('issued_at');
    }
}
