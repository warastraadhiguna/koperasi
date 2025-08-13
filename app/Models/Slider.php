<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Slider extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'text1',
        'text2',
        'image',
        'index',
    ];

    protected static function boot()
    {
        parent::boot();
        $fields = ['image'];
        static::updating(function ($model) use ($fields) {
            foreach ($fields as $field) {
                if ($model->isDirty($field)) {
                    $oldFile = $model->getOriginal($field);

                    if ($oldFile && Storage::disk('public')->exists($oldFile)) {
                        Storage::disk('public')->delete($oldFile);
                    }
                }
            }
        });

        static::deleting(function ($model) use ($fields) {
            foreach ($fields as $field) {
                if ($model->$field && Storage::disk('public')->exists($model->$field)) {
                    Storage::disk('public')->delete($model->$field);
                }
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
