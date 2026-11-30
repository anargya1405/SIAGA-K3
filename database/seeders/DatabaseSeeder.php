<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{User, Asset, Entry, Supply};
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna Demo
        $users = [
            'hse' => 'Anargya · HSE',
            'management' => 'Manajemen',
            'inspector' => 'Petugas Inspeksi',
            'head' => 'Kepala Bagian Manufaktur',
        ];

        foreach ($users as $role => $name) {
            $u = User::firstOrNew(['email' => $role . '@sakti.test']);
            $u->name = $name;
            $u->password = Hash::make('SaktiDemo!2026');
            $u->role = $role;
            $u->area = ($role === 'head') ? 'Manufaktur' : null;
            $u->save();
        }

        $admin = User::where('role', 'hse')->first();
        $inspector = User::where('role', 'inspector')->first() ?? $admin;

        // 2. Data Inventaris K3
        $assetsData = [];

        // APAR & APAB: 35 unit (#001 - #035)
        // 1: Pos Security | 2-6: Lantai 2 | 7-9: Lantai 1 | 10-32: Manufaktur | 33-35: Area Luar
        for ($i = 1; $i <= 35; $i++) {
            $num = str_pad($i, 3, '0', STR_PAD_LEFT);
            if ($i === 1) {
                $area = 'Pos Security';
            } elseif ($i >= 2 && $i <= 6) {
                $area = 'Lantai 2';
            } elseif ($i >= 7 && $i <= 9) {
                $area = 'Lantai 1';
            } elseif ($i >= 10 && $i <= 32) {
                $area = 'Manufaktur';
            } else {
                $area = 'Area Luar';
            }

            $assetsData[] = [
                'code' => 'APAR-#' . $num,
                'name' => 'APAR & APAB #' . $num,
                'type' => 'APAR & APAB',
                'area' => $area,
                'location' => $area . ($i >= 10 && $i <= 32 ? ' (Zona M-' . ($i - 9) . ')' : ''),
                'status' => in_array($i, [2, 18]) ? 'Perlu tindakan' : 'Siap pakai',
                'due_date' => now()->addDays(($i % 25) + 3)->toDateString(),
            ];
        }

        // Hidran: 13 unit (1-6 & 12-13 Area Luar, 7-11 Area Dalam)
        for ($i = 1; $i <= 13; $i++) {
            $num = str_pad($i, 3, '0', STR_PAD_LEFT);
            $area = ($i >= 7 && $i <= 11) ? 'Area Dalam' : 'Area Luar';
            $assetsData[] = [
                'code' => 'HYD-#' . $num,
                'name' => 'Hidran #' . $num,
                'type' => 'Hidran',
                'area' => $area,
                'location' => $area . ' (Pilar/Box #' . $num . ')',
                'status' => ($i === 8) ? 'Perlu tindakan' : 'Siap pakai',
                'due_date' => now()->addDays(($i % 20) + 5)->toDateString(),
            ];
        }

        // Emergency Exit: 6 unit (1-5 Manufaktur, 6 Warehouse)
        for ($i = 1; $i <= 6; $i++) {
            $num = str_pad($i, 3, '0', STR_PAD_LEFT);
            $area = ($i === 6) ? 'Warehouse' : 'Manufaktur';
            $assetsData[] = [
                'code' => 'EXIT-#' . $num,
                'name' => 'Emergency Exit #' . $num,
                'type' => 'Emergency Exit',
                'area' => $area,
                'location' => $area . ' - Pintu Darurat #' . $num,
                'status' => 'Siap pakai',
                'due_date' => now()->addDays($i * 5)->toDateString(),
            ];
        }

        // Safety Cabinet: 1 unit (Area Transit)
        $assetsData[] = [
            'code' => 'SC-#001',
            'name' => 'Safety Cabinet #001',
            'type' => 'Safety Cabinet',
            'area' => 'Area Transit',
            'location' => 'Area Transit (Gudang Bahan Kimia)',
            'status' => 'Siap pakai',
            'due_date' => now()->addDays(14)->toDateString(),
        ];

        // Kotak P3K: 7 unit (1: Pos Security | 2-6: Manufaktur | 7: Lantai 2)
        for ($i = 1; $i <= 7; $i++) {
            $num = str_pad($i, 3, '0', STR_PAD_LEFT);
            if ($i === 1) {
                $area = 'Pos Security';
            } elseif ($i >= 2 && $i <= 6) {
                $area = 'Manufaktur';
            } else {
                $area = 'Lantai 2';
            }

            $assetsData[] = [
                'code' => 'P3K-#' . $num,
                'name' => 'Kotak P3K #' . $num,
                'type' => 'Kotak P3K',
                'area' => $area,
                'location' => $area . ' (Kotak #' . $num . ')',
                'status' => ($i === 3) ? 'Perlu tindakan' : 'Siap pakai',
                'due_date' => now()->addDays($i * 4)->toDateString(),
            ];
        }

        // Eye Wash: 5 unit (1-4 Manufaktur, 5 Area Luar)
        for ($i = 1; $i <= 5; $i++) {
            $num = str_pad($i, 3, '0', STR_PAD_LEFT);
            $area = ($i === 5) ? 'Area Luar' : 'Manufaktur';
            $assetsData[] = [
                'code' => 'EYE-#' . $num,
                'name' => 'Eye Wash #' . $num,
                'type' => 'Eye Wash',
                'area' => $area,
                'location' => $area . ' (Stasiun Eye Wash #' . $num . ')',
                'status' => 'Siap pakai',
                'due_date' => now()->addDays($i * 6)->toDateString(),
            ];
        }

        // Ruang P3K: 1 unit (Area Luar)
        $assetsData[] = [
            'code' => 'ROOM-#001',
            'name' => 'Ruang P3K #001',
            'type' => 'Ruang P3K',
            'area' => 'Area Luar',
            'location' => 'Area Luar (Dekat Poliklinik / Gate Utama)',
            'status' => 'Siap pakai',
            'due_date' => now()->addDays(21)->toDateString(),
        ];

        // Safety Shower: 1 unit (Area Luar)
        $assetsData[] = [
            'code' => 'SHOWER-#001',
            'name' => 'Safety Shower #001',
            'type' => 'Safety Shower',
            'area' => 'Area Luar',
            'location' => 'Area Luar (Dekat Tangki Limbah / Utility)',
            'status' => 'Siap pakai',
            'due_date' => now()->addDays(15)->toDateString(),
        ];

        // Masukkan atau update seluruh asset ke database
        foreach ($assetsData as $data) {
            $asset = Asset::firstOrNew(['code' => $data['code']]);
            $asset->name = $data['name'];
            $asset->type = $data['type'];
            $asset->area = $data['area'];
            $asset->location = $data['location'];
            $asset->status = $data['status'];
            $asset->due_date = $data['due_date'];
            if (!$asset->token) {
                $asset->token = (string) Str::uuid();
            }
            $asset->save();

            // Isi persediaan khusus Kotak P3K
            if ($asset->type === 'Kotak P3K') {
                $supplies = [
                    ['Kasa steril 16x16', 'box', 15, 5],
                    ['Plester luka roll', 'roll', 20, 8],
                    ['Sarung tangan lateks', 'pasang', 25, 10],
                    ['Povidone Iodine 30ml', 'botol', 6, 2],
                    ['Gunting perban K3', 'pcs', 2, 1],
                ];
                foreach ($supplies as $s) {
                    Supply::firstOrCreate(
                        ['asset_id' => $asset->id, 'name' => $s[0]],
                        [
                            'unit' => $s[1],
                            'stock' => $s[2],
                            'minimum' => $s[3],
                            'expiry' => now()->addMonths(10)->toDateString()
                        ]
                    );
                }
            }

            // Contoh riwayat inspeksi untuk beberapa unit pertama setiap jenis
            if (str_ends_with($data['code'], '#001') || str_ends_with($data['code'], '#002')) {
                $checklists = config('k3.checklists.' . $asset->type, []);
                $checkResult = [];
                foreach ($checklists as $item) {
                    $checkResult[$item] = ($asset->status === 'Perlu tindakan') ? 'Tidak sesuai' : 'Sesuai';
                }

                Entry::firstOrCreate(
                    [
                        'title' => 'Inspeksi ' . $asset->code,
                        'module' => 'inspections'
                    ],
                    [
                        'area' => $asset->area,
                        'category' => ($asset->status === 'Perlu tindakan') ? 'Tidak sesuai' : 'Sesuai',
                        'status' => 'Selesai',
                        'description' => 'Pemeriksaan rutin berkala inventaris ' . $asset->name . '.',
                        'date' => now()->subDays(rand(1, 15))->toDateString(),
                        'asset_id' => $asset->id,
                        'user_id' => $inspector->id,
                        'reporter' => $inspector->name,
                        'checklist' => $checkResult,
                        'submission_key' => (string) Str::uuid(),
                    ]
                );
            }
        }

        // 3. Safety Reports Contoh
        $reports = [
            ['Jalur evakuasi terhalang palet di Manufaktur', 'Manufaktur', 'Unsafe condition', 'Process', 'Palet material menutupi akses pintu darurat EXIT-#002.'],
            ['Penutup dust cover Eye Wash lepas di Area Luar', 'Area Luar', 'Unsafe condition', 'Open', 'Penutup nosel EYE-#005 perlu dibersihkan dan dipasang kembali.'],
            ['Pekerja tidak memakai kacamata pelindung', 'Manufaktur', 'Unsafe action', 'Closed', 'Sosialisasi pemakaian kacamata pelindung telah diberikan.'],
            ['Lantai basah licin di koridor Lantai 1', 'Lantai 1', 'Unsafe condition', 'Closed', 'Telah dipasang wet floor sign dan dibersihkan.'],
            ['Pintu darurat Warehouse seret saat dibuka', 'Warehouse', 'Unsafe condition', 'Open', 'Engsel pintu EXIT-#006 perlu pelumasan dan penyetelan.'],
        ];

        foreach ($reports as $idx => $r) {
            Entry::firstOrCreate(
                ['module' => 'reports', 'title' => $r[0]],
                [
                    'area' => $r[1],
                    'category' => $r[2],
                    'status' => $r[3],
                    'description' => $r[4],
                    'date' => now()->subDays(6 - $idx)->toDateString(),
                    'user_id' => $admin->id,
                    'reporter' => 'Tim HSE',
                    'submission_key' => (string) Str::uuid(),
                ]
            );
        }

        // 4. Jadwal Inspeksi
        $schedules = [
            ['Pemeriksaan bulanan APAR & APAB Manufaktur', 'Manufaktur', 'Inspeksi bulanan', 'Open', 'Jadwal rutin inspeksi tabung APAR/APAB zona 10-32.', now()->addDays(5)->toDateString()],
            ['Inspeksi berkala Hidran Area Luar & Dalam', 'Area Luar', 'Inspeksi bulanan', 'Open', 'Uji pancaran dan periksa kelengkapan box hidran.', now()->addDays(8)->toDateString()],
            ['Pemeriksaan fasilitas P3K seluruh area', 'Pos Security', 'Inspeksi bulanan', 'Open', 'Pemeriksaan stok dan masa kedaluwarsa isi kotak P3K.', now()->addDays(12)->toDateString()],
        ];

        foreach ($schedules as $s) {
            Entry::firstOrCreate(
                ['module' => 'schedule', 'title' => $s[0]],
                [
                    'area' => $s[1],
                    'category' => $s[2],
                    'status' => $s[3],
                    'description' => $s[4],
                    'date' => $s[5],
                    'user_id' => $inspector->id,
                    'reporter' => $inspector->name,
                    'submission_key' => (string) Str::uuid(),
                ]
            );
        }

        // 5. Riwayat Kejadian / Incident
        Entry::firstOrCreate(
            ['module' => 'incidents', 'title' => 'Simulasi Near Miss di Jalur Forklift Manufaktur'],
            [
                'area' => 'Manufaktur',
                'category' => 'Nearmiss',
                'status' => 'Closed',
                'description' => 'Simulasi kejadian near miss saat manuver forklift di dekat zona APAR-#015.',
                'date' => now()->subDays(10)->toDateString(),
                'user_id' => $admin->id,
                'reporter' => 'Tim HSE',
                'submission_key' => (string) Str::uuid(),
            ]
        );
    }
}
