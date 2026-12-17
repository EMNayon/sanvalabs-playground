<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Sanvalabs\BdLocations\Models\Division;
use Sanvalabs\BdLocations\Models\Upazila;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        return view('locations', [
            'divisions' => Division::withCount(['districts', 'upazilas'])->orderBy('name')->get(),
            'search' => $search,
            'results' => $search === '' ? collect() : $this->search($search),
        ]);
    }

    /**
     * Full details of one upazila, for the dropdown's result card.
     */
    public function upazila(Upazila $upazila)
    {
        $upazila->load('district.division');

        return response()->json([
            'upazila' => $upazila->only('name', 'name_bn', 'bbs_code', 'lat', 'lon'),
            'district' => $upazila->district->only('name', 'name_bn', 'bbs_code'),
            'division' => $upazila->district->division->only('name', 'name_bn', 'bbs_code'),
        ]);
    }

    protected function search(string $term)
    {
        return Upazila::with('district.division')
            ->where(fn ($query) => $query->where('name', 'like', "%{$term}%")->orWhere('name_bn', 'like', "%{$term}%"))
            ->orderBy('name')
            ->limit(25)
            ->get();
    }
}
