<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\BasisAturan;
use App\Models\DetailBasisAturan;
use App\Models\Konsultasi;
use App\Models\DetailKonsultasi;
use App\Models\DetailPenyakit;
use Carbon\Carbon;

class KonsultasiController extends Controller
{
    public function index()
    {
        return view('konsultasi.index');
    }

    /**
     * API endpoint to get questions (symptoms) with their associated diseases
     */
    public function getQuestions()
    {
        $questions = DetailBasisAturan::with(['gejala', 'basisAturan.penyakit'])
            ->join('gejalas', 'detail_basis_aturans.gejala_id', '=', 'gejalas.id')
            ->orderBy('gejalas.kode', 'ASC')
            ->select('detail_basis_aturans.*')
            ->get()
            ->map(function ($item) {
                return [
                    'idgejala' => $item->gejala_id,
                    'nmgejala' => $item->gejala->nmgejala,
                    'idpenyakit' => $item->basisAturan->penyakit_id,
                    'idaturan' => $item->basis_aturan_id,
                ];
            });

        return response()->json($questions);
    }

    /**
     * Process consultation using Forward Chaining method
     */
    public function proses(Request $request)
    {
        $request->validate([
            'nmpengguna' => 'required|string|max:255',
        ]);

        // Create consultation record
        $konsultasi = Konsultasi::create([
            'tanggal' => Carbon::now()->toDateString(),
            'nama_pengguna' => $request->nmpengguna,
        ]);

        // Collect selected symptoms
        $selectedGejala = [];
        foreach ($request->all() as $key => $value) {
            if (str_starts_with($key, 'jawaban')) {
                $index = substr($key, 7);
                $idgejala = $request->input('idgejala' . $index);
                if ($value === 'ya') {
                    $selectedGejala[] = $idgejala;
                }
            }
        }

        // Insert selected symptoms into detail_konsultasi
        foreach ($selectedGejala as $gejalaId) {
            DetailKonsultasi::create([
                'konsultasi_id' => $konsultasi->id,
                'gejala_id' => $gejalaId,
            ]);
        }

        // Determine diseases based on selected symptoms (Forward Chaining)
        $selectedPenyakit = [];
        foreach ($selectedGejala as $gejalaId) {
            $aturans = DetailBasisAturan::where('gejala_id', $gejalaId)
                ->with('basisAturan')
                ->get();

            foreach ($aturans as $aturan) {
                $penyakitId = $aturan->basisAturan->penyakit_id;
                if (!in_array($penyakitId, $selectedPenyakit)) {
                    $selectedPenyakit[] = $penyakitId;
                }
            }
        }

        // Calculate accuracy for each disease
        foreach ($selectedPenyakit as $penyakitId) {
            // Count total gejala for this penyakit
            $totalGejala = DetailBasisAturan::whereHas('basisAturan', function ($q) use ($penyakitId) {
                $q->where('penyakit_id', $penyakitId);
            })->count();

            // Count matched symptoms
            $matched = 0;
            foreach ($selectedGejala as $gejalaId) {
                $exists = DetailBasisAturan::where('gejala_id', $gejalaId)
                    ->whereHas('basisAturan', function ($q) use ($penyakitId) {
                        $q->where('penyakit_id', $penyakitId);
                    })->exists();

                if ($exists) {
                    $matched++;
                }
            }

            // Calculate percentage
            $accuracy = $totalGejala > 0 ? round(($matched / $totalGejala) * 100, 2) : 0;

            // Save diagnosis result
            DetailPenyakit::create([
                'konsultasi_id' => $konsultasi->id,
                'penyakit_id' => $penyakitId,
                'persentase' => $accuracy,
            ]);
        }

        return redirect()->route('konsultasi.hasil', $konsultasi->id);
    }

    /**
     * Display consultation results
     */
    public function hasil($id)
    {
        $konsultasi = Konsultasi::findOrFail($id);

        $hasilPenyakit = DetailPenyakit::where('konsultasi_id', $id)
            ->where('persentase', '>=', 20)
            ->with('penyakit')
            ->orderByDesc('persentase')
            ->get();

        $gejalaDipilih = DetailKonsultasi::where('konsultasi_id', $id)
            ->with('gejala')
            ->get();

        return view('konsultasi.hasil', compact('konsultasi', 'hasilPenyakit', 'gejalaDipilih'));
    }
}
