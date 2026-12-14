<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NameController extends Controller
{
    private const FILTERS = ['firstLetter', 'sex', 'certificate', 'group', 'search', 'searchIn', 'pageToken'];

    public function index(Request $request)
    {
        $query = array_filter(
            $request->only(self::FILTERS),
            fn ($v) => $v !== null && $v !== ''
        );
        $query['fields'] = '*';
        $query['limit'] = 20;

        $response = Http::api()->get('/names', $query);

        if ($response->failed()) {
            session()->now('error', 'Hiba történt az adatok lekérdezése során.');

            return view('names.index', [
                'names' => [],
                'nextToken' => null,
                'filters' => $request->only(self::FILTERS),
            ]);
        }

        return view('names.index', [
            'names' => $this->getNames($response),
            'nextToken' => $this->getNextToken($response),
            'filters' => $request->only(self::FILTERS),
        ]);
    }

    public function show($name)
    {
        $response = Http::api()->get('/names/' . rawurlencode($name), ['fields' => '*']);

        if ($response->failed()) {
            return redirect()
                ->route('names.index')
                ->with('error', 'A név nem található.');
        }

        $nameData = $this->getName($response);

        // Kapcsolódó adatok (ha nincs adat, üresen hagyjuk)
        $namedays = $this->getNamedays(Http::api()->get('/namedays/' . rawurlencode($name)));
        $forms = $this->getForms(Http::api()->get('/name-forms/' . rawurlencode($name)));

        return view('names.show', [
            'entity' => $nameData,
            'namedays' => $namedays,
            'forms' => $forms,
        ]);
    }

    private function getNames($response)
    {
        $body = json_decode($response->body(), false);
        return $body->data ?? [];
    }

    private function getName($response)
    {
        return json_decode($response->body(), false);
    }

    private function getNamedays($response)
    {
        if ($response->failed()) {
            return [];
        }
        $body = json_decode($response->body(), false);
        return $body->dates ?? [];
    }

    private function getForms($response)
    {
        if ($response->failed()) {
            return null;
        }
        $body = json_decode($response->body(), false);
        return $body->forms ?? null;
    }

    private function getNextToken($response)
    {
        $body = json_decode($response->body(), false);
        $url = $body->nextPageToken ?? null;

        if (!$url) {
            return null;
        }

        // Csak a token kell, nem a teljes URL
        parse_str(parse_url($url, PHP_URL_QUERY) ?? '', $params);

        return $params['pageToken'] ?? $url;
    }
}
