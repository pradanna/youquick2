<?php

namespace App\Http\Controllers\DataCleaning;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\DataCleaning\Lead;

class CleanController extends Controller
{
    private function parseDateSafe($val)
    {
        if (empty($val)) return null;
        if ($val instanceof \Carbon\Carbon) return $val->format('Y-m-d');
        if ($val instanceof \DateTime) return $val->format('Y-m-d');
        try {
            $parsed = \Carbon\Carbon::parse($val);
            if ($parsed->year < 1900 || $parsed->year > 2100) return null;
            return $parsed->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    public function index()
    {
        return view('data-cleaning.data-cleaning');
    }

    public function login(Request $r)
    {
        if (Auth::attempt(['username' => $r->username, 'password' => $r->password])) {
            return response()->json(Auth::user());
        }
        return response()->json(['error' => 'Invalid credentials'], 401);
    }

    public function logout()
    {
        Auth::logout();
        return response()->json(['ok' => true]);
    }

    public function me()
    {
        return response()->json(Auth::user());
    }

    public function bulkStore(Request $r)
    {
        foreach ($r->rows as $row) {
            Lead::updateOrCreate(
                ['company_name' => $row['COMPANY NAME'] ?? null, 'adress' => $row['ADRESS'] ?? null],
                [
                    // ... (fields)
                    'kota' => $row['KOTA'] ?? null,
                    'produk_type' => $row['PRODUK TYPE'] ?? null,
                    'phone_number' => $row['PHONE NUMBER'] ?? null,
                    'email' => $row['EMAIL'] ?? null,
                    'website' => $row['WEBSITE'] ?? null,
                    'social_media' => $row['SOCIAL MEDIA'] ?? null,
                    'pic' => $row['PIC'] ?? null,
                    'kontak' => $row['KONTAK'] ?? null,
                    'tgl_call' => $this->parseDateSafe($row['TGL CALL'] ?? null),
                    'status_keterangan' => $row['STATUS/KETERANGAN'] ?? null,
                    'pic_internal' => $row['PIC (Internal)'] ?? null,
                    'foll_up' => $row['FOLL UP'] ?? null,
                    'visit' => $row['VISIT'] ?? null,
                    'penawaran' => $row['PENAWARAN'] ?? null,
                    'dealing' => $row['DEALING'] ?? null,
                    'ui_keterangan' => $row['__KETERANGAN'] ?? null,
                    'provinsi' => $row['__PROVINSI'] ?? null,
                    'telemarketing_name' => $row['telemarketing_name'] ?? null,
                ]
            );
        }
        return response()->json(['success' => true]);
    }

    public function destroy(Request $r)
    {
        if ($r->has('items')) {
            return $this->bulkDestroy($r);
        }

        if ($r->has('id')) {
            $deleted = Lead::where('id', $r->id)->delete();
            return response()->json(['deleted' => $deleted]);
        }

        $res = Lead::where('company_name', $r->company_name)
            ->where('adress', $r->adress)
            ->delete();
        return response()->json(['deleted' => $res]);
    }

    public function bulkDestroy(Request $r)
    {
        $items = $r->input('items'); // Expecting array of {id, company_name, adress}
        if (!is_array($items)) return response()->json(['deleted' => 0]);

        $deleted = 0;
        foreach ($items as $item) {
            if (!empty($item['id'])) {
                $res = Lead::where('id', $item['id'])->delete();
            } else {
                $res = Lead::where('company_name', $item['company_name'] ?? '')
                    ->where('adress', $item['adress'] ?? '')
                    ->delete();
            }
            if ($res) $deleted++;
        }

        return response()->json(['deleted' => $deleted, 'total' => count($items)]);
    }

    // Load semua data
    public function getLeads()
    {
        return response()->json(Lead::all());
    }

    // Update data dari Telemarketing
    public function bulkUpdate(Request $r)
    {
        foreach ($r->rows as $row) {
            // Priority: Find by ID (sent by frontend)
            $lead = null;
            if (!empty($row['id'])) {
                $lead = Lead::find($row['id']);
            }
            // Fallback: Find by Company Name (legacy or if ID missing)
            if (!$lead && !empty($row['company_name'])) {
                $lead = Lead::where('company_name', $row['company_name'])->first();
            } else if (!$lead && !empty($row['COMPANY NAME'])) { // Handle old uppercase case just in case
                $lead = Lead::where('company_name', $row['COMPANY NAME'])->first();
            }

            if ($lead) {
                // Update all fields allowed to be edited
                $lead->update([
                    'company_name' => $row['company_name'] ?? $lead->company_name,
                    'kota' => $row['kota'] ?? ($row['KOTA'] ?? $lead->kota),
                    'produk_type' => $row['produk_type'] ?? ($row['PRODUK TYPE'] ?? $lead->produk_type),
                    'adress' => $row['adress'] ?? ($row['ADRESS'] ?? $lead->adress),
                    'phone_number' => $row['phone_number'] ?? ($row['PHONE NUMBER'] ?? $lead->phone_number),
                    'email' => $row['email'] ?? ($row['EMAIL'] ?? $lead->email),
                    'website' => $row['website'] ?? ($row['WEBSITE'] ?? $lead->website),
                    'social_media' => $row['social_media'] ?? ($row['SOCIAL MEDIA'] ?? $lead->social_media),
                    'pic' => $row['pic'] ?? ($row['PIC'] ?? $lead->pic),
                    'kontak' => $row['kontak'] ?? ($row['KONTAK'] ?? $lead->kontak),

                    'status_keterangan' => $row['status_keterangan'] ?? ($row['STATUS/KETERANGAN'] ?? $lead->status_keterangan),
                    'tgl_call' => $this->parseDateSafe($row['tgl_call'] ?? ($row['TGL CALL'] ?? $lead->tgl_call)),
                    'ui_keterangan' => $row['status_keterangan'] ?? ($row['__KETERANGAN'] ?? $lead->ui_keterangan), // Sync UI Ket with Status

                    'pic_internal' => $row['pic_internal'] ?? ($row['PIC (Internal)'] ?? $lead->pic_internal),
                    'foll_up' => $row['foll_up'] ?? ($row['FOLL UP'] ?? $lead->foll_up),
                    'visit' => $row['visit'] ?? ($row['VISIT'] ?? $lead->visit),
                    'penawaran' => $row['penawaran'] ?? ($row['PENAWARAN'] ?? $lead->penawaran),
                    'dealing' => $row['dealing'] ?? ($row['DEALING'] ?? $lead->dealing),

                    'telemarketing_name' => $row['telemarketing_name'] ?? $lead->telemarketing_name,
                ]);
            }
        }
        return response()->json(['updated' => true]);
    }

    // Statistik
    public function stats()
    {
        $total = Lead::count();
        $deal = Lead::where('ui_keterangan', 'Deal')->count();
        $byTele = Lead::selectRaw('telemarketing_name, COUNT(*) as c')
            ->where('ui_keterangan', 'Deal')
            ->groupBy('telemarketing_name')
            ->get();
        return response()->json([
            'total' => $total,
            'deal' => $deal,
            'by_tele' => $byTele
        ]);
    }
}
