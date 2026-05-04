<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('templates')->insert([
            [
                'nama_template' => 'Cokelat Kuning Ilustrasi Hari Kartini TwibbonCokelat Kuning Ilustrasi Hari Kartini Twibbon',
                'gambar'      => 'gambar1.jpg',
                'link_canva'    => 'https://www.canva.com/id_id/contoh/EAHDIrBduTk-cokelat-kuning-ilustrasi-hari-kartini-twibbon/',
                'doctype' => 'twiboon',
                'tanggal_upload'  => '2026-05-02',
                'id_kategori' => '1',
                'id_admin' => '1',
            ],

            [
                'nama_template' => 'Cokelat Kuning Ilustrasi Workshop Hari Kartini Kiriman Instagram',
                'gambar'      => 'gambar3.jpg',
                'link_canva'    => 'https://www.canva.com/id_id/contoh/EAHDIlkJTiQ-cokelat-kuning-ilustrasi-workshop-hari-kartini-kiriman-instagram/',
                'doctype' => 'instagram post',
                'tanggal_upload'  => '2026-05-02',
                'id_kategori' => '1',
                'id_admin' => '1',
            ],

        ]);    }
}
