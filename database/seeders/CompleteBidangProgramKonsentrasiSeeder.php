<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompleteBidangProgramKonsentrasiSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        DB::table('konsentrasi_keahlian')->delete();
        DB::table('program_keahlian')->delete();
        DB::table('bidang_keahlian')->delete();

        // Data Bidang Keahlian, Program Keahlian, dan Konsentrasi Keahlian
        $data = [
            [
                'bidang' => 'Teknologi Informasi dan Komunikasi',
                'programs' => [
                    [
                        'program' => 'Teknik Komputer dan Jaringan',
                        'konsentrasi' => [
                            'Teknik Komputer dan Jaringan',
                            'Teknik Komputer',
                            'Teknik Jaringan Komputer dan Telekomunikasi'
                        ]
                    ],
                    [
                        'program' => 'Rekayasa Perangkat Lunak',
                        'konsentrasi' => [
                            'Rekayasa Perangkat Lunak',
                            'Pengembangan Aplikasi Mobile',
                            'Pengembangan Game'
                        ]
                    ],
                    [
                        'program' => 'Multimedia',
                        'konsentrasi' => [
                            'Desain Komunikasi Visual',
                            'Animasi',
                            'Produksi Film dan Video'
                        ]
                    ]
                ]
            ],
            [
                'bidang' => 'Teknologi dan Rekayasa',
                'programs' => [
                    [
                        'program' => 'Teknik Otomotif',
                        'konsentrasi' => [
                            'Teknik Kendaraan Ringan',
                            'Teknik Sepeda Motor',
                            'Teknik Alat Berat'
                        ]
                    ],
                    [
                        'program' => 'Teknik Elektronika',
                        'konsentrasi' => [
                            'Teknik Audio Video',
                            'Teknik Elektronika Industri',
                            'Teknik Mekatronika'































































































































































































}    }        $this->command->info('Seeded Konsentrasi Keahlian successfully');        $this->command->info('Seeded ' . ($programId - 1) . ' Program Keahlian');        $this->command->info('Seeded ' . ($bidangId - 1) . ' Bidang Keahlian');        }            $bidangId++;            }                $programId++;                }                    ]);                        'updated_at' => now()                        'created_at' => now(),                        'nama_konsentrasi' => $konsentrasi,                        'id_program' => $programId,                        'id_bidang' => $bidangId,                    DB::table('konsentrasi_keahlian')->insert([                    // Insert Konsentrasi Keahlian                foreach ($programData['konsentrasi'] as $konsentrasi) {                ]);                    'updated_at' => now()                    'created_at' => now(),                    'nama_program' => $programData['program'],                    'id_bidang' => $bidangId,                    'id_program' => $programId,                DB::table('program_keahlian')->insert([                // Insert Program Keahlian            foreach ($bidangData['programs'] as $programData) {            ]);                'updated_at' => now()                'created_at' => now(),                'nama_bidang' => $bidangData['bidang'],                'id_bidang' => $bidangId,            DB::table('bidang_keahlian')->insert([            // Insert Bidang Keahlian        foreach ($data as $bidangData) {        $programId = 1;        $bidangId = 1;        ];            ]                ]                    ]                        ]                            'Seni Musik Populer'                        'konsentrasi' => [                        'program' => 'Seni Musik',                    [                    ],                        ]                            'Desain dan Produksi Kriya'                        'konsentrasi' => [                        'program' => 'Seni Rupa',                    [                'programs' => [                'bidang' => 'Seni dan Ekonomi Kreatif',            [            ],                ]                    ]                        ]                            'Kuliner'                        'konsentrasi' => [                        'program' => 'Kuliner',                    [                    ],                        ]                            'Perhotelan'                        'konsentrasi' => [                        'program' => 'Perhotelan',                    [                'programs' => [                'bidang' => 'Pariwisata',            [            ],                ]                    ]                        ]                            'Nautika Kapal Penangkap Ikan'                        'konsentrasi' => [                        'program' => 'Pelayaran Kapal Penangkap Ikan',                    [                'programs' => [                'bidang' => 'Kemaritiman',            [            ],                ]                    ]                        ]                            'Agribisnis Ternak Ruminansia'                            'Agribisnis Ternak Unggas',                        'konsentrasi' => [                        'program' => 'Agribisnis Ternak',                    [                    ],                        ]                            'Agribisnis Tanaman Perkebunan'                            'Agribisnis Tanaman Pangan dan Hortikultura',                        'konsentrasi' => [                        'program' => 'Agribisnis Tanaman',                    [                'programs' => [                'bidang' => 'Agribisnis dan Agroteknologi',            [            ],                ]                    ]                        ]                            'Farmasi Klinis dan Komunitas'                        'konsentrasi' => [                        'program' => 'Farmasi',                    [                    ],                        ]                            'Asisten Keperawatan'                        'konsentrasi' => [                        'program' => 'Keperawatan',                    [                'programs' => [                'bidang' => 'Kesehatan dan Pekerjaan Sosial',            [            ],                ]                    ]                        ]                            'Teknik Energi Biomassa'                            'Teknik Energi Surya Hidro dan Angin',                        'konsentrasi' => [                        'program' => 'Teknik Energi Terbarukan',                    [                'programs' => [                'bidang' => 'Energi dan Pertambangan',            [            ],                ]                    ]                        ]                            'Logistik dan Distribusi'                        'konsentrasi' => [                        'program' => 'Manajemen Logistik',                    [                    ],                        ]                            'Akuntansi Keuangan dan Lembaga'                            'Manajemen Perkantoran',                            'Pemasaran Digital',                        'konsentrasi' => [                        'program' => 'Bisnis Digital',                    [                'programs' => [                'bidang' => 'Bisnis dan Manajemen',            [            ],                ]                    ]                        ]                            'Informasi Geospasial'                            'Teknik Geospasial',                        'konsentrasi' => [                        'program' => 'Teknik Geomatika',                    [                    ],                        ]                            'Teknik Konstruksi Jalan Jembatan dan Irigasi'                            'Teknik Konstruksi Gedung Sanitasi dan Perawatan',                            'Desain Pemodelan dan Informasi Bangunan',                        'konsentrasi' => [                        'program' => 'Teknik Konstruksi dan Perumahan',                    [                'programs' => [                'bidang' => 'Teknologi Konstruksi dan Properti',            [            ],                ]                    ]                        ]                            'Teknik Pendingin dan Tata Udara'                            'Teknik Otomasi Industri',                            'Teknik Instalasi Tenaga Listrik',                        'konsentrasi' => [                        'program' => 'Teknik Ketenagalistrikan',                    [                    ],                        ]
