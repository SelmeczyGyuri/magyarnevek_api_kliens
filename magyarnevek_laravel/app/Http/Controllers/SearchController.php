<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SearchController extends Controller
{
    private const FILTERS = [
        'q', 'sex', 'certificate', 'group',
        'nameStart', 'nameEnd', 'descContains',
        'vhLow', 'vhMixed', 'vhHigh',
        'containVowels', 'containVowelsOnly',
        'containConsonants', 'containConsonantsOnly',
        'syllableMin', 'syllableMax',
        'namedayFrom', 'namedayTo',
        'pageToken',
    ];

    public function index(Request $request)
    {
        $query = array_filter(
            $request->only(self::FILTERS),
            fn ($v) => $v !== null && $v !== ''
        );

        // Legalább egy szűrő kell (a pageToken nem számít annak)
        $searched = collect($query)->except('pageToken')->isNotEmpty();

        if (!$searched) {
            return view('search.index', [
                'names' => [],
                'nextToken' => null,
                'searched' => false,
            ]);
        }

        $query['fields'] = '*';
        $query['limit'] = 20;

        $response = Http::api()->get('/search', $query);

        if ($response->failed()) {
            session()->now('error', 'Hiba történt az adatok lekérdezése során.');

            return view('search.index', [
                'names' => [],
                'nextToken' => null,
                'searched' => true,
            ]);
        }

        return view('search.index', [
            'names' => $this->getNames($response),
            'nextToken' => $this->getNextToken($response),
            'searched' => true,
        ]);
    }

    private function getNames($response)
    {
        $body = json_decode($response->body(), false);
        return $body->data ?? [];
    }

    private function getNextToken($response)
    {
        $body = json_decode($response->body(), false);
        $url = $body->nextPageToken ?? null;

        if (!$url) {
            return null;
        }

        parse_str(parse_url($url, PHP_URL_QUERY) ?? '', $params);

        return $params['pageToken'] ?? $url;
    }
}
