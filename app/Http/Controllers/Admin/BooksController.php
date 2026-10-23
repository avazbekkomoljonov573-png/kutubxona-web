<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\ActivityLog;
use App\Kitob;

class BooksController extends Controller
{
    public function index()
    {
        return view('admin.books', ['category' => 'Kitoblar paneli']);
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomi' => 'required|string|max:255',
            'muallif' => 'required|string|max:255',
            'turi' => 'required|in:darslik,badiiy,elektron,sotuv',
            'umumiy_nusxa' => 'required|numeric|min:1',
            'bosh_nusxa' => 'required|numeric|min:0',
            'izoh' => 'nullable|string',
            'rasm' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'reyting' => 'nullable|integer|min:1|max:5',
            'sotuvda' => 'nullable|boolean',
            'berilgan_sana' => 'nullable|date',
            'narxi' => 'nullable|numeric|min:0',
        ]);

        if ($request->hasFile('rasm')) {
            $validated['rasm'] = $request->file('rasm')->store('books', 'public');
        }

        if ($request->has('sotuvda')) {
            $validated['sotuvda'] = $request->boolean('sotuvda');
        }

        $book = Kitob::create($validated);

        ActivityLog::yoz('book_' . $book->turi, 'create', "Kitob qo'shildi: {$book->nomi}",
            "Muallif: {$book->muallif}, Umumiy nusxa: {$book->umumiy_nusxa}, Mavjud: {$book->bosh_nusxa}"
            . ($book->narxi ? ", Narxi: {$book->narxi} so'm" : ''), $book);

        $turiQiymati = $validated['turi'] ?? null;

        if ($turiQiymati === 'badiiy') {
            $redirectRoute = 'admin.books.fiction';
        } elseif ($turiQiymati === 'elektron') {
            $redirectRoute = 'admin.books.electronic';
        } elseif ($turiQiymati === 'sotuv') {
            $redirectRoute = 'admin.books.sold';
        } else {
            $redirectRoute = 'admin.dashboard';
        }

        return redirect()->route($redirectRoute)->with('success', 'Kitob muvaffaqiyatli qo\'shildi!');
    }

    public function edit(Kitob $book)
    {
        return redirect()->route('admin.dashboard')->with('success', 'Tahrirlash bo\'limi yaqin orada qo\'shiladi.');
    }

    public function destroy(Kitob $book)
    {
        $turi = $book->turi;

        // ==== O'CHIRISHDAN OLDIN TARIXGA YOZIB QO'YAMIZ ====
        ActivityLog::yoz('book_' . $book->turi, 'delete', "Kitob o'chirildi: {$book->nomi}",
            "Muallif: {$book->muallif}, Nusxa: {$book->bosh_nusxa}/{$book->umumiy_nusxa}"
            . ($book->narxi ? ", Narxi: {$book->narxi} so'm" : ''), $book);

        $book->delete();

        if ($turi === 'badiiy') {
            $redirectRoute = 'admin.books.fiction';
        } elseif ($turi === 'elektron') {
            $redirectRoute = 'admin.books.electronic';
        } else {
            $redirectRoute = 'admin.dashboard';
        }

        return redirect()->route($redirectRoute)->with('success', 'Kitob muvaffaqiyatli o\'chirildi.');
    }

    public function fiction()
    {
        return view('admin.books.fiction');
    }

    public function electronic()
    {
        return view('admin.books.electronic');
    }

    public function sold()
    {
        return view('admin.books.sold');
    }

    public function borrowed()
    {
        return view('admin.books.borrowed');
    }

    public function buy(Kitob $book)
    {
        $book->update([
            'sotildi' => true,
            'sotilgan_sana' => now(),
        ]);

        ActivityLog::yoz('book_sold', 'buy', "Kitob sotildi deb belgilandi: {$book->nomi}",
            "Muallif: {$book->muallif}" . ($book->narxi ? ", Narxi: {$book->narxi} so'm" : ''), $book);

        return redirect()->back()->with('success', 'Kitob sotib olindi deb belgilandi.');
    }

    public function qaytarish(Kitob $book)
    {
        $book->update([
            'sotuvda' => true,
            'berilgan_sana' => null,
        ]);

        ActivityLog::yoz('book_sold', 'return', "Kitob sotuvga qaytarildi: {$book->nomi}",
            "Muallif: {$book->muallif}", $book);

        return redirect()->back()->with('success', 'Kitob muvaffaqiyatli sotuvga qaytarildi.');
    }
}