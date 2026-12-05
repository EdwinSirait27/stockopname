<?php

namespace App\Http\Controllers;

use App\Imports\SoImport;
use App\Models\Posopname;
use App\Models\Location;
use App\Models\Posopnameitem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use App\Models\Mtokosoglo;
use App\Models\Posopnamesublocation;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;
use App\Exports\ShowItemExport;
use Maatwebsite\Excel\Facades\Excel;

class dashboardController extends Controller
{
    // public function listPrintLocations()
    // {
    //     $locations = Posopname::with('location')
    //         ->get()
    //         ->map(function ($job) {
    //             return [
    //                 'location' => $job->location->name,
    //                 'note'     => $job->note,
    //             ];
    //         })
    //         ->values();
    //     return response()->json([
    //         'status' => 'OK',
    //         'data' => $locations
    //     ]);
    // }
    /**
     * Daftar lokasi yang punya opname, untuk dipilih di program printer.
     * Satu query join + distinct di mysql_second (tidak memuat semua opname ke memori).
     */
    public function listPrintLocations()
    {
        $locations = DB::connection('mysql_second')
            ->table('pos_opname as o')
            ->join('pos_location as l', 'l.location_id', '=', 'o.location_id')
            ->select('l.name as location', 'o.note')
            ->distinct()
            ->orderBy('l.name')
            ->get()
            ->map(fn ($row) => [
                'location' => $row->location,
                'note'     => $row->note,
            ])
            ->values();

        return response()->json(['status' => 'OK', 'data' => $locations]);
    }

