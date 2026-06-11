<?php
 
namespace App\Services;
 
use App\Models\DeliveryCharge;
 
class DeliveryChargesCalculator
{
    public function calculate(
        string $fromCity,
        string $toCity,
        string $deliveryType,
        float  $weight,
        bool   $isFragile = false
    ): array {
  
        $rate = DeliveryCharge::where('from_city', $fromCity)
            ->where('to_city', $toCity)
            ->where('delivery_type', $deliveryType)
            ->where('is_active', true)
            ->first();
 
        if ($rate) {
            $baseCharge    = $rate->base_rate;
            $weightCharge  = $weight * $rate->per_kg_rate;
            $typeSurcharge = $isFragile ? $rate->fragile_surcharge : 0;
        } else {
        
            $baseRates  = ['normal' => 150, 'express' => 300, 'same_day' => 500];
            $perKgRates = ['normal' => 30,  'express' => 50,  'same_day' => 80];
 
            $baseCharge    = $baseRates[$deliveryType]  ?? 150;
            $weightCharge  = $weight * ($perKgRates[$deliveryType] ?? 30);
            $typeSurcharge = $isFragile ? 100 : 0;
        }
 
        return [
            'base_charge'    => round($baseCharge, 2),
            'weight_charge'  => round($weightCharge, 2),
            'type_surcharge' => round($typeSurcharge, 2),
            'total_charge'   => round($baseCharge + $weightCharge + $typeSurcharge, 2),
        ];
    }
}
 