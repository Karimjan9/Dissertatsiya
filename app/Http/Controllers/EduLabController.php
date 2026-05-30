<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class EduLabController extends Controller
{
    public function studentDashboard(): View
    {
        return $this->page('Talaba dashboard', 'EduLab', [
            ['label' => 'Kurslar', 'url' => route('student.courses.index')],
            ['label' => 'CodeLab', 'url' => route('student.code-lab')],
            ['label' => 'Submissionlar', 'url' => route('student.submissions.index')],
            ['label' => 'TestLab', 'url' => route('student.tests.index')],
            ['label' => 'Test natijalari', 'url' => route('student.test-results')],
        ]);
    }

    public function teacherDashboard(): View
    {
        return $this->page("O'qituvchi dashboard", 'EduLab', [
            ['label' => 'Kurslar', 'url' => route('teacher.courses.index')],
            ['label' => 'Yangi dars', 'url' => route('teacher.lessons.create')],
            ['label' => 'JudgeLab masalalari', 'url' => route('teacher.judgelab.tasks.index')],
            ['label' => 'TestLab testlari', 'url' => route('teacher.tests.index')],
            ['label' => 'Yangi savol', 'url' => route('teacher.questions.create')],
        ]);
    }

    public function methodistDashboard(): View
    {
        return $this->page('Super admin / metodist dashboard', 'DasturLab', [
            ['label' => 'AdminLab', 'url' => route('admin.dashboard')],
            ['label' => 'EduLab', 'url' => route('teacher.courses.index')],
        ]);
    }

    public function studentCourses(): View
    {
        return $this->page('Kurslar', 'EduLab');
    }

    public function studentCourse(string $course): View
    {
        return $this->page("Kurs #{$course}", 'EduLab');
    }

    public function studentLesson(string $lesson): View
    {
        return $this->page("Dars #{$lesson}", 'EduLab');
    }

    public function studentResults(): View
    {
        return $this->page('Natijalar', 'AnalyticLab', [
            ['label' => 'Submissionlar', 'url' => route('student.submissions.index')],
            ['label' => 'Test natijalari', 'url' => route('student.test-results')],
        ]);
    }

    public function studentProgress(): View
    {
        return $this->page('Progress', 'AnalyticLab');
    }

    public function studentRating(): View
    {
        return $this->page('Rating', 'AnalyticLab');
    }

    public function teacherCourses(): View
    {
        return $this->page('Kurslarni boshqarish', 'EduLab');
    }

    public function teacherLessons(): View
    {
        return $this->page('Darslarni boshqarish', 'EduLab', [
            ['label' => 'Yangi dars', 'url' => route('teacher.lessons.create')],
        ]);
    }

    public function teacherGroups(): View
    {
        return $this->page('Guruhlar', 'AdminLab');
    }

    public function teacherStudents(): View
    {
        return $this->page('Talabalar', 'AdminLab');
    }

    public function teacherAnalytics(): View
    {
        return $this->page('Analytics', 'AnalyticLab');
    }

    public function teacherReports(): View
    {
        return $this->page('Hisobotlar', 'AnalyticLab');
    }

    public function createLesson(): View
    {
        return $this->page('Yangi dars', 'EduLab');
    }

    public function editLesson(string $lesson): View
    {
        return $this->page("Dars #{$lesson} tahriri", 'EduLab');
    }

    private function page(string $title, string $module, array $links = []): View
    {
        return view('platform.page', [
            'module' => $module,
            'title' => $title,
            'links' => $links,
        ]);
    }
}
