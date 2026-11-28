<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LabController extends Controller
{
    // 1. Hub & Authentication Module (replaces index.php)
    public function index()
    {
        return view('hub');
    }

    public function login(Request $request)
    {
        $username = $request->input('user_input', '');
        $password = $request->input('pass_input', '');

        // SECURED: Query Builder automatically binds parameters via PDO
        $user = DB::table('users')
            ->where('username', '=', $username)
            ->where('password', '=', $password)
            ->first();

        if ($user) {
            return view('hub', [
                'loginStatus' => 'success',
                'username' => $user->username,
                'color' => $user->color_preference,
            ]);
        }

        return view('hub', ['loginStatus' => 'failed']);
    }

    // 2. Product Search Module (replaces search.php)
    public function search(Request $request)
    {
        $products = null;
        $query = $request->query('query');

        if ($request->has('query')) {
            // SECURED: Wildcards are bound safely inside the parameter array
            $products = DB::table('products')
                ->select('id', 'name', 'description', 'price')
                ->where('name', 'LIKE', '%' . $query . '%')
                ->get();
        }

        return view('search', ['products' => $products, 'searched' => $request->has('query')]);
    }

    // 3. User Directory Module (replaces users_list.php)
    public function usersList(Request $request)
    {
        $requestedSort = $request->query('sort', 'id');

        // SECURED: Strict allow-listing protects column identifiers in ORDER BY
        $allowedColumns = ['id', 'username', 'color_preference'];
        $sortColumn = in_array($requestedSort, $allowedColumns, true) ? $requestedSort : 'id';

        $users = DB::table('users')
            ->select('id', 'username', 'color_preference')
            ->orderBy($sortColumn, 'asc')
            ->get();

        return view('users_list', ['users' => $users]);
    }

    // 4. Account Status Check Module (replaces check_status.php)
    public function checkStatus(Request $request)
    {
        $exists = null;

        if ($request->has('username')) {
            // SECURED: exists() compiles a parameterized SELECT EXISTS(...) query
            $exists = DB::table('users')
                ->where('username', '=', $request->query('username'))
                ->exists();
        }

        return view('check_status', ['exists' => $exists]);
    }

    // 5. Profile Update Module (replaces profile_update.php)
    public function profileForm()
    {
        return view('profile_update');
    }

    public function profileUpdate(Request $request)
    {
        $username = $request->input('username', '');
        $newColor = $request->input('color', '');

        // SECURED: Both the WHERE condition and SET values are bound as parameters
        $affected = DB::table('users')
            ->where('username', '=', $username)
            ->update(['color_preference' => $newColor]);

        return view('profile_update', [
            'updated' => $affected > 0,
            'submitted' => true,
        ]);
    }

    // 6. Second-Order Storage & Retrieval Module (replaces second_order.php)
    public function storeNote(Request $request)
    {
        // SECURED Stage 1: Parameterized INSERT
        DB::table('user_notes')->insert([
            'username' => $request->input('username', ''),
            'note' => $request->input('note', ''),
        ]);

        return view('second_order', ['stored' => true]);
    }

    public function secondOrder(Request $request)
    {
        $processedData = null;

        if ($request->has('fetch_user')) {
            // SECURED Stage 2a: Parameterized retrieval of stored note
            $noteRecord = DB::table('user_notes')
                ->where('username', '=', $request->query('fetch_user'))
                ->orderBy('id', 'desc')
                ->first();

            if ($noteRecord) {
                $storedNote = $noteRecord->note;

                // SECURED Stage 2b: Retrieved database string is parameterized in secondary query
                $matchedUser = DB::table('users')
                    ->where('username', '=', $storedNote)
                    ->first();

                $processedData = $matchedUser
                    ? "Secondary query matched user: " . $matchedUser->username
                    : "Secondary query executed safely. Search value was: " . $storedNote;
            } else {
                $processedData = "No stored notes found for that user.";
            }
        }

        return view('second_order', ['processedData' => $processedData]);
    }
}
