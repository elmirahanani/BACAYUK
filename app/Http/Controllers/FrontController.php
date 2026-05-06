<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index () 
    {
        //get data book
        $books = Book::latest()->take(4)->get();
        return view('welcome', compact ('books'));
    }
    public function allbook() {
        $books = Book::all(); 
        return view('allbook', compact('books'));
    }
    public function detail($id) 
    {
        $book = Book::findOrFail($id);
        return view('front.detail', compact('book'));
    }

    //create data peminjaman
    public function borrow($id, Request $request) {
        //dd($request->all());

        //data yang diambil dari form peminjaman
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'duration' => 'required|integer|in:3,7,14',
        ],
        [
            //'name.required' => 'Nama harus diisi.',
            //'email.required' => 'Email harus diisi.',
            //'duration.required' => 'Durasi pinjam harus diisi.',
        ]);

        //data durasi pinjam
        $duration = (int) $request->input('duration');
        //data tanggal pinjam 
        $borrowDate = now();
        //data tanggal kembali
        $returnDate = now()->addDays($duration);
        $code = strtoupper(uniqid('BRW-'));

        //cek stok buku
        $book = Book::findOrFail($id);
        if($book->stock <= 0) {
            return redirect()->back()->with('error', 'Maaf, stok buku tidak tersedia.');
        }

        //simpan data peminjaman ke database
        Borrowing::create([
            'book_id'     => $id,
            'name'        => $request->input('name'),
            'email'       => $request->input('email'),
            'duration'    => $duration,
            'borrow_date' => $borrowDate,
            'return_date' => $returnDate,
            'code'        =>  $code,
            'status'      =>  'pending',
        ]);

        //update stok
        $book->decrement('stock');
        return redirect()->route('book.detail.front', $id)->with([
            'borrow_success' => true,
            'borrow_code' => $code,
            'borrow_name' => $request->input('name'),
            'borrow_duration' => $duration,
            'borrow_return' => $returnDate->translatedFormat('d F Y'),
        ]);
    }
}
