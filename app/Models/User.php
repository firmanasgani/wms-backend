<?php
    namespace App\Models;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Foundation\Auth\User as Authenticatable;
    use Illuminate\Notifications\Notifiable;
    use Laravel\Sanctum\HasApiTokens;
    use Illuminate\Support\Str;

    class User extends Authenticatable {
        use HasApiTokens, HasFactory, Notifiable;

        protected $keyType = 'string';
        public $incrementing = false;
        protected $fillable = [
            'id',
            'name',
            'email',
            'password',
            'role',
        ];

        protected $hidden = [
            'password'
        ];

        protected static function boot() {
            parent::boot();

            static::creating(function ($model) {
                if(empty($model-> {$model->getKeyName()})) {
                    $model-> { $model->GetKeyName()} = (string) Str::uuid();
                }
           });
        }

       
    }
?>