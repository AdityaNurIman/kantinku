<?php

namespace App\Http\Controllers;

use App\Services\AsistenKantin;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat');
    }

    public function kirim(Request $request, AsistenKantin $asisten)
    {
        $data = $request->validate([
            'pertanyaan' => ['required', 'string', 'max:300'],
        ], [
            'pertanyaan.required' => 'Tulis pertanyaanmu dulu ya',
        ]);

        return response()->json([
            'jawab' => $asisten->jawab($data['pertanyaan'], $request->user()),
        ]);
    }
}
