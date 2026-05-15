<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Extracurricular;
use App\Models\Jurusan;
use App\Models\News;
use Illuminate\Http\JsonResponse;

class PublikApiController extends Controller
{
    public function berita(): JsonResponse
    {
        return response()->json(News::query()->where('is_published', true)->latest()->paginate(10));
    }

    public function jurusan(): JsonResponse
    {
        return response()->json(Jurusan::query()->with('subJurusans')->orderBy('kode')->get());
    }

    public function ekskul(): JsonResponse
    {
        return response()->json(Extracurricular::query()->with('achievements')->where('is_active', true)->get());
    }
}
