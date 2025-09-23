<?php

namespace App\Controllers;

use App\Models\CourseModel;
use App\Models\StudentModel;
use App\Models\UserModel;

class AdminController extends BaseController
{
    public function dashboard()
    {
        $userModel   = new UserModel();
        $courseModel = new CourseModel();

        $data = [
            'title'          => 'Admin Dashboard',
            'totalMahasiswa' => $userModel->where('role', 'mahasiswa')->countAllResults(),
            'totalMatkul'    => $courseModel->countAllResults(),
        ];

        $data['content'] = view('admin/admin_dashboard', $data);

        return view('template', $data);
    }

    public function manageMahasiswa()
    {
        //ambil data dari database
        $userModel = new UserModel();
        $mahasiswa_data = $userModel->where('role', 'mahasiswa')->findAll();

        $data = [
            'title' => 'Manage Mahasiswa',
            'content' => view('admin/admin_manage_mahasiswa', ['mahasiswa' => $mahasiswa_data])
        ];

        return view('template', $data);
    }

    public function newMahasiswa()
    {
        $data = [
            'title'  => 'Add Mahasiswa',
            'content' => view('admin/student_new')
        ];

        return view('template', $data);
    }

    public function storeMahasiswa()
    {
        $validationRules = [
            'username' => [
                'rules'  => 'required|min_length[5]|is_unique[users.username]',
                'errors' => [
                    'required'   => 'Username wajib diisi.',
                    'min_length' => 'Username minimal 5 karakter.',
                    'is_unique'  => 'Username sudah digunakan.'
                ]
            ],
            'password' => [
                'rules'  => 'required|min_length[8]',
                'errors' => [
                    'required'   => 'Password wajib diisi.',
                    'min_length' => 'Password minimal 8 karakter.'
                ]
            ],
            'full_name' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Nama lengkap wajib diisi.'
                ]
            ],
            'entry_year' => [
                'rules'  => 'required|valid_date',
                'errors' => [
                    'required'   => 'Tanggal masuk wajib diisi.',
                    'valid_date' => 'Tanggal masuk tidak valid.'
                ]
            ]
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $studentModel = new StudentModel();

        $data = [
            'username'  => $this->request->getPost('username'),
            'password'  => md5($this->request->getPost('password')),
            'role'      => 'mahasiswa',
            'full_name' => $this->request->getPost('full_name')
        ];

        $userModel->insert($data);
        $userId = $userModel->getInsertID();

        $studentModel->insert([
            'student_id' => $userId,
            'entry_year' => $this->request->getPost('entry_year') 
        ]);

        return redirect()->to(base_url('admin/manage_mahasiswa'))
            ->with('message', 'Mahasiswa berhasil ditambahkan!');
    }

    public function editMahasiswa($id)
    {
    
        $userModel = new UserModel();
        $studentModel = new StudentModel();

        $user = $userModel->find($id);
        $student = $studentModel->where('student_id', $id)->first();

        return view('admin/student_edit', [
            'user' => $user,
            'student' => $student
        ]);
    }

    public function updateMahasiswa($id)
    {
        $userModel = new UserModel();
        $studentModel = new StudentModel();

        $password = $this->request->getPost('password');
        $hashedPass = md5($password);

        $userData = [
            'username'    => $this->request->getPost('username'),
            'full_name'   => $this->request->getPost('full_name'),
        ];

        if (!empty($password)) {
            $userData['password'] = $hashedPass;
        }

        $studentData = [
            'entry_year'    => $this->request->getPost('entry_year'),
        ];

        $userModel->update($id, $userData);
        $studentModel->where('student_id',$id)->set($studentData)->update();

        return $this->response->setJSON(['success' => true]);
    }

    public function deleteMahasiswa($id)
    {
        $userModel = new UserModel();

        $userModel->delete($id);

        return $this->response->setJSON(['success'=> true]);
    }

    public function manageCourses()
    {
        $courseModel = new CourseModel();
        $courses = $courseModel->findAll();

        $data = [
            'title' => 'Manage Courses',
            'content' => view('admin/admin_manage_courses', ['courses' => $courses])
        ];

        return view('template', $data);
    }

    public function newCourse()
    {
        $data = [
            'title'   => 'Tambah Course',
            'content' => view('admin/course_new')
        ];

        return view('template', $data);
    }

    public function storeCourse()
    {
        $courseModel = new CourseModel();

        $data = [
            'course_name'  => $this->request->getPost('course_name'),
            'credits'      => $this->request->getPost('credits'),
        ];

        $courseModel->insert($data);

        return redirect()->to(base_url('admin/manage_courses'))->with('message', 'Mata Kuliah berhasil ditambahkan!');
    }

    public function editCourse($id)
    {
        $courseModel = new CourseModel();

        $course = $courseModel->find($id);

        return view('admin/course_edit', ['course' => $course]);
    }

    public function updateCourse($id)
    {
        $courseModel = new CourseModel();

        $data = [
            'course_name'  => $this->request->getPost('course_name'),
            'credits'      => $this->request->getPost('credits'),
        ];

        if ($courseModel->update($id, $data)) {
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui data.']);
        }
    }

    public function deleteCourse($id)
    {
        $courseModel = new CourseModel();
        if ($courseModel->delete($id)) {
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false]);
        }
    }

    
}
