<?php

namespace App\Controllers;

use App\Models\PeriodeModel;
use App\Models\ProgramKerjaModel;
use App\Models\StrukturKepengurusanModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $periodeModel = new PeriodeModel();
        $prokerModel = new ProgramKerjaModel();
        $strukturModel = new StrukturKepengurusanModel();

        $activePeriode = $periodeModel->getActivePeriode();

        $data = [
            'title' => 'Dashboard',
            'activePeriode' => $activePeriode,
            'totalAnggotaAktif' => 0,
            'totalProker' => 0,
            'chartData' => []
        ];

        if ($activePeriode) {
            // Total Proker berjalan di periode aktif
            $data['totalProker'] = $prokerModel->where('ID_PERIODE', $activePeriode['ID_PERIODE'])->countAllResults();

            // Struktur & Anggota
            $struktur = $strukturModel->getStrukturWithDetails($activePeriode['ID_PERIODE']);
            
            // Hitung anggota unik (satu orang bisa punya >1 jabatan, kita hitung distinct anggota)
            $anggotaUnik = [];
            $distribusiDept = [];

            foreach ($struktur as $s) {
                $anggotaUnik[$s['ID_ANGGOTA']] = true;
                
                // Distribusi departemen
                $dept = $s['NAMA_DEPARTEMEN'];
                if (!isset($distribusiDept[$dept])) {
                    $distribusiDept[$dept] = 0;
                }
                $distribusiDept[$dept]++;
            }

            $data['totalAnggotaAktif'] = count($anggotaUnik);
            
            // Format for Chart.js
            $data['chartLabels'] = array_keys($distribusiDept);
            $data['chartValues'] = array_values($distribusiDept);
        }

        return view('dashboard/index', $data);
    }
}
