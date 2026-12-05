<?php

namespace App\Models;

use Database\Factories\SkillFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    /** @use HasFactory<SkillFactory> */
    use HasFactory;

    use HasFactory;

    protected $fillable = ['name'];

    public function jobListings(): BelongsToMany
    {
        return $this->belongsToMany(JobListing::class);
    }
}
