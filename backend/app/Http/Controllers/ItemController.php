<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class ItemController extends Controller
{
    public function index()
    {
        // 全ての商品を表示する
        $items = Item::all();
        return view('search.index', compact('items'));
    }
}
