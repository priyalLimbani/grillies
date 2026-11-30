<?php
namespace App\Http\Requests;
trait HasLocation
{
    public function locations()
    {
        $locations = collect($this->get('locations'));
        $flattened  = $locations->map(function($value) {
            return array_map(function($v) {
                return floatval (substr($v, 2));
            }, $value);
        });
        return $flattened->toArray();
    }
}
