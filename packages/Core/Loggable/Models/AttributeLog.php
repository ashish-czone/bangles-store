<?php
namespace Czone\Core\Loggable\Models;


use Czone\Core\Users\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;


class AttributeLog extends \Eloquent
{


    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'core_attribute_logs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'attribute',
        'old_value',
        'new_value',
        'loggable_id',
        'loggable_type',
        'set',
    ];

	protected $casts    =   [
		'user_id'   =>  'integer'
	];

    /**
     * Relation to user who made the change.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Polymorphic relation to model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function model(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope to find changes of a given type.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $type
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to find changes in a given set.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $set
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInSet(Builder $query, string $set): Builder
    {
        return $query->where('set', $set);
    }

    /**
     * Scope to group changes by set.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeGroupedBySet(Builder $query): Builder
    {
        return $query->groupBy('set');
    }


}
