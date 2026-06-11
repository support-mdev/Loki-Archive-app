<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'source', 
        'title', 
        'category', 
        'origin', 
        'contact', 
        'website', 
        'tags', 
        'description', 
        'image', 
        ];

        
        private function sanitizeLikeInput(string $value): string {
            return addcslashes($value, '%_\\');
        }


    public function scopeFilter($query, array $filters) {
        if($filters['tag'] ?? false) {
            $tag = $this->sanitizeLikeInput($filters['tag']);
            $query->where('tags', 'like', '%' . $tag . '%');
        }

        if($filters['search'] ?? false) {
            $search = $this->sanitizeLikeInput($filters['search']);
            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('tags', 'like', '%' . $search . '%');
            });
        }

        if ($filters['category'] ?? false) {
            $query->where('category', $filters['category']);
        }
        
    }
        //Relationship with User
        public function user() {
            return $this->belongsTo(User::class, 'user_id');
        }
}
