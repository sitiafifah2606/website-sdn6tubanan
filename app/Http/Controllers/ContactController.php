<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function index()
    {
        $contact = [
            'address' => 'Jl. Raya Tubanan No. 123, Tubanan, Kembang, Jepara, Jawa Tengah 59465',
            'phone' => '(0291) 123456',
            'email' => 'siti.afifah2606@gmail.com',
            'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.234!2d110.678!3d-6.234!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTQnMDIuNCJTIDExMMKwNDAnNDAuOCJF!5e0!3m2!1sen!2sid!4v1234567890'
        ];
        return view('frontend.contact', compact('contact'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:225',
            'email' => 'required|email|max:225',
            'subject' => 'required|string|max:225',
            'message' => 'required|string|min:10'
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'subject.required' => 'Subjek wajib diisi',
            'message.required' => 'Pesan wajib diisi',
            'message.min' => 'Pesan minimal 10 karakter'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $contactData = [
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ];

        Contact::create($contactData);

        try {
            Mail::to(config('mail.from.address'))->send(new ContactMessage($contactData));
        } catch (\Exception $exception) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Pesan berhasil disimpan, tetapi email gagal dikirim. Periksa konfigurasi email Anda.');
        }

        return redirect()->back()->with('success', 'Pesan Anda berhasil dikirim. Terima Kasih!');
    }
}
