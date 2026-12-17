<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckPhoneRequest;
use Sanvalabs\BdPhone\Facades\BdPhone;

class PhoneController extends Controller
{
    public function show()
    {
        return view('phone', [
            'operators' => array_unique(config('bd-phone.operators')),
        ]);
    }

    public function check(CheckPhoneRequest $request)
    {
        $phone = $request->validated('phone');

        return back()->withInput()->with('result', [
            'input' => $phone,
            'normalized' => BdPhone::normalize($phone),
            'operator' => BdPhone::operator($phone),
            'international' => BdPhone::international($phone),
        ]);
    }
}
