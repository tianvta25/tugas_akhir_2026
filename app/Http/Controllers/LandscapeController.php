<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandscapeController extends Controller
{
    public function index()
    {
        $landscapes = $this->getLandscapes();

        return view('landscape.index', compact('landscapes'));
    }

    public function show($slug)
    {
        $landscapes = $this->getLandscapes();

        $landscape = collect($landscapes)->firstWhere('slug', $slug);

        abort_if(!$landscape, 404);

        return view('landscape.show', compact('landscape'));
    }

    private function getLandscapes()
    {
        return [
            [
                'slug' => 'muara-pawan',
                'nama' => 'Sentap Kancang',
                'wilayah' => 'Kecamatan Muara Pawan',
                'icon' => 'bi-tree-fill',
                'gambar' => 'images/landscape/sentap-kancang.jpg',
                'deskripsi' => 'Landscape Muara Pawan merupakan salah satu wilayah jangkauan program Zwageri Generation yang melibatkan anak-anak dan remaja dalam kegiatan edukasi lingkungan, konservasi, kreativitas, serta pengembangan kapasitas generasi muda.',
            ],
            [
                'slug' => 'pulau-cempedak-dan-sekitarnya',
                'nama' => 'Pulau Cempedak dan Sekitarnya',
                'wilayah' => 'Kecamatan Kendawangan',
                'icon' => 'bi-water',
                'gambar' => 'images/landscape/pulau-cempedak.jpg',
                'deskripsi' => 'Landscape Pulau Cempedak menjadi bagian dari jangkauan kegiatan edukasi dan penyadartahuan lingkungan Zwageri Generation bagi generasi muda di wilayah Kecamatan Kendawangan.',
            ],
            [
                'slug' => 'pematang-gadung-sungai-besar',
                'nama' => 'Pematang Gadung & Sungai Besar',
                'wilayah' => 'Kecamatan Matan Hilir Selatan',
                'icon' => 'bi-flower1',
                'gambar' => 'images/landscape/pematang-gadung.jpg',
                'deskripsi' => 'Landscape Pematang Gadung dan Sungai Besar menjadi wilayah pelaksanaan kegiatan pembelajaran, kreativitas, dan penyadartahuan mengenai pentingnya menjaga lingkungan serta keanekaragaman hayati.',
            ],
            [
                'slug' => 'gunung-tarak',
                'nama' => 'HL Gunung Tarak',
                'wilayah' => 'Kecamatan Nanga Tayap',
                'icon' => 'bi-mountains',
                'gambar' => 'images/landscape/gunung-tarak.jpg',
                'deskripsi' => 'Landscape Hutan Lindung Gunung Tarak merupakan bagian dari wilayah jangkauan program yang mendukung peningkatan pengetahuan generasi muda mengenai konservasi, hutan, dan keberlanjutan lingkungan.',
            ],
            [
                'slug' => 'hulu-sungai',
                'nama' => 'Hulu Sungai',
                'wilayah' => 'Kecamatan Hulu Sungai',
                'icon' => 'bi-geo-alt-fill',
                'gambar' => 'images/landscape/hulu-sungai.jpg',
                'deskripsi' => 'Landscape Batu Lapis menjadi salah satu wilayah jangkauan Zwageri Generation dalam mendukung edukasi lingkungan, kreativitas, dan keterlibatan generasi muda dalam kegiatan positif berbasis konservasi.',
            ],
            [
                'slug' => 'bukit-baka-bukit-raya',
                'nama' => 'Bukit Baka Bukit Raya',
                'wilayah' => 'Kecamatan Serawai',
                'icon' => 'bi-geo-alt-fill',
                'gambar' => 'images/landscape/bukit-baka.jpg',
                'deskripsi' => 'Landscape Bukit Baka Bukit Raya menjadi salah satu wilayah jangkauan Zwageri Generation dalam mendukung edukasi lingkungan, kreativitas, dan keterlibatan generasi muda dalam kegiatan positif berbasis konservasi.',
            ],
        ];
    }
}
