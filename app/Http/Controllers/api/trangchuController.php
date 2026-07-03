<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\YeuCau;
use Illuminate\Http\Request;

class trangchuController extends Controller
{
    public function DashBoard(string $mssv)
    {

        $YeuCaus = YeuCau::with('LichSuTrangThai')->where('MSSV', '=', $mssv)->get();
        $dangXuLy = 0;
        $hoanThanh = 0;
        $huy = 0;
        $choXuLy = 0;

        foreach ($YeuCaus as $YeuCau) {
            $trangthaimoinhat = $YeuCau->lichSuTrangThais()->get()->sortByDesc('NgayCapNhat')->first();

            if (!$trangthaimoinhat) {
                continue;
            }

            switch ($trangthaimoinhat->TrangThai) {
                case 'DANG_XU_LY':
                    $dangXuLy++;
                    break;

                case 'HOAN_THANH':
                    $hoanThanh++;
                    break;

                case 'HUY':
                    $huy++;
                    break;

                case 'CHO_XU_LY':
                    $choXuLy++;
                    break;
            }
        }
        return response()->json([
            'tongYeuCau' => $YeuCaus->count(),
            'choXuLy' => $choXuLy,
            'dangXuLy' => $dangXuLy,
            'hoanThanh' => $hoanThanh,
            'huy' => $huy
        ]);
    }
}