    /**
     * Ambil SATU job cetak (rak berstatus REQ PRINT) untuk satu lokasi.
     *
     * Aman dipanggil bersamaan dari banyak printer/lokasi:
     * - job diklaim dengan UPDATE bersyarat (status masih REQ PRINT), jadi satu rak
     *   hanya bisa diambil oleh satu request walau dua printer polling di detik yang sama;
     * - job tertua dicetak lebih dulu;
     * - kalau render gagal, status dikembalikan ke REQ PRINT supaya job tidak hilang.
     */
    public function checkPrint(Request $request)
    {
        $locationName = trim((string) $request->query('location', ''));

        if ($locationName === '') {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'location wajib diisi (?location=NamaLokasi)',
            ], 400);
        }

        $job = null;
        // Beberapa percobaan: kalau kandidat keburu diambil printer lain, coba job berikutnya
        for ($attempt = 0; $attempt < 3 && !$job; $attempt++) {
            $candidateId = Posopnamesublocation::where('status', 'REQ PRINT')
                ->whereHas('sublocation.location', function ($q) use ($locationName) {
                    $q->where('name', $locationName);
                })
                ->orderBy('date')
                ->orderBy('opname_sub_location_id')
                ->value('opname_sub_location_id');

            if (!$candidateId) {
                break;
            }

            // Klaim atomik: hanya satu request yang mendapat 1 baris terubah
            $claimed = Posopnamesublocation::where('opname_sub_location_id', $candidateId)
                ->where('status', 'REQ PRINT')
                ->update(['status' => 'PRINTED']);

            if ($claimed === 1) {
                $job = Posopnamesublocation::with(
                    'opname',
                    'sublocation.location',
                    'users',
                    'sublocation',
                    'opname.ambildarisublocation'
                )->find($candidateId);
            }
        }

        if (!$job) {
            return response()->json([
                'status' => 'NO JOB',
                'message' => 'Tidak ada job untuk lokasi: ' . $locationName,
            ]);
        }

        try {
            $posopname = Posopname::with('ambildarisublocation', 'location')
                ->where('opname_id', $job->opname_id)
                ->first();

            $posopnameitems = Posopnameitem::select([
                'opname_item_id',
                'opname_id',
                'item_master_id',
                'qty_system',
                'qty_real',
                'note',
                'type',
                'company_id',
                'sub_location_id',
                'opname_sub_location_id',
            ])
                ->with('sublocation', 'opname', 'posopnamesublocation', 'opname.location', 'item', 'item.posunit')
                ->where('opname_sub_location_id', $job->opname_sub_location_id)
                ->get();

            $totalQtyReal = $posopnameitems->reduce(function ($carry, $item) {
                return bcadd($carry, $item->qty_real, 3);
            }, '0');

            $codeCounts = $posopnameitems
                ->groupBy(fn ($item) => $item->item->code ?? '-')
                ->map(fn ($g) => $g->count());

            $html = view('pages.printitem', [
                'posopnamesublocation' => collect([$job]),
                'form_number' => $job->form_number,
                'posopname' => $posopname,
                'posopnameitems' => $posopnameitems,
                'totalQtyReal' => $totalQtyReal,
                'codeCounts' => $codeCounts,
                'forPrinter' => true, // tanpa toolbar layar
            ])->render();
        } catch (\Throwable $e) {
            // Kembalikan job supaya bisa diambil lagi di polling berikutnya
            Posopnamesublocation::where('opname_sub_location_id', $job->opname_sub_location_id)
                ->where('status', 'PRINTED')
                ->update(['status' => 'REQ PRINT']);
            Log::error('checkPrint gagal render, job dikembalikan ke REQ PRINT', [
                'opname_sub_location_id' => $job->opname_sub_location_id,
                'location' => $locationName,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'ERROR',
                'message' => 'Gagal menyiapkan lembar cetak. Job dikembalikan ke antrean.',
            ], 500);
        }

        Log::info('checkPrint: job diambil printer', [
            'opname_sub_location_id' => $job->opname_sub_location_id,
            'form_number' => $job->form_number,
            'location' => $locationName,
            'user_id' => optional($request->user())->id,
        ]);

        return response()->json([
            'status' => 'OK',
            'form_number' => $job->form_number,
            'html' => $html,
        ]);
    }

    public function index()
    {
        $locations = Location::all();
        return view('pages.dashboard', compact('locations'));
    }
    public function getPosopnames(Request $request)
    {
        $query = Posopname::select('pos_opname.*')
            ->with('location', 'ambildarisublocation', 'ambildarisublocation.location');

        if ($request->filled('location_name')) {
            $query->whereHas('location', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->location_name . '%');
            });
        }
        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->where('opname_id', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('location', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });
            });
        }
        return DataTables::of($query)
            ->orderColumn('location.name', function ($query, $order) {
                $query->join('locations', 'locations.id', '=', 'posopnames.location_id')
                    ->orderBy('locations.name', $order);
            })
            ->addColumn('action', function ($posopname) {
                if ($posopname->status === 'CANCELED') {
                    return '
            <button class="btn btn-sm btn-outline-secondary mx-1" disabled title="Opname ini dibatalkan dan tidak bisa dibuka">
                <i class="fas fa-lock" aria-hidden="true"></i> Terkunci
            </button>
        ';
                }
                return '
        <a href="' . route('pages.showdashboard', $posopname->opname_id) . '"
           class="btn btn-sm btn-outline-info mx-1"
           data-bs-toggle="tooltip"
           title="Buka opname ' . e($posopname->opname_id) . ' untuk melihat rak">
            <i class="fas fa-table-list" aria-hidden="true"></i> Lihat rak
        </a>
    ';
            })
            ->editColumn('type', function ($posopname) {
                switch ($posopname->type) {
                    case 0:
                        return 'Global';
                    case 1:
                        return 'Partial';
                    case 2:
                        return 'Per Item';
                    default:
                        return 'Tidak diketahui';
                }
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function approveAll($opname_id)
    {
        $updated = Posopnamesublocation::where('opname_id', $opname_id)
            ->where('status', 'PRINTED')
            ->update(['status' => 'APPROVED']);
        if ($updated > 0) {
            return redirect()->back()->with('success', "$updated data berhasil di-approve.");
        }
        return redirect()->back()->with('error', 'Tidak ada data dengan status PRINTED yang bisa di-approve.');
    }

    public function showitem($opname_sub_location_id)
    {
        Log::info('Masuk ke method showitem', ['opname_sub_location_id' => $opname_sub_location_id]);
        $posopnamesublocation = Posopnamesublocation::with(
            'opname',
            'sublocation.location',
            'users',
            'sublocation',
            'opname.ambildarisublocation'
        )
            ->where('opname_sub_location_id', $opname_sub_location_id)
            ->get();
        $firstSublocation = $posopnamesublocation->first();
        $opname_id = optional($firstSublocation)->opname_id;
        $form_number = optional($firstSublocation)->form_number;
        $posopname = Posopname::with('ambildarisublocation', 'location')
            ->where('opname_id', $opname_id)
            ->get();
        return view('pages.showitem', compact('posopnamesublocation', 'opname_sub_location_id', 'posopname', 'opname_id', 'form_number'));
    }
    public function exportshowitem($opname_sub_location_id)
    {
        $rak = Posopnamesublocation::with('opname.location')
            ->where('opname_sub_location_id', $opname_sub_location_id)
            ->firstOrFail();

        Log::info('Export item rak ke Excel', [
            'opname_sub_location_id' => $opname_sub_location_id,
            'user_id' => Auth::id(),
        ]);

        $safe = fn ($v) => trim(preg_replace(['/[^A-Za-z0-9_]+/', '/-+/'], '-', (string) $v), '-');
        $filename = 'Opname_' . $safe($rak->form_number ?: $opname_sub_location_id)
            . '_' . $safe(optional(optional($rak->opname)->location)->name)
            . '_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(
            new ShowItemExport($opname_sub_location_id, $rak->form_number),
            str_replace('__', '_', $filename)
        );
    }

    public function getshowitem(Request $request)
    {
        $query = Posopnameitem::select('pos_opname_item.*')
            ->with('sublocation', 'opname', 'posopnamesublocation', 'opname.location', 'item', 'item.posunit');

        if ($request->filled('opname_sub_location_id')) {
            $query->whereHas('posopnamesublocation', function ($q) use ($request) {
                $q->where('opname_sub_location_id', $request->opname_sub_location_id);
            });
        }

        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->where('pos_opname_item.opname_item_id', 'like', "%{$search}%")
                    ->orWhere('pos_opname_item.opname_id', 'like', "%{$search}%")
                    ->orWhere('pos_opname_item.item_master_id', 'like', "%{$search}%")
                    ->orWhere('pos_opname_item.qty_system', 'like', "%{$search}%")
                    ->orWhereRaw("CAST(qty_real AS DECIMAL(22,1)) LIKE ?", ["%{$search}%"])
                    ->orWhere('pos_opname_item.note', 'like', "%{$search}%")
                    ->orWhere('pos_opname_item.type', 'like', "%{$search}%")
                    ->orWhere('pos_opname_item.company_id', 'like', "%{$search}%")
                    ->orWhere('pos_opname_item.sub_location_id', 'like', "%{$search}%")
                    ->orWhere('pos_opname_item.opname_sub_location_id', 'like', "%{$search}%")
                    ->orWhereHas('posopnamesublocation', function ($sub) use ($search) {
                        $sub->where('opname_sub_location_id', 'like', "%{$search}%");
                    })

                    ->orWhereHas('item', function ($item) use ($search) {
                        $item->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%")
                            ->orWhere('barcode', 'like', "%{$search}%");
                    });
            });
        }
        return DataTables::of($query)->make(true);
    }
    public function show($opname_id)
    {
        Log::info('Masuk ke method show', ['opname_id' => $opname_id]);
        $posopnamesublocation = Posopnamesublocation::with('opname', 'sublocation.location', 'users', 'sublocation', 'opname.ambildarisublocation')
            ->where('opname_id', $opname_id)
            ->get();
        $posopname = Posopname::with('ambildarisublocation', 'location')
            ->where('opname_id', $opname_id)
            ->get();
        return view('pages.showdashboard', compact('posopnamesublocation', 'opname_id', 'posopname'));
    }
    public function getPosopnamesublocations(Request $request)
    {
        // Admin melihat semua lokasi, tetapi tombol Cetak hanya untuk Bos
        $canPrint = Auth::user()->hasRole('Bos');
        $query = Posopnamesublocation::select('pos_opname_sub_location.*')
            ->with('sublocation', 'opname.location', 'users', 'oxy');
        if ($request->has('opname_id')) {
            $query->where('opname_id', $request->opname_id);
        }
        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->where('opname_sub_location_id', 'like', "%{$search}%")
                    ->orWhere('opname_id', 'like', "%{$search}%")
                    ->orWhere('sub_location_id', 'like', "%{$search}%")
                    ->orWhere('sub_location_name', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhere('form_number', 'like', "%{$search}%")
                    ->orWhere('date', 'like', "%{$search}%")
                    ->orWhere('user_id', 'like', "%{$search}%");
            });
        }
        return DataTables::of($query)
            ->addColumn('action', function ($row) use ($canPrint) {
                $showBtn = '
        <a href="' . route('opname.showitem', $row->opname_sub_location_id) . '"
           class="btn btn-sm btn-outline-primary" title="Lihat item yang sudah dihitung di rak ini">
            <i class="fas fa-eye" aria-hidden="true"></i> Lihat item
        </a>
    ';
                if ($row->status === 'DRAFT') {
                    $printBtn = '
            <button class="btn btn-sm btn-secondary" disabled title="Bisa dicetak setelah penginput menekan Minta cetak">
                <i class="fas fa-print" aria-hidden="true"></i> Cetak
            </button>
        ';
                } elseif (in_array($row->status, ['REQ PRINT', 'PRINTED'])) {
                    $printBtn = '
            <a href="' . route('opname.printitem', $row->opname_sub_location_id) . '"
               class="btn btn-sm btn-primary" target="_blank" title="Buka lembar cetak di tab baru">
                <i class="fas fa-print" aria-hidden="true"></i> Cetak
            </a>
        ';
                } else {
                    $printBtn = '
            <button class="btn btn-sm btn-secondary" disabled title="Bisa dicetak setelah penginput menekan Minta cetak">
                <i class="fas fa-print" aria-hidden="true"></i> Cetak
            </button>
        ';
                }
                // Cetak hanya untuk Bos; Admin hanya melihat item
                return $canPrint ? $showBtn . ' ' . $printBtn : $showBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function printitem(Request $request, $opname_sub_location_id)
    {
        Log::info('Masuk ke method printitem', ['opname_sub_location_id' => $opname_sub_location_id]);
        $posopnamesublocation = Posopnamesublocation::with(
            'opname',
            'sublocation.location',
            'users',
            'sublocation',
            'opname.ambildarisublocation'
        )
            ->where('opname_sub_location_id', $opname_sub_location_id)
            ->firstOrFail();

        // Update bersyarat supaya tidak bentrok dengan printer otomatis (checkPrint)
        Posopnamesublocation::where('opname_sub_location_id', $opname_sub_location_id)
            ->where('status', 'REQ PRINT')
            ->update(['status' => 'PRINTED']);

        $posopname = Posopname::with('ambildarisublocation', 'location')
            ->where('opname_id', $posopnamesublocation->opname_id)
            ->first();

        $posopnameitems = Posopnameitem::select([
            'opname_item_id',
            'opname_id',
            'item_master_id',
            'qty_system',
            'qty_real',
            'note',
            'type',
            'company_id',
            'sub_location_id',
            'opname_sub_location_id'
        ])
            ->with(
                'sublocation',
                'opname',
                'posopnamesublocation',
                'opname.location',
                'item',
                'item.posunit'
            )
            ->where('opname_sub_location_id', $opname_sub_location_id)
            ->get();

        $totalQtyReal = $posopnameitems->reduce(function ($carry, $item) {
            return bcadd($carry, $item->qty_real, 3);
        }, '0');
        $codeCounts = $posopnameitems
            ->groupBy(function ($item) {
                return $item->item->code ?? '-';
            })
            ->map(function ($group) {
                return $group->count();
            });
        return view('pages.printitem', [
            'posopnamesublocation' => collect([$posopnamesublocation]),
            'form_number' => $posopnamesublocation->form_number,
            'posopname' => $posopname,
            'posopnameitems' => $posopnameitems,
            'totalQtyReal' => $totalQtyReal,
            'codeCounts' => $codeCounts
        ]);
    }

   
    // public function checkPrint(Request $request)
    // {
    //     // Ambil nama lokasi dari query string
    //     $locationName = $request->location;

    //     if (!$locationName) {
    //         return response()->json([
    //             'status' => 'ERROR',
    //             'message' => 'location wajib diisi (?location=NamaLokasi)'
    //         ], 400);
    //     }

    //     // Cari job berdasarkan lokasi + status
    //     $job = Posopnamesublocation::with(
    //         'opname',
    //         'sublocation.location',
    //         'users',
    //         'sublocation',
    //         'opname.ambildarisublocation'
    //     )
    //         ->where('status', 'REQ PRINT')
    //         ->whereHas('sublocation.location', function ($q) use ($locationName) {
    //             $q->where('name', $locationName);
    //         })
    //         ->first();

    //     if (!$job) {
    //         return response()->json([
    //             'status' => 'NO JOB',
    //             'message' => 'Tidak ada job untuk lokasi: ' . $locationName
    //         ]);
    //     }

    //     // Ambil data opname
    //     $posopname = Posopname::with('ambildarisublocation', 'location')
    //         ->where('opname_id', $job->opname_id)
    //         ->first();

    //     // Ambil items
    //     $posopnameitems = Posopnameitem::select([
    //         'opname_item_id',
    //         'opname_id',
    //         'item_master_id',
    //         'qty_system',
    //         'qty_real',
    //         'note',
    //         'type',
    //         'company_id',
    //         'sub_location_id',
    //         'opname_sub_location_id'
    //     ])
    //         ->with(
    //             'sublocation',
    //             'opname',
    //             'posopnamesublocation',
    //             'opname.location',
    //             'item',
    //             'item.posunit'
    //         )
    //         ->where('opname_sub_location_id', $job->opname_sub_location_id)
    //         ->get();

    //     // Hitung total real
    //     $totalQtyReal = $posopnameitems->reduce(function ($carry, $item) {
    //         return bcadd($carry, $item->qty_real, 3);
    //     }, '0');


    //     // Count item by code
    //     $codeCounts = $posopnameitems
    //         ->groupBy(fn($item) => $item->item->code ?? '-')
    //         ->map(fn($g) => $g->count());

    //     // Render HTML
    //     $html = view('pages.printitem', [
    //         'posopnamesublocation' => collect([$job]),
    //         'form_number' => $job->form_number,
    //         'posopname' => $posopname,
    //         'posopnameitems' => $posopnameitems,
    //         'totalQtyReal' => $totalQtyReal,
    //         'codeCounts' => $codeCounts
    //     ])->render();

    //     // Update status
    //     $job->update(['status' => 'PRINTED']);

    //     return response()->json([
    //         'status' => 'OK',
    //         'form_number' => $job->form_number,
    //         'html' => $html
    //     ]);
    // }

    public function indexso($opname_id)
    {
        $files = Storage::disk('public')->files('templateso');
        $posopname = Posopname::select('opname_id', 'location_id', 'date')
            ->with('ambildarisublocation', 'location')
            ->where('opname_id', $opname_id)
            ->firstOrFail();
        return view('pages.Importso.Importso', compact('files', 'posopname'));
    }
    public function Importso(Request $request, $opname_id)
    {
        ini_set('max_execution_time', 180);
        $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls'
        ]);
        $errors = [];
        $sublocation = Posopname::with('ambildarisublocation')->where('opname_id', $opname_id)->first();
        if (!$sublocation) {
            return back()->with('failures', ['Gagal menemukan data SO berdasarkan Opname ID']);
        }
        $import = new SoImport(
            $errors,
            $sublocation->opname_id,
            $sublocation->ambildarisublocation->sub_location_id,
            $sublocation->date,
            $sublocation->status ?? 'DRAFT'
        );
        $import->import($request->file('file'));
        $allFailures = [];
        foreach ($import->failures() as $failure) {
            $allFailures[] = "Baris {$failure->row()}: " . implode(', ', $failure->errors());
        }
        if (!empty($errors) || !empty($allFailures)) {
            return back()->withErrors(array_merge($errors, $allFailures));
        }
        return back()->with('success', 'SO import berhasil!');
    }
    public function edit($opname_id)
    {
        Log::info('Masuk ke method editRole', ['opname_id' => $opname_id]);
        $posopnamesublocation = Posopnamesublocation::with('opname')
            ->where('opname_id', $opname_id)
            ->get();
        if (!$posopnamesublocation) {
            Log::warning('Data tidak ditemukan di method edit', ['opname_id' => $opname_id]);
            abort(404, 'Data not found.');
        }
        $userName = Auth::user()->name;
        return view('pages.editdashboard', compact('posopnamesublocation', 'opname_id', 'userName'));
    }
    public function update(Request $request, $kdtoko)
    {
        Log::info('Masuk ke method update', ['kdtoko' => $kdtoko]);
        $validated = $request->validate([
            'kdtoko' => 'required|string|max:255',
            'kettoko' => 'required|string|max:255',
            'personil' => 'required|string|max:255',
        ]);
        $mtokosoglo = Mtokosoglo::find($kdtoko);
        if (!$mtokosoglo) {
            Log::warning('Data tidak ditemukan di method update', ['kdtoko' => $kdtoko]);
            abort(404, 'Data not found.');
        }
        $validated['inpmasuk'] = Auth::user()->name;
        $mtokosoglo->update($validated);
        return redirect()->route('dashboard')->with('success', 'Data berhasil diperbarui.');
    }
    public function downloadso($filename)
    {
        $path = 'templateso/' . $filename;
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->download($path);
        }
        abort(404);
    }
}
 // public function checkPrint()
    // {

    //     $job = Posopnamesublocation::with(
    //         'opname',
    //         'sublocation.location',
    //         'users',
    //         'sublocation',
    //         'opname.ambildarisublocation'
    //     )
    //         ->where('status', 'REQ PRINT')
    //         ->first();
    //     if ($job) {
    //         $posopname = Posopname::with('ambildarisublocation', 'location')
    //             ->where('opname_id', $job->opname_id)
    //             ->first();
    //         $posopnameitems = Posopnameitem::select([
    //             'opname_item_id',
    //             'opname_id',
    //             'item_master_id',
    //             'qty_system',
    //             'qty_real',
    //             'note',
    //             'type',
    //             'company_id',
    //             'sub_location_id',
    //             'opname_sub_location_id'
    //         ])
    //             ->with(
    //                 'sublocation',
    //                 'opname',
    //                 'posopnamesublocation',
    //                 'opname.location',
    //                 'item',
    //                 'item.posunit'
    //             )
    //             ->where('opname_sub_location_id', $job->opname_sub_location_id)
    //             ->get();
    //         $totalQtyReal = $posopnameitems->reduce(function ($carry, $item) {
    //             return bcadd($carry, $item->qty_real, 3);
    //         }, '0');
    //         $codeCounts = $posopnameitems
    //             ->groupBy(function ($item) {
    //                 return $item->item->code ?? '-';
    //             })
    //             ->map(function ($group) {
    //                 return $group->count();
    //             });
    //         $html = view('pages.printitem', [
    //             'posopnamesublocation' => collect([$job]),
    //             'form_number' => $job->form_number,
    //             'posopname' => $posopname,
    //             'posopnameitems' => $posopnameitems,
    //             'totalQtyReal' => $totalQtyReal,
    //             'codeCounts' => $codeCounts
    //         ])->render();
    // $job->update(['status' => 'PRINTED']);
    //         return response()->json([
    //             'status' => 'OK',
    //             'form_number' => $job->form_number,
    //             'html' => $html
    //         ]);
    //     }
    //     return response()->json(['status' => 'NO JOB']);
    // }
    // public function checkPrint(Request $request)
    // {
    //     // 1. Ambil lokasi dari query param
    //     $locationId = $request->location_id;

    //     if (!$locationId) {
    //         return response()->json([
    //             'status' => 'ERROR',
    //             'message' => 'location_id wajib diisi'
    //         ], 400);
    //     }

    //     // 2. Cari job berdasarkan lokasi
    //     $job = Posopnamesublocation::with(
    //         'opname',
    //         'sublocation.location',
    //         'users',
    //         'sublocation',
    //         'opname.ambildarisublocation'
    //     )
    //         ->where('status', 'REQ PRINT')
    //         ->whereHas('sublocation.location', function ($q) use ($locationId) {
    //             $q->where('name', $locationId);
    //         })
    //         ->first();

    //     // 3. Jika tidak ada job
    //     if (!$job) {
    //         return response()->json([
    //             'status' => 'NO JOB',
    //             'message' => 'Tidak ada job untuk location_id ' . $locationId
    //         ]);
    //     }

    //     // 4. Ambil data posopname
    //     $posopname = Posopname::with('ambildarisublocation', 'location')
    //         ->where('opname_id', $job->opname_id)
    //         ->first();

    //     // 5. Ambil item di sublocation tersebut
    //     $posopnameitems = Posopnameitem::select([
    //         'opname_item_id',
    //         'opname_id',
    //         'item_master_id',
    //         'qty_system',
    //         'qty_real',
    //         'note',
    //         'type',
    //         'company_id',
    //         'sub_location_id',
    //         'opname_sub_location_id'
    //     ])
    //         ->with(
    //             'sublocation',
    //             'opname',
    //             'posopnamesublocation',
    //             'opname.location',
    //             'item',
    //             'item.posunit'
    //         )
    //         ->where('opname_sub_location_id', $job->opname_sub_location_id)
    //         ->get();

    //     // 6. Hitung total
    //     $totalQtyReal = $posopnameitems->reduce(function ($carry, $item) {
    //         return bcadd($carry, $item->qty_real, 3);
    //     }, '0');

    //     // 7. Hitung count item berdasarkan kode
    //     $codeCounts = $posopnameitems
    //         ->groupBy(function ($item) {
    //             return $item->item->code ?? '-';
    //         })
    //         ->map(function ($group) {
    //             return $group->count();
    //         });

    //     // 8. Render HTML
    //     $html = view('pages.printitem', [
    //         'posopnamesublocation' => collect([$job]),
    //         'form_number' => $job->form_number,
    //         'posopname' => $posopname,
    //         'posopnameitems' => $posopnameitems,
    //         'totalQtyReal' => $totalQtyReal,
    //         'codeCounts' => $codeCounts
    //     ])->render();

    //     // 9. Update status setelah diprint
    //     $job->update(['status' => 'PRINTED']);

    //     // 10. Response JSON
    //     return response()->json([
    //         'status' => 'OK',
    //         'form_number' => $job->form_number,
    //         'html' => $html
    //     ]);
    // }