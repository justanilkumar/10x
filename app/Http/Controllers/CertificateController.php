<?php

namespace App\Http\Controllers;

use App\Models\UserProgress;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public const COURSE_INFO = [
        'cpp' => [
            'course' => 'Object Oriented Programming using C++',
            'title' => 'Certified C++ Developer',
            'color' => '#00599C'
        ],
        'java' => [
            'course' => 'Java Development & Object-Oriented Principles',
            'title' => 'Certified Java Developer',
            'color' => '#f89820'
        ],
        'c' => [
            'course' => 'C Procedural Programming & Foundations',
            'title' => 'Certified C Programmer',
            'color' => '#A8B9CC'
        ],
        'php' => [
            'course' => 'PHP Backend Web Programming',
            'title' => 'Certified PHP Developer',
            'color' => '#777BB4'
        ],
        'html' => [
            'course' => 'HTML5 Structure & Semantic Layouts',
            'title' => 'Certified HTML Developer',
            'color' => '#E34F26'
        ],
        'css' => [
            'course' => 'CSS3 Design Systems & Layouts',
            'title' => 'Certified CSS Designer',
            'color' => '#1572B6'
        ],
        'js' => [
            'course' => 'JavaScript Logic & Interactive Programming',
            'title' => 'Certified JavaScript Developer',
            'color' => '#F7DF1E'
        ],
    ];

    public function show(string $language)
    {
        // Check if language is supported
        if (!array_key_exists($language, ProgressController::LANGUAGE_SECTIONS)) {
            abort(404, 'Course not found.');
        }

        $userId = auth()->id();
        $user = auth()->user();

        // Verify user has completed all sections
        $requiredSections = ProgressController::LANGUAGE_SECTIONS[$language];
        $completedSections = UserProgress::where('user_id', $userId)
            ->where('language', $language)
            ->pluck('section')
            ->toArray();

        $missingSections = array_diff($requiredSections, $completedSections);

        if (count($missingSections) > 0) {
            return redirect()->route('dashboard')->with('error', 'You must complete 100% of this course to claim the certificate!');
        }

        // Generate unique certificate verification code
        $serialNumber = '10X-' . strtoupper($language) . '-' . str_pad($userId, 4, '0', STR_PAD_LEFT) . '-' . strtoupper(substr(md5($userId . $language), 0, 6));

        $info = self::COURSE_INFO[$language];

        return view('certificate', [
            'user' => $user,
            'courseName' => $info['course'],
            'title' => $info['title'],
            'color' => $info['color'],
            'serialNumber' => $serialNumber,
            'issueDate' => now()->format('F d, Y'),
            'language' => $language
        ]);
    }
}
