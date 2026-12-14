<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class StatController extends Controller
{
    private const FILTERS = ['name', 'year', 'compare', 'sex', 'limit'];

    public function index(Request $request)
    {
        $query = array_filter(
            $request->only(self::FILTERS),
            fn ($v) => $v !== null && $v !== ''
        );

        $searched = !empty($query);

        if (!$searched) {
            return view('stats.index', [
                'stats' => [],
                'searched' => false,
            ]);
        }

        $response = Http::api()->get('/stats', $query);

        if ($response->failed()) {
            session()->now('error', 'Hiba történt az adatok lekérdezése során.');

            return view('stats.index', [
                'stats' => [],
                'searched' => true,
            ]);
        }

        return view('stats.index', [
            'stats' => $this->getStats($response),
            'searched' => true,
        ]);
    }

    private function getStats($response)
    {
        $body = json_decode($response->body(), false);
        return $body->data ?? [];
    }
}
