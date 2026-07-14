<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FileController extends Controller
{
    public function index()
    {
        return response()->json([
            'status'  => 'success',
            'message' => 'Mantap! API Cloudbox kamu sudah berhasil berjalan!',
            'data'    => [
                'app_name' => 'Cloudbox API',
                'version'  => '1.0.0',
                'author'   => 'Lenovo User'
            ]
        ], 200);
    }
}