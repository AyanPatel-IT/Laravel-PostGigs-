<?php

namespace App\Models;

use App\Http\Controllers\UserController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    protected $table = 'listing';
    // protected $fillable = ['title', 'company', 'location', 'website', 'email', 'description', 'tags'];

    use HasFactory;

    public function scopeFilter($query, array $filters)
    {
        if ($filters['tag'] ?? FALSE) {
            $query->where('tags', 'like', '%' . request('tag') . '%');
        }

        if ($filters['search'] ?? FALSE) {
            $query->where('company', 'like', '%' . request('search') . '%')
                ->orWhere('title', 'like', '%' . request('search') . '%');
        }
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
