<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;
use App\Models\County;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\CitiesListMail;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CityController extends Controller
{
    public function index(Request $request)
    {
        $counties = County::orderBy('name')->get();
        $countyId = $request->integer('county_id');
        $letter   = $request->input('letter');

        $query = City::with('county');

        if ($countyId) {
            $query->where('county_id', $countyId);
        }
        if ($letter !== null && $letter !== '') {
            // prefix filter; case-insensitive; relies on DB collation
            $query->where('name', 'LIKE', $letter . '%');
        }

        $cities = $query->orderBy('name')->paginate(25)->appends($request->query());

        return view('cities.index', compact('counties', 'cities', 'countyId', 'letter'));
    }

    public function export(Request $request)
    {
        $format   = $request->input('format', 'csv'); // csv|pdf
        $countyId = $request->integer('county_id');
        $letter   = $request->input('letter');

        $cities = City::with('county')
            ->when($countyId, fn($q) => $q->where('county_id', $countyId))
            ->when($letter !== null && $letter !== '', fn($q) => $q->where('name', 'LIKE', $letter.'%'))
            ->orderBy('name')
            ->get();

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('cities.export-pdf', ['cities' => $cities]);
            $filename = 'cities_export.pdf';
            return $pdf->download($filename);
        }

        // CSV by streaming
        $filename = 'cities_export.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($cities) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['Postal Code', 'City', 'County'], ';');
            foreach ($cities as $c) {
                fputcsv($out, [$c->postal_code, $c->name, $c->county->name ?? ''], ';');
            }
            fclose($out);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    public function email(Request $request)
    {
        $data = $request->validate([
            'email'     => ['required', 'email'],
            'county_id' => ['nullable', 'integer', 'exists:counties,id'],
            'letter'    => ['nullable', 'string', 'max:10'],
        ]);

        $cities = City::with('county')
            ->when($data['county_id'] ?? null, fn($q, $cid) => $q->where('county_id', $cid))
            ->when(($data['letter'] ?? '') !== '', fn($q, $letter) => $q->where('name', 'LIKE', $letter.'%'))
            ->orderBy('name')
            ->get();

        // Generate PDF in-memory
        $pdf = Pdf::loadView('cities.export-pdf', ['cities' => $cities])->output();

        Mail::to($data['email'])->send(new CitiesListMail($pdf));

        return back()->with('status', 'Email sent with the filtered PDF attached.');
    }
}