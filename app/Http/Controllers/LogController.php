<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LogAktivitas;

class LogController extends Controller
{
    public function index()
    {
        $logs = LogAktivitas::orderByDesc('TGL_LOG')->paginate(30);
        return view('log.index', compact('logs'));
    }
}
