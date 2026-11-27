<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\Staff;
use App\Models\Message;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // ১. টোটাল কাউন্টগুলো বের করা
        $totalAppointments = Appointment::count();
        $totalServices = Service::count();
        $totalStaff = Staff::count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();

        // ২. সাম্প্রতিক ৫টি বুকিং বা অ্যাপয়েন্টমেন্ট ফেচ করা
        $recentAppointments = Appointment::with(['service', 'staff'])
            ->latest()
            ->take(5)
            ->get();

        // ৩. রিয়েল ডেটা দিয়ে চার্ট ডেটা তৈরি করা (শেষ ৭ দিনের অ্যাপয়েন্টমেন্ট কাউন্ট)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dateKey = $date->format('M d'); // যেমন: Nov 12, Nov 13
            
            // ওই নির্দিষ্ট দিনে কয়টি বুকিং হয়েছে তা ডাটাবেজ থেকে কাউন্ট করা
            $count = Appointment::whereDate('created_at', $date->toDateString())->count();
            
            $chartData[$dateKey] = $count;
        }

        return view('admin.dashboard', compact(
            'totalAppointments',
            'totalServices',
            'totalStaff',
            'pendingAppointments',
            'recentAppointments',
            'chartData'
        ));
    }
}