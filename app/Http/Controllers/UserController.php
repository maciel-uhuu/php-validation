<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function edit(User $user)
    {
        return view('pages.edit-user', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($request->only(['name', 'email', 'phone']));

        return redirect()->route('home')->with('success', 'Usuário atualizado com sucesso!');
    }

    public function restore($id)
    {
        $user = User::withTrashed()->findOrFail($id);

        if ($user->deleted_at) {
            $user->restore();
            return redirect()->route('home')->with('success', 'Usuário reativado com sucesso!');
        }

        return redirect()->route('home')->with('info', 'O usuário já está ativo.');
    }

    public function deleteMultiple(Request $request)
    {
        $ids = $request->input('users', []);

        $ids = array_filter($ids, fn($id) => $id != Auth::id());

        if (!empty($ids)) {
            User::whereIn('id', $ids)->delete();
            return redirect()->route('home')->with('success', 'Usuários deletados com sucesso!');
        }

        return redirect()->route('home')->with('error', 'Nenhum usuário selecionado ou não é permitido se deletar.');
    }

    public function destroy($id)
    {
        if ($id == Auth::id()) {
            return redirect()->route('home')->with('error', 'Você não pode deletar seu próprio usuário.');
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('home')->with('success', 'Usuário deletado com sucesso!');
    }
}
