<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class FoodService extends Model
{
  protected $fillable = ['name', 'description', 'phone', 'website', 'online', 'cash'];
  protected $casts = [
    'online' => 'boolean',
    'cash' => 'boolean',
  ];
}
