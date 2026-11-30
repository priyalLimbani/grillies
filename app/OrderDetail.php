<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class OrderDetail extends Model
{
    //
    protected $guarded=[];
     public function combo()
    {
      return $this->belongsTo(Combo::class, 'combo_id');
    }
     public function can()
    {
      return $this->belongsTo(Can::class, 'can_id');
    }
    public function cheese()
    {
      return $this->belongsTo(Cheese::class, 'cheese_id');
    }
    public function grillsauce()
    {
      return $this->belongsTo(GrillSauce::class, 'grill_sauce_id');
    }
    public function bun()
    {
      return $this->belongsTo(Bun::class, 'bun_id');
    }
    public function beans()
    {
      return $this->belongsTo(Bean::class, 'beans_id');
    }
    public function salsa()
    {
      return $this->belongsTo(Salsa::class, 'salsa_id');
    }
    public function burrito()
    {
      return $this->belongsTo(BurritoTortilla::class, 'tortilla_id');
    }
    public function taco()
    {
      return $this->belongsTo(TacoTortilla::class, 'tortilla_id');
    }
    public function salad()
    {
      return $this->belongsTo(Salad::class, 'salad_id');
    }
    public function proteinname()
    {
      return $this->belongsTo(ProteinForSide::class, 'protein');
    }
    public function dippingsauce()
    {
      return $this->belongsTo(DippingSauce::class, 'dipping_sauce');
    }
    public function lemonade()
    {
      return $this->belongsTo(LemonadeType::class, 'lemonade_id');
    }
    public function topping()
    {
      return $this->belongsTo(FruitTopping::class, 'fruit_topping');
    }
    public function icecreamname()
    {
      return $this->belongsTo(IceCream::class, 'icecream');
    }
    public function category()
    {
      return $this->belongsTo(ProductCategory::class, "category_id");
    }
}
