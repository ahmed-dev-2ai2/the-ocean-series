<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    /**
     * الصفحة الرئيسية للوحة التحكم (/admin)
     */
    public function dashboard()
    {
        $totalUsers   = User::count();
        $adminUsers   = User::where('is_admin', true)->count();
        $regularUsers = User::where('is_admin', false)->count();
        $recentUsers  = User::where('created_at', '>=', now()->subDays(7))->count();
        $todayUsers   = User::whereDate('created_at', today())->count();

        // الفيديوهات (بشكل آمن حتى لو لم يكن الجدول/الموديل جاهزاً)
        $totalVideos  = 0;
        $latestVideos = collect();

        if (class_exists(\App\Models\Video::class) && Schema::hasTable('videos')) {
            $totalVideos  = \App\Models\Video::count();
            $latestVideos = \App\Models\Video::latest()->take(5)->get();
        }

        $stats = [
            'total_users'  => $totalUsers,
            'totalUsers'   => $totalUsers,
            'users'        => $totalUsers,
            'usersCount'   => $totalUsers,
            'admins'       => $adminUsers,
            'regular'      => $regularUsers,
            'students'     => $regularUsers,
            'recent'       => $recentUsers,
            'today_users'  => $todayUsers,
            'todayUsers'   => $todayUsers,
            'total_videos' => $totalVideos,
            'totalVideos'  => $totalVideos,
            'videos'       => $totalVideos,
            'videosCount'  => $totalVideos,
        ];

        $latestUsers = User::latest()->take(8)->get();

        return view('admin.dashboard', compact(
            'stats',
            'totalUsers',
            'adminUsers',
            'regularUsers',
            'recentUsers',
            'todayUsers',
            'totalVideos',
            'latestVideos',
            'latestUsers'
        ));
    }

    /**
     * عرض قائمة المستخدمين (/admin/users)
     */
    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            if ($request->input('role') === 'admin') {
                $query->where('is_admin', true);
            } elseif ($request->input('role') === 'user') {
                $query->where('is_admin', false);
            }
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total'   => User::count(),
            'admins'  => User::where('is_admin', true)->count(),
            'regular' => User::where('is_admin', false)->count(),
            'recent'  => User::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        return view('admin.users', compact('users', 'stats'));
    }

    /**
     * ترقية أو تخفيض صلاحية مستخدم
     */
    public function toggleAdmin(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'لا يمكنك تغيير صلاحيات حسابك الحالي.');
        }

        $user->is_admin = !$user->is_admin;
        $user->save();

        $message = $user->is_admin
            ? "تم ترقية {$user->name} إلى مدير بنجاح."
            : "تم تحويل {$user->name} إلى مستخدم عادي بنجاح.";

        return back()->with('success', $message);
    }

    /**
     * حذف مستخدم نهائياً
     */
    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'لا يمكنك حذف حسابك الحالي.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', "تم حذف المستخدم {$name} بنجاح.");
    }
}