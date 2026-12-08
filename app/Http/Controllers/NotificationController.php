<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /** Semua role: hanya notifikasi milik sendiri. */
    public function index(Request $request)
    {
        $user = $request->user();
        $hanyaBelum = $request->query('tampil') === 'belum';

        $items = ($hanyaBelum ? $user->unreadNotifications() : $user->notifications())
            ->paginate(10)->withQueryString();

        return view('notifications.index', [
            'items'      => $items,
            'hanyaBelum' => $hanyaBelum,
            'belum'      => $user->unreadNotifications()->count(),
            'total'      => $user->notifications()->count(),
        ]);
    }

    /** JSON untuk pembaruan otomatis lonceng di topbar. */
    public function ringkas(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'belum' => $user->unreadNotifications()->count(),
            'html'  => view('partials.notif-list', ['items' => $user->notifications()->limit(6)->get()])->render(),
        ]);
    }

    /** Tandai dibaca lalu buka halaman tujuan. */
    public function buka(Request $request, string $id)
    {
        $n = $request->user()->notifications()->findOrFail($id);
        $n->markAsRead();

        $url = $n->data['url'] ?? null;
        $aman = is_string($url) && str_starts_with($url, '/') && ! str_starts_with($url, '//');

        return redirect($aman ? $url : route('dashboard'));
    }

    public function bacaSemua(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function hapus(Request $request, string $id)
    {
        $request->user()->notifications()->findOrFail($id)->delete();

        return back()->with('success', 'Notifikasi dihapus.');
    }

    public function hapusDibaca(Request $request)
    {
        $request->user()->readNotifications()->delete();

        return back()->with('success', 'Notifikasi yang sudah dibaca dihapus.');
    }
}
