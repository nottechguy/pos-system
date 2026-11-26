<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CashShift;
use App\Models\PosTerminal;
use App\Models\Store;

class LoginController extends Controller {
    public function showLoginForm() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Check if there is an active/open shift with a terminal first
            $openShift = CashShift::with('terminal')
                ->where('status', 'open')
                ->where(function ($q) use ($user) {
                    $q->where('opened_by_user_id', $user->id);
                    if ($user->business_id) {
                        $q->orWhereHas('store', fn ($sq) => $sq->where('business_id', $user->business_id));
                    }
                })
                ->latest('opened_at')
                ->first();

            $terminal = $openShift?->terminal;

            // Otherwise resolve the first active terminal for the user's store/business
            if (!$terminal) {
                $storeIds = $user->stores()->pluck('stores.id');

                $terminalQuery = PosTerminal::where('is_active', true);
                if ($storeIds->isNotEmpty()) {
                    $terminalQuery->whereIn('store_id', $storeIds);
                } elseif ($user->business_id) {
                    $storeIdsFromBusiness = Store::where('business_id', $user->business_id)->pluck('id');
                    if ($storeIdsFromBusiness->isNotEmpty()) {
                        $terminalQuery->whereIn('store_id', $storeIdsFromBusiness);
                    }
                }

                $terminal = $terminalQuery->orderBy('id')->first();
            }

            if ($terminal) {
                $request->session()->put('active_terminal_id', $terminal->id);
                $request->session()->put('active_terminal_name', $terminal->name);
                $request->session()->put('active_store_id', $terminal->store_id);
            }

            // Check if business info exists; if not, redirect to setup
            $businessExists = \App\Models\Business::exists();
            $redirectUrl = $businessExists ? route('admin.dashboard') : route('setup.business');

            return response()->json([
                'message' => 'Login successful',
                'redirect_url' => $redirectUrl
            ]);
        }
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}