<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $title = 'Admin menü';
        $users = User::orderBy('id')->paginate(10);
        return view('admin', compact('title', 'users'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        // Csak adminok törölhetnek
        $current = auth()->user();
        if (!$current || $current->role !== 1) {
            abort(403);
        }

        $id = $request->input('id');
        if (!$id || !is_numeric($id)) {
            return redirect()->back()->with('error', 'Érvénytelen felhasználó azonosító.');
        }

        // Ne engedjük a saját törlést
        if ((int)$id === (int)$current->id) {
            return redirect()->back()->with('error', 'Saját fiók törlése nem engedélyezett.');
        }

        $user = User::find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'Felhasználó nem található.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'Felhasználó sikeresen törölve.');
    }
}
