<?php
    namespace App\Models;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Support\Str;

    class Item extends Model {
        use HasFactory;

        protected $table = 'items';
        protected $keyType = 'string';
        public $incrementing = false;
        protected $fillable = [
            'id',
            'name',
            'sku',
            'stock',
            'rack_location',
            'description',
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

        public function transactions() {
            return $this->hasMany(
                transactions::class, 'item_id'
            );
        }

        public function creator() {
            return $this->belongsTo(User::class, 'created_by');
        }

        public function updater() {
            return $this->belongsTo(User::class, 'updated_by');
        }

    }

?>