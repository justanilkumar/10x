<?php

namespace App\Http\Controllers;

use App\Models\UserProgress;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public const LANGUAGE_SECTIONS = [
        'cpp' => ['classes', 'methods', 'constructors', 'access', 'encapsulation', 'inheritance', 'polymorphism'],
        'java' => ['intro', 'syntax', 'output', 'comments', 'variables', 'oop', 'classes', 'attributes', 'methods', 'constructors'],
        'c' => ['intro', 'syntax', 'output', 'comments', 'variables', 'datatypes', 'constants'],
        'php' => ['intro', 'syntax', 'comments', 'variables', 'echo', 'datatypes', 'strings'],
        'html' => ['intro', 'elements', 'attributes', 'headings', 'paragraphs', 'links'],
        'css' => ['intro', 'syntax', 'selectors', 'colors', 'backgrounds', 'borders'],
        'js' => ['intro', 'syntax', 'statements', 'comments', 'variables', 'let', 'const', 'operators']
    ];

    public function toggle(Request $request)
    {
        $request->validate([
            'language' => 'required|string',
            'section' => 'required|string',
        ]);

        $language = $request->input('language');
        $section = $request->input('section');

        // Verify language is supported
        if (!array_key_exists($language, self::LANGUAGE_SECTIONS)) {
            return response()->json(['error' => 'Unsupported language.'], 400);
        }

        // Verify section belongs to language
        if (!in_array($section, self::LANGUAGE_SECTIONS[$language])) {
            return response()->json(['error' => 'Invalid section for this language.'], 400);
        }

        $userId = auth()->id();

        // Check if already completed
        $progress = UserProgress::where('user_id', $userId)
            ->where('language', $language)
            ->where('section', $section)
            ->first();

        if ($progress) {
            $progress->delete();
            $completed = false;
        } else {
            UserProgress::create([
                'user_id' => $userId,
                'language' => $language,
                'section' => $section,
            ]);
            $completed = true;
        }

        // Recalculate progress for this language
        $completedCount = UserProgress::where('user_id', $userId)
            ->where('language', $language)
            ->count();
        $totalCount = count(self::LANGUAGE_SECTIONS[$language]);
        $percentage = round(($completedCount / $totalCount) * 100);

        return response()->json([
            'success' => true,
            'completed' => $completed,
            'percentage' => $percentage,
            'language' => $language,
            'section' => $section,
        ]);
    }
}
