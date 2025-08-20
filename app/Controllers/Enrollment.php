<?php

namespace App\Controllers;
use App\Models\EnrollmentModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class Enrollment extends ResourceController
{
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        //inisiasi model EnrollmentModel
        $enrollmentModel = new EnrollmentModel();
        //Join tabel user dan classes
        $enrollmentModel->select('enrollment.*, user.name as student_name, classes.class_name');
        $enrollmentModel->join('user', 'user.id = enrollment.student_id');
        $enrollmentModel->join('classes', 'classes.id = enrollment.class_id');
        //tampilkan siswa dan kelas yang terdaftar
        $enrollments = $enrollmentModel->findAll();
        //jika tidak ada data enrollment
        if (empty($enrollments)) {
            return $this->respond(['message' => 'Data enrollment tidak ditemukan - Anda belum mendaftar di kelas manapun'], 404);
        }else{
            return $this->respond($enrollments);
        }

    }

    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        //
    }

    /**
     * Return a new resource object, with default properties.
     *
     * @return ResponseInterface
     */
    public function new()
    {
        //
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        //inisiasi model EnrollmentModel
        $enrollmentModel = new EnrollmentModel();
        //inisiasi request
        $request = \Config\Services::request();
        //inisisasi sesi
        $session = \Config\Services::session();
        //Join tabel user dan classes
        $enrollmentModel->select('enrollment.*, user.name as student_name, classes.class_name');
        $enrollmentModel->join('user', 'user.id = enrollment.student_id');
        $enrollmentModel->join('classes', 'classes.id = enrollment.class_id');
        //register student to class dengan nama kelas
        $data = [
            'student_id' => $session->get('id'), // Ambil ID siswa dari session;
            'class_id'   => $request->getPost('class_id'),
            'enrolled_at' => date('Y-m-d H:i:s'),
        ];

        //cek apakah sudah terdaftar
        if ($enrollmentModel->where('student_id', $data['student_id'])->where('class_id', $data['class_id'])->first()) {
            return $this->respond(['status' => 400, 'message' => 'Anda sudah terdaftar di kelas ini'], 400);
        } else {
            //tambahkan kelas
            $enrollmentModel->insert($data);
            return $this->respond(['status' => 200, 'message' => 'Anda berhasil menambahkan kelas', 'data' => $data]);
        }

    }

    /**
     * Return the editable properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function edit($id = null)
    {
        //
    }

    /**
     * Add or update a model resource, from "posted" properties.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        //
    }

    /**
     * Delete the designated resource object from the model.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function delete($id = null)
    {
        //hapus enrollment
        //inisiasi class EnrollmentModel
        $enrollmentModel = new EnrollmentModel();
        //cari data enrollment
        $enrollment = $enrollmentModel->find($id);
        //jika tidak ada data enrollment
        if (!$enrollment) {
            return $this->respond(['status' => 404, 'message' => 'Data enrollment tidak ditemukan'], 404);
        }else{
            //hapus data enrollment
            $enrollmentModel->delete($id);
            return $this->respond(['status' => 200, 'message' => 'Data enrollment berhasil dihapus']);
        }
    }
}
