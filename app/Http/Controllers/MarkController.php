<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class MarkController extends Controller
{
    //
    public function index()
    {
        $marks = DB::table('marks')->get();
        return response()->json($marks);
    }
    public function store(Request $request)
    {
         $request->validate([
            // 'employee_id' => 'integer',
             'tamil' => 'required|integer',
             'english' => 'required|integer',
             'chemistry' => 'required|integer'
        ]);
        $total_mark = $request->tamil +
            $request->english +
            $request->chemistry;

        DB::table('marks')->insert([
        //    'employee_id' => $request->employee_id,
                'tamil' => $request->tamil,
                'english' => $request->english,
                'chemistry' => $request->chemistry,
                'total' => $total_mark
        ]);
        return response()->json(['message' => 'Mark stored successfully', 'total_mark' => $total_mark]);
        
    }
}



// $mark = $request->input('total_mark');
        // DB::table('marks')->insert([
        //     'total_mark' => $mark
        // ]);
        // return response()->json(['message' => 'Mark stored successfully']);