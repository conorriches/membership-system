<?php

namespace BB\Http\Controllers;

use BB\Entities\Equipment;
use BB\Entities\Induction;
use BB\Entities\KeyFob;
use Illuminate\Http\Request;

class EquipmentKeyFobApiController extends Controller
{
    public function __invoke(Request $request)
    {
        $equipment = Equipment::where('requires_induction', true)->get();

        $result = $equipment->map(function ($item) {
            $userIds = Induction::where('key', $item->induction_category)
                ->trained()
                ->pluck('user_id');

            $fobs = KeyFob::active()
                ->whereIn('user_id', $userIds)
                ->get()
                ->map(function ($fob) {
                    return [
                        'key_id' => $fob->key_id,
                        'user_id' => $fob->user_id,
                    ];
                });

            return [
                'id' => $item->id,
                'name' => $item->name,
                'fobs' => $fobs,
            ];
        });

        return response()->json($result);
    }
}
