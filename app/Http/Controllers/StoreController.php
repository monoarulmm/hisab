<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Store;
use App\Models\Transaction;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class StoreController extends Controller
{


    public function index()
    {
        $stores = Store::where('owner_id', Auth::id())->get();
        return view('content.store.index', compact('stores'));
    }
    public function create()
    {
        return view('content.store.create');
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'phone' => 'required|string|max:20',
    //         'address' => 'required|string',
    //         'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    //     ]);

    //     $logoPath = null;
    //     if ($request->hasFile('logo')) {
    //         // storage/app/public/logos ফোল্ডারে সেভ হবে
    //         $logoPath = $request->file('logo')->store('logos', 'public');
    //     }

    //     Store::create([
    //         'name' => $request->name,
    //         'phone' => $request->phone,
    //         'address' => $request->address,
    //         'logo' => $logoPath,
    //         'owner_id' => Auth::id(),
    //     ]);

    //     return redirect()->route('dashboard')->with('success', 'দোকানটি সফলভাবে তৈরি হয়েছে!');
    // }


    public function store(Request $request)
    {
        // ১. কমন ভ্যালিডেশন (সবার জন্য প্রযোজ্য)
        $rules = [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        // ২. ইউজার লগইন না থাকলে পাসওয়ার্ড ভ্যালিডেশন এবং ফোনের ইউনিকনেস চেক যুক্ত হবে
        if (!Auth::check()) {
            $rules['password'] = 'required|string|min:6|confirmed'; // confirmed মানে password_confirmation ফিল্ড লাগবে
            $rules['phone'] = 'required|string|max:20|unique:users,phone'; // ফোন নাম্বার ইউনিক হতে হবে
        }

        $request->validate($rules);

        // ডেটাবেজ ট্রানজেকশন ব্যবহার করা নিরাপদ, যাতে কোনো একটা স্টেপ ফেইল করলে ডেটাবেজ ক্লিন থাকে
        DB::beginTransaction();

        try {
            // ৩. ইউজার যদি লগইন না থাকে, তবে নতুন ইউজার তৈরি ও লগইন সেশন চালু করা
            if (!Auth::check()) {
                $user = User::create([
                    'name' => $request->name, // দোকানের নামটাই ইউজারের নাম হিসেবে সেট করা হচ্ছে
                    'phone' => $request->phone,
                    'email' => $request->email,
                    'role' => 'owner',
                    'password' => Hash::make($request->password),
                ]);

                // নতুন তৈরি হওয়া ইউজারকে স্বয়ংক্রিয়ভাবে লগইন করানো
                Auth::login($user);
            }

            // ৪. লোগো আপলোড হ্যান্ডেলিং
            $logoPath = null;
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('logos', 'public');
            }

            // ৫. স্টোর বা দোকান তৈরি করা (এখন Auth::id() সবসময় এভেইলবল থাকবে)
            Store::create([
                'name' => $request->name,
                'phone' => $request->phone,
                'address' => $request->address,
                'logo' => $logoPath,
                'owner_id' => Auth::id(),
            ]);

            DB::commit();

            return redirect()->route('dashboard')->with('success', 'আপনার অ্যাকাউন্ট এবং দোকানটি সফলভাবে তৈরি হয়েছে!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'কোথাও কোনো সমস্যা হয়েছে। আবার চেষ্টা করুন।');
        }
    }
    public function requestAccess(Request $request)
    {
        $user = auth()->user();
        $store_id = $request->store_id;

        // চেক করুন ইউজার ইতিমধ্যে মেম্বার কিনা
        if ($user->stores()->where('store_id', $store_id)->exists()) {
            return back()->with('error', 'আপনি ইতিমধ্যে এই দোকানের এক্সেস চেয়েছেন।');
        }

        $user->stores()->attach($store_id, [
            'role' => 'staff',
            'status' => 'pending'
        ]);

        return back()->with('success', 'এক্সেস রিকোয়েস্ট পাঠানো হয়েছে। ম্যানেজারের এপ্রুভালের অপেক্ষা করুন।');
    }

    public function approveMember($store_id, $user_id)
    {
        // শুধুমাত্র ওই স্টোরের ম্যানেজার এপ্রুভ করতে পারবেন
        $store = Store::findOrFail($store_id);

        $store->members()->updateExistingPivot($user_id, [
            'status' => 'active'
        ]);

        return back()->with('success', 'মেম্বার এখন এক্টিভ।');
    }



    public function invoice_create($store_id)
    {
        $store = Store::findOrFail($store_id);
        return view('content.store.invoice_create', compact('store'));
    }
    public function invoice_store(Request $request)
    {
        $request->validate([
            'store_id' => 'required|exists:stores,id',
            'customer_name' => 'required|string',
            'customer_phone' => 'required|string',
            'total_amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            // নতুন ফিল্ডগুলোর ভ্যালিডেশন
            'product_type' => 'required',
        ]);

        DB::beginTransaction();
        try {
            // ১. কাস্টমার চেক ও সেভ
            $customer = Customer::updateOrCreate(
                ['phone' => $request->customer_phone],
                ['name' => $request->customer_name, 'address' => $request->customer_address]
            );

            // ২. অটো-ক্যালকুলেশন
            $total = (float) $request->total_amount;
            $paid = (float) $request->paid_amount;
            $due = $total - $paid;

            // ৩. ম্যানুয়াল ডাটা অ্যারে (Array formatting)
            $details = [
                'type' => $request->product_type,
                'warranty' => $request->warranty_info ?? 'N/A',
                'return_policy' => $request->return_policy ?? 'Not Applicable',
                'note' => $request->manual_note ?? '',
            ];

            // ৪. ট্রানজ্যাকশন তৈরি
            $transaction = Transaction::create([
                'store_id' => $request->store_id,
                'customer_id' => $customer->id,
                'total_amount' => $total,
                'paid_amount' => $paid,
                'due_amount' => $due,
                'invoice_no' => 'INV-' . strtoupper(uniqid()),
                'payment_method' => $request->payment_method ?? 'Cash',
                'product_details' => $details, // অ্যারে হিসেবে সেভ হচ্ছে
            ]);

            DB::commit();
            return redirect()->route('pos.invoice', $transaction->id)->with('success', 'বিক্রয় সফল হয়েছে!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'ভুল হয়েছে: ' . $e->getMessage());
        }
    }
    // public function invoice_store(Request $request)
    // {
    //     $request->validate([
    //         'store_id' => 'required|exists:stores,id',
    //         'customer_name' => 'required|string',
    //         'customer_phone' => 'required|string',
    //         'total_amount' => 'required|numeric|min:0',
    //         'paid_amount' => 'required|numeric|min:0',
    //     ]);

    //     DB::beginTransaction();
    //     try {
    //         // ১. কাস্টমার চেক এবং সেভ (পুরানো কাস্টমার হলে শুধু আইডি নিবে)
    //         $customer = Customer::updateOrCreate(
    //             ['phone' => $request->customer_phone],
    //             [
    //                 'name' => $request->customer_name,
    //                 'address' => $request->customer_address
    //             ]
    //         );

    //         // ২. অটো-ক্যালকুলেশন (Due = Total - Paid)
    //         $total = (float) $request->total_amount;
    //         $paid = (float) $request->paid_amount;
    //         $due = $total - $paid;

    //         // ৩. ট্রানজ্যাকশন তৈরি
    //         $transaction = Transaction::create([
    //             'store_id' => $request->store_id,
    //             'customer_id' => $customer->id,
    //             'total_amount' => $total,
    //             'paid_amount' => $paid,
    //             'due_amount' => $due,
    //             'invoice_no' => 'INV-' . strtoupper(uniqid()),
    //             'payment_method' => $request->payment_method ?? 'Cash',
    //         ]);

    //         DB::commit();
    //         return redirect()->route('pos.invoice', $transaction->id)->with('success', 'বিক্রয় সফল হয়েছে!');
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         return back()->with('error', 'কিছু একটা ভুল হয়েছে: ' . $e->getMessage());
    //     }
    // }

    public function showInvoice($id)
    {
        // ইনভয়েসে দোকানের লোগো এবং কাস্টমার ডাটা দেখানোর জন্য With ব্যবহার করা হয়েছে
        $transaction = Transaction::with(['store', 'customer'])->findOrFail($id);
        return view('content.store.invoice_show', compact('transaction'));
    }

    // public function history($store_id)
    // {
    //     $transactions = Transaction::where('store_id', $store_id)->with('customer')->latest()->get();
    //     return view('content.store.invoice_history', compact('transactions'));
    // }


    public function history(Request $request, $store_id)
    {
        // ১. নির্দিষ্ট স্টোরের ট্রানজেকশন কুয়েরি শুরু করা
        $query = Transaction::where('store_id', $store_id)->with('customer');

        // ২. যদি সার্চ ইনপুটে কোনো কিছু টাইপ করা হয়
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            // কাস্টমার টেবিলের name অথবা phone ফিল্ডে সার্চ করা
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // ৩. ডেটা গেট করা
        $transactions = $query->latest()->get();

        return view('content.store.invoice_history', compact('transactions'));
    }


    public function downloadInvoice($id)
    {
        $transaction = Transaction::with(['store', 'customer'])->findOrFail($id);

        $pdf = Pdf::loadView('pdf.invoice', compact('transaction'))
            ->setOptions([
                'defaultFont'            => 'HindSiliguri',
                'isRemoteEnabled'        => true,
                'isHtml5ParserEnabled'   => true,
                'isFontSubsettingEnabled' => true, // 👈 add this
                'fontDir'                => storage_path('fonts'),
                'fontCache'              => storage_path('fonts'),
                'chroot'                 => [storage_path(), public_path()], // 👈 remote/local file access allow করে
            ])
            ->setPaper('a4', 'portrait');

        return $pdf->download('Invoice-' . $transaction->invoice_no . '.pdf');
    }
}
