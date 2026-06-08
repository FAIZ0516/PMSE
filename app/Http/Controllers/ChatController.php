<?php

namespace App\Http\Controllers;

use App\Models\AiFaq;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    // AI Chatbox Automated Query Response (EQ-03 / EI-06)
    public function query(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:1000'
        ]);

        $prompt = strtolower($request->prompt);
        
        // Find best match in our database AI FAQ table (ILF-05)
        $faqs = AiFaq::all();
        $bestMatch = null;
        $highestScore = 0;

        foreach ($faqs as $faq) {
            $question = strtolower($faq->question);
            
            // Basic matching score (number of matched keywords)
            $words = explode(' ', str_replace(['?', '!', '.', ','], '', $prompt));
            $score = 0;
            foreach ($words as $word) {
                if (strlen($word) > 3 && str_contains($question, $word)) {
                    $score++;
                }
            }

            if ($score > $highestScore) {
                $highestScore = $score;
                $bestMatch = $faq;
            }
        }

        if ($bestMatch && $highestScore > 0) {
            return response()->json([
                'success' => true,
                'response' => $bestMatch->answer
            ]);
        }

        // Default response if match not found
        return response()->json([
            'success' => true,
            'response' => "I couldn't find a direct answer to that query. However, here are some quick guidelines: \n1. All official guides must be 'MOTAC Verified' on their profile.\n2. Upfront deposits are set at 50% under baseline platform rules.\n3. Cancellations pay out the deposit as guide compensation to offset risk.\n\nType 'cancellation policy' or 'overtime fees' to learn more."
        ]);
    }
}
