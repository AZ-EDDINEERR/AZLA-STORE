<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function loginForm()
    {
        return Auth::check()
            ? redirect()->route('admin.dashboard')
            : view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors(['email' => 'Identifiants incorrects.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function dashboard()
    {
        $stats = [
            'products' => Product::count(),
            'featured' => Product::where('is_featured', true)->count(),
            'new' => Product::where('is_new', true)->count(),
            'out' => Product::where('in_stock', false)->count(),
        ];
        $products = Product::latest()->take(6)->get();
        return view('admin.dashboard', compact('stats', 'products'));
    }

    public function settings()
    {
        $settings = StoreSetting::firstOrCreate(['id' => 1]);
        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'store_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'whatsapp' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'about' => 'nullable|string',
            'logo' => 'nullable|image|max:5120',
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string',
            'hero_image' => 'nullable|image|max:5120',
            'hero_images.*' => 'nullable|image|max:5120',
            'opening_hours' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
        ]);

        $settings = StoreSetting::firstOrCreate(['id' => 1]);

        if ($request->hasFile('logo')) {
            if ($settings->logo && str_starts_with($settings->logo, 'settings/')) {
                Storage::disk('public')->delete($settings->logo);
            }
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        } else {
            unset($data['logo']);
        }

        if ($request->hasFile('hero_image')) {
            if ($settings->hero_image && str_starts_with($settings->hero_image, 'settings/')) {
                Storage::disk('public')->delete($settings->hero_image);
            }
            $data['hero_image'] = $request->file('hero_image')->store('settings', 'public');
        } else {
            unset($data['hero_image']);
        }

        if ($request->hasFile('hero_images')) {
            $oldImages = $settings->hero_images ?? [];
            foreach ($oldImages as $oldImage) {
                if (str_starts_with($oldImage, 'settings/')) {
                    Storage::disk('public')->delete($oldImage);
                }
            }

            $paths = [];
            foreach ($request->file('hero_images') as $heroImage) {
                $paths[] = $heroImage->store('settings', 'public');
            }
            $data['hero_images'] = $paths;
        } else {
            unset($data['hero_images']);
        }

        $settings->update($data);
        return back()->with('success', 'Informations du magasin mises à jour.');
    }

    public function contact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:50',
            'message' => 'required|string|max:2000',
        ]);

        return back()->with('contact_success', 'Votre message a été envoyé. Nous vous répondrons rapidement.');
    }
}
