<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class AdminIntegrationController extends Controller
{
    public function __invoke(Request $request): View
    {
        abort_unless((bool) $request->user()?->isPlatformAdmin(), 403);

        $dbConnected = false;
        $dbDetail = '';

        try {
            DB::connection()->getPdo();
            $dbConnected = true;
            $dbDetail = sprintf(
                '%s · %s',
                (string) config('database.default'),
                (string) config('database.connections.'.config('database.default').'.database'),
            );
        } catch (Throwable $e) {
            $dbDetail = $e->getMessage();
        }

        $storageLinked = is_link(public_path('storage')) || is_dir(public_path('storage'));
        $tripayConfigured = filled(env('TRIPAY_API_KEY')) && filled(env('TRIPAY_PRIVATE_KEY'));
        $fonnteConfigured = filled(env('FONNTE_TOKEN'));

        $integrations = [
            [
                'name' => 'Database Transaksional',
                'status' => $dbConnected ? 'Aktif' : 'Gangguan',
                'healthy' => $dbConnected,
                'detail' => $dbDetail,
                'note' => 'Basis data bersama multi-tenant dengan isolasi tenant_id.',
            ],
            [
                'name' => 'Penyimpanan Media Publik (storage:link)',
                'status' => $storageLinked ? 'Aktif' : 'Belum ditautkan',
                'healthy' => $storageLinked,
                'detail' => $storageLinked ? 'public/storage tersedia' : 'Jalankan php artisan storage:link',
                'note' => 'Menyajikan foto produk, logo, dan banner toko.',
            ],
            [
                'name' => 'Payment Gateway (Tripay)',
                'status' => $tripayConfigured ? 'Terkonfigurasi' : 'Mode Simulasi',
                'healthy' => true,
                'detail' => $tripayConfigured ? 'Kredensial Tripay terdeteksi di .env' : 'Simulasi DP lokal aktif (batas demo)',
                'note' => 'Integrasi Tripay nyata membutuhkan API key & callback publik.',
            ],
            [
                'name' => 'Notifikasi WhatsApp (Fonnte)',
                'status' => $fonnteConfigured ? 'Terkonfigurasi' : 'Belum dikonfigurasi',
                'healthy' => $fonnteConfigured,
                'detail' => $fonnteConfigured ? 'Token Fonnte terdeteksi di .env' : 'FONNTE_TOKEN belum diisi',
                'note' => 'Digunakan untuk pengingat jadwal ambil & pengembalian alat.',
            ],
            [
                'name' => 'Layanan Email (Mailer)',
                'status' => 'Aktif',
                'healthy' => true,
                'detail' => 'Driver: '.(string) config('mail.default'),
                'note' => 'Verifikasi akun dan reset kata sandi pengguna.',
            ],
        ];

        return view('admin.integrations.index', [
            'integrations' => $integrations,
            'environment' => app()->environment(),
            'appUrl' => (string) config('app.url'),
        ]);
    }
}
