<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'id',
        'item_id',
        'type',
        'user_id',
        'quantity',
        'notes',
        'transaction_date',
        'created_by',
        'updated_by',
    ];
    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if(empty($model-> {$model->getKeyName()})) {
                $model-> { $model->GetKeyName()} = (string) Str::uuid();
            }
       });
    }

    public function item() {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator() {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater() {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
