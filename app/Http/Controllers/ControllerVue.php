<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class controllervue extends Controller
{
    public function index(Request $request)
    {
         $perPage = $request->per_page ?? 5;
         $search = $request->search;
         $sortField = $request->sort_field ?? 'id';
         $sortDirection = $request->sort_direction ?? 'asc';
         $dates = $request->dates;

         $employees = DB::table('another_vue_store')    //The table written in DB::table() is ALWAYS the LEFT table.
            ->leftJoin(
                'marks',                       // leftJoin() table   → RIGHT TABLE
                'another_vue_store.id',
                '=',
                'marks.employee_id'
            )
            ->select(
                'another_vue_store.*',
                'marks.total'
            )
            ->when($search, function ($query, $search) {
                return $query->where('another_vue_store.name', 'like', "%$search%")
                    ->orWhere('another_vue_store.email', 'like', "%$search%")
                    ->orWhere('another_vue_store.office', 'like', "%$search%")
                    ->orWhere('another_vue_store.age', 'like', "%$search%")
                    ->orWhere('another_vue_store.salary', 'like', "%$search%");
            })
            ->when($dates,function($query) use ($dates){  // when() runs the function only if $dates has a value
            $dateArray = explode(',',$dates);             // Explode = convert string to array and stored the dates in datearray 
            $query->whereIn(DB::raw('DATE(created_at)'),$dateArray);    // finding the matched dates in created_at field in db

})
            ->orderBy($sortField, $sortDirection)
            ->paginate($perPage);

        return response()->json($employees);
    }


    // public function index()
    // {
    //     $employees = DB::table('another_vue_store')->get();
    //     return response()->json($employees);
    // }

    public function store(Request $request)
    {
    
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'office' => 'required',
            'age' => 'required|integer',
            'salary' => 'required|integer'
        ]);

        // ✅ get inserted ID
        DB::table('another_vue_store')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'office' => $request->office,
            'age' => $request->age,
            'salary' => $request->salary
        ]);
        return response()->json([
            'status' => true,
            'message' => 'New user added successfully 🤙'
        ]);
    }

        public function update(Request $request, $id)
        {
            $request->validate([
                'name' => 'required',
                'email' => 'required|email',
                'office' => 'required',
                'age' => 'required|integer',
                'salary' => 'required|integer',   
            ]);
    
            DB::table('another_vue_store')
                ->where('id', $id)
                ->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    'office' => $request->office,
                    'age' => $request->age,
                    'salary' => $request->salary,
                    'updated_at' => now(),
                ]);
    
            return response()->json([
                'status' => true,
                'message' => 'User updated successfully 🤙'
            ]);
        }
        public function destroy($id)
        {
            DB::table('another_vue_store')
                ->where('id', $id)
                ->delete(); 

            DB::table('marks')
                ->where('employee_id', $id)
                ->delete();

            return response()->json([
                'status' => true,
                'message' => 'User deleted successfully 🤙'
            ]);
        }
}
