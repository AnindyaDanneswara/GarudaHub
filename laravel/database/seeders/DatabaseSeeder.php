<?php

namespace Database\Seeders;

use App\Models\Bid;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Garuda-Hub',
            'email' => 'admin@garudahub.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'university' => 'Universitas Jember',
            'skills' => 'System Administration, Security Audit',
        ]);

        $client = User::create([
            'name' => 'Budi Santoso (UMKM Kopi)',
            'email' => 'klien@garudahub.id',
            'password' => Hash::make('password'),
            'role' => 'klien',
            'university' => null,
            'skills' => null,
        ]);

        $dev1 = User::create([
            'name' => 'Anindya Dannes',
            'email' => 'dev1@garudahub.id',
            'password' => Hash::make('password'),
            'role' => 'developer',
            'university' => 'Universitas Jember',
            'skills' => 'Laravel, PHP, PostgreSQL, UI/UX',
        ]);

        $dev2 = User::create([
            'name' => 'Dyo Anggara',
            'email' => 'dev2@garudahub.id',
            'password' => Hash::make('password'),
            'role' => 'developer',
            'university' => 'Universitas Jember',
            'skills' => 'React, Python, REST API',
        ]);

        $project1 = Project::create([
            'client_id' => $client->id,
            'title' => 'Sistem Kasir & Inventori Kedai Kopi Berbasis Web',
            'description' => 'Membutuhkan aplikasi kasir sederhana dengan pencatatan stok bahan baku harian dan laporan penjualan bulanan.',
            'category' => 'Web Development',
            'budget' => 2500000,
            'deadline' => now()->addDays(21)->toDateString(),
            'status' => 'open',
        ]);

        $project2 = Project::create([
            'client_id' => $client->id,
            'title' => 'Redesign UI/UX Aplikasi Katalog Produk',
            'description' => 'Membuat desain antarmuka mobile yang modern dan ramah pengguna menggunakan Figma.',
            'category' => 'UI/UX Design',
            'budget' => 1200000,
            'deadline' => now()->addDays(10)->toDateString(),
            'status' => 'open',
        ]);

        Bid::create([
            'project_id' => $project1->id,
            'developer_id' => $dev1->id,
            'amount' => 2200000,
            'estimated_days' => 14,
            'proposal' => 'Siap mengerjakan menggunakan Laravel 13 dan MySQL lengkap dengan fitur export laporan Excel/PDF.',
            'status' => 'pending',
        ]);

        Bid::create([
            'project_id' => $project1->id,
            'developer_id' => $dev2->id,
            'amount' => 2400000,
            'estimated_days' => 18,
            'proposal' => 'Berpengalaman membangun sistem POS dengan antarmuka responsif untuk tablet dan desktop.',
            'status' => 'pending',
        ]);
    }
}