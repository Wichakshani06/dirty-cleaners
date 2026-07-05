<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        // 💡 ඔයා ළඟ රිපෝර්ට් බ්ලේඩ් එකක් (reports.blade.php) තියෙනවා නම් ඒක මෙතනින් රිටර්න් කරන්න
        return view('reports'); 
    }
}