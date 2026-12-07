<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'email'    => 'Format email tidak valid.',
            'max'      => 'Kolom :attribute terlalu panjang.',
        ], [
            'name'    => 'nama',
            'email'   => 'email',
            'subject' => 'subjek',
            'message' => 'pesan',
        ]);

        if ($validator->fails()) {
            return redirect(route('home') . '#contact')
                ->withErrors($validator)
                ->withInput();
        }

        ContactMessage::create($validator->validated());

        return redirect(route('home') . '#contact')
            ->with('status', 'Terima kasih! Pesanmu sudah terkirim.');
    }
}
