<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class File extends Model
{
    protected $guarded = [];

    protected $keyType = 'string';

    protected $primaryKey = 'id';

    /**
     * Gets the user that uploaded the file
     *
     * @return BelongsTo
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Get the attachments that use the file. The same image can be used in several reports.
     *
     * @return HasMany<TrainingObjectAttachment, $this>
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(TrainingObjectAttachment::class);
    }

    /**
     * Get the full server path.
     * Can simply be called as $file->full_path
     *
     * @return string
     */
    public function getFullPathAttribute()
    {
        return 'public/files/' . $this->path;
    }
}
