<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SavingTransaction;
use App\Models\SavingGoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Dashboard: list semua user
    public function dashboard()
    {
        $users = User::all();
        return view('admin.dashboard', compact('users'));
    }

    // Tambah user baru


    public function userSaving($id)
    {
        $user = User::findOrFail($id);

        // Ambil semua goal milik user beserta transaksi terkait
        $savingGoals = SavingGoal::with('transactions')->where('user_id', $id)->get();

        return view('admin.user_saving', compact('user', 'savingGoals'));
    }


    // Hapus user
// Menampilkan user yang di-soft-delete
    public function deletedUser()
    {
        $users = User::onlyTrashed()->get();
        return view('admin.deleted_users', compact('users'));
    }

    // Restore user yang dihapus
    public function restoreUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->back()->with('success', 'User berhasil direstore.');
    }


    // Hapus user  permanen
    public function forceDeleteUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->forceDelete();

        return redirect()->back()->with('success', 'User berhasil dihapus permanen.');
    }



    public function blockUser($id)
    {
        $user = User::findOrFail($id);
        $user->is_blocked = true;
        $user->save();

        return redirect()->back()->with('success', 'User berhasil diblokir.');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete(); // soft delete

        return redirect()->back()->with('success', 'User berhasil dihapus (soft delete).');
    }


    public function unblockUser($id)
    {
        $user = User::findOrFail($id);
        $user->is_blocked = false;
        $user->save();

        return redirect()->back()->with('success', 'User berhasil dibuka blokir.');
    }

    public function goalTransactions($id)
    {

        $goal = SavingGoal::with('transactions')->findOrFail($id);

        return view('admin.goal_transaction', compact('goal'));
    }





}
