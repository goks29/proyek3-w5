<?php

namespace App\Controllers;

use App\Models\CourseModel;
use App\Models\TakesModel;

class MahasiswaController extends BaseController
{
    public function dashboard()
    {
        $session = session();
        $student_id = $session->get('student_id');

        $takesModel = new TakesModel();
        $courseModel = new CourseModel();

        $taken = $takesModel->where('student_id', $student_id)->findAll();

        $enrolledCourses = [];
        if (!empty($taken)) {
            $courseIds = array_column($taken, 'course_id');
            $enrolledCourses = $courseModel->whereIn('id', $courseIds)->findAll();
        }

        $data = [
            'title'   => 'Mahasiswa',
            'content' => view('mahasiswa/mahasiswa_dashboard', [
                'enrolledCourses' => $enrolledCourses
            ])
        ];

        return view('template', $data);
    }


    public function mahasiswaCourses()
    {
        $session = session();
        $student_id = $session->get('student_id');

        $takesModel = new TakesModel();
        $courseModel = new CourseModel();

        $courses = $courseModel->findAll();

        $takenCourses = $takesModel->where('student_id', $student_id)->findAll();
        $takenCoursesId = array_column($takenCourses, 'course_id');

        $data = [
            'title' => 'Mahasiswa Courses',
            'content' => view('mahasiswa/mahasiswa_courses', [
                'courses'        => $courses,
                'takenCoursesId'  => $takenCoursesId])
        ];

        return view('template', $data);
    }

    public function enroll()
    {
        $session = session();

        // Cek login
        if (!$session->get('logged_in') || $session->get('role') != 'mahasiswa') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda harus login sebagai mahasiswa.'
            ]);
        }

        $student_id = $session->get('student_id');
        $selectedCourses = $this->request->getPost('courses');

        if (empty($selectedCourses) || !is_array($selectedCourses)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Silakan pilih minimal satu mata kuliah!'
            ]);
        }

        $takesModel = new TakesModel();
        $takesModel->where('student_id', $student_id)->delete();

        foreach ($selectedCourses as $course_id) {
            $takesModel->insert([
                'student_id'  => $student_id,
                'course_id'   => $course_id,
                'enroll_date' => date('Y-m-d H:i:s')
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Mata kuliah berhasil dipilih'
        ]);
    }
}
