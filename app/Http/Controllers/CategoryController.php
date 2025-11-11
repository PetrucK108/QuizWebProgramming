<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Show available categories. If query param `nim` is provided, use its parity
     * to choose which pair to display (odd -> Data Science & Network Security,
     * even -> Interactive Multimedia & Software Engineering).
     */
    public function index(Request $request)
    {
        $nim = $request->query('nim');

        $all = [
            'Interactive Multimedia' => [
                'slug' => 'interactive-multimedia',
            ],
            'Software Engineering' => [
                'slug' => 'software-engineering',
            ],
        ];

        // Default behavior: if nim provided and odd -> show first pair; even -> second pair
        if ($nim !== null && is_numeric($nim)) {
            $last = intval(substr(strval($nim), -1));
            $isOdd = $last % 2 === 1;
            $categories = $isOdd
                ? ['Data Science' => $all['Data Science'], 'Network Security' => $all['Network Security']]
                : ['Interactive Multimedia' => $all['Interactive Multimedia'], 'Software Engineering' => $all['Software Engineering']];
        } else {
            // If no nim provided show the pair targeted by the assignment (Interactive Multimedia & Software Engineering)
            $categories = ['Interactive Multimedia' => $all['Interactive Multimedia'], 'Software Engineering' => $all['Software Engineering']];
        }

        return view('Category.category', compact('categories', 'nim'));
    }
}
