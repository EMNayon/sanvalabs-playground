<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use InvalidArgumentException;
use Sanvalabs\BanglaConverter\Facades\BanglaNumber;

class BanglaConverterController extends Controller
{
    protected const FORMATS = ['j F Y', 'l, j F Y', 'D, j M Y', 'd/m/Y', 'h:i A', 'j F Y, h:i A'];

    public function __invoke(Request $request)
    {
        $number = trim((string) $request->query('number', '1250000'));
        $english = BanglaNumber::toEnglish($number);

        try {
            $words = BanglaNumber::toWords($english);
        } catch (InvalidArgumentException) {
            $words = null;
        }

        try {
            $date = Carbon::parse($request->query('date', now()->format('Y-m-d\TH:i')));
        } catch (Exception) {
            $date = now();
        }

        return view('bangla', [
            'number' => $number,
            'digits' => BanglaNumber::convert($english),
            'english' => $english,
            'words' => $words,
            'date' => $date,
            'format' => (string) $request->query('format', 'l, j F Y, h:i A'),
            'formats' => self::FORMATS,
        ]);
    }
}
