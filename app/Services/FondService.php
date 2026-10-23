<?php

namespace App\Services;

use App\FanTaqsimot;

class FondService
{
    /**
     * Berilgan sinf + fan nomi uchun fondda qolgan (taqsimlanmagan) kitob sonini hisoblaydi.
     */
    public function qoldiq($sinf, $fanNomi, $umumiySoni)
    {
        $taqsimlangan = FanTaqsimot::where('sinf', $sinf)
            ->where('fan_nomi', $fanNomi)
            ->sum('berilgan_soni');

        return max(0, $umumiySoni - $taqsimlangan);
    }
}