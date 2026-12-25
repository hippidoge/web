<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
class Turtle extends Model {
 use HasFactory, SoftDeletes;
 protected $fillable = ['name','latin_name','description','details','image_path','discovered_at','user_id'];
 protected $casts = ['discovered_at'=>'date:d.m.Y'];
 public function user() { return $this->belongsTo(User::class); }
 protected static function booted(): void {
   static::updating(function (Turtle $turtle) { if (Auth::check() && !Auth::user()->is_admin && $turtle->user_id !== Auth::id()) abort(403); });
   static::deleting(function (Turtle $turtle) { if (Auth::check() && !Auth::user()->is_admin && $turtle->user_id !== Auth::id()) abort(403); });
 }
}
