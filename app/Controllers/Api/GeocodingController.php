<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class GeocodingController extends ResourceController
{
    protected $format = 'json';

    public function search()
    {
        $query = $this->request->getGet('q');
        if (empty($query)) {
            return $this->fail('Kata kunci pencarian tidak boleh kosong.');
        }

        // Fetch from Nominatim OpenStreetMap API
        $url = 'https://nominatim.openstreetmap.org/search?format=json&q=' . urlencode($query) . '&limit=5';

        // cURL request with proper User-Agent header (required by Nominatim policy)
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'InfoKulinerApp/1.0 (contact: info@infokuliner.com)');
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            return $this->fail('Gagal menghubungi layanan geocoding pihak ketiga.');
        }

        $data = json_decode($response, true);
        return $this->respond($data);
    }

    public function reverse()
    {
        $lat = $this->request->getGet('lat');
        $lng = $this->request->getGet('lng');
        if (empty($lat) || empty($lng)) {
            return $this->fail('Latitude dan Longitude harus diisi.');
        }

        $url = 'https://nominatim.openstreetmap.org/reverse?format=json&lat=' . urlencode($lat) . '&lon=' . urlencode($lng);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'InfoKulinerApp/1.0 (contact: info@infokuliner.com)');
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            return $this->fail('Gagal menghubungi layanan reverse geocoding.');
        }

        $data = json_decode($response, true);
        return $this->respond($data);
    }
}
