<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\Exportable;

class TransactionsExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    protected $search;
    protected $store_id;

    // কন্ট্রোলার থেকে সার্চ কিওয়ার্ড এবং স্টোর আইডি রিসিভ করার কনস্ট্রাক্টর
    public function __construct($search = null, $store_id = null)
    {
        $this->search = $search;
        $this->store_id = $store_id ?? 6; // আপনার বর্তমান স্টোর আইডি (বা Auth::user()->store_id)
    }

    public function query()
    {
        // সম্পর্কের কাস্টমার ডাটা সহ কুয়েরি শুরু
        $query = Transaction::with('customer')->where('store_id', $this->store_id);

        // যদি ইউজার সার্চ করে (যেমন: অ্যাড্রেস, নাম বা ফোন নম্বর)
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('invoice_no', 'like', '%' . $this->search . '%')
                    ->orWhereHas('customer', function ($customerQuery) {
                        $customerQuery->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('phone', 'like', '%' . $this->search . '%')
                            ->orWhere('address', 'like', '%' . $this->search . '%'); // অ্যাড্রেস সার্চ কন্ডিশন
                    });
            });
        }

        return $query->orderBy('created_at', 'desc');
    }

    // এক্সেল শিটের একদম ওপরের হেডার বা কলামের নামসমূহ
    public function headings(): array
    {
        return [
            'ইনভয়েস নং',
            'কাস্টমারের নাম',
            'মোবাইল নম্বর',
            'ঠিকানা',
            'মোট টাকা (৳)',
            'জমা (৳)',
            'বাকি (৳)',
            'তারিখ',
        ];
    }

    // ডাটাবেজের অবজেক্ট থেকে কোন কলামের ভ্যালু এক্সেলের কোথায় বসবে তা ম্যাপিং
    public function map($transaction): array
    {
        return [
            '#' . $transaction->invoice_no,
            $transaction->customer->name ?? 'N/A',
            $transaction->customer->phone ?? 'N/A',
            $transaction->customer->address ?? 'N/A',
            number_format($transaction->total_amount, 2),
            number_format($transaction->paid_amount, 2),
            number_format($transaction->due_amount, 2),
            $transaction->created_at->format('d M, Y h:i A'),
        ];
    }
}
