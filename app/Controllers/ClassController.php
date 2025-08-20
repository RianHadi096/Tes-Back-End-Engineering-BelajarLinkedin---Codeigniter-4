<?php

namespace App\Controllers;

use App\Models\ClassModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class ClassController extends ResourceController
{
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        //tampilkan semua kelas yang ada
        $classModel = new ClassModel();
        $classes = $classModel->findAll();
        //jika tidak ada data kelas
        if (empty($classes)) {
            return $this->respond(['message' => 'Tidak ada data kelas'], 404);
        }else{
            return $this->respond($classes);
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
        //buat data kelas
        //inisiasi model ClassModel
        $classmodel = new ClassModel();
        //Inisiasi request
        $request = \Config\Services::request();
        //cetak data
        $data = ['class_name' => $request->getPost('class_name'),
                  'schedule' => $request->getPost('schedule'),
                  'day' => $request->getPost('day'),
                  'time' => $request->getPost('time')];
        //simpan data
        $classmodel->insert($data);
        return $this->respond(['status' => 200,'message'=>'Kelas berhasil ditambahkan', 'data' => $data]);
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
        // Inisiasi model ClassModel dan request data
        $classModel = new ClassModel();
        $request = \Config\Services::request();
        
        // Check if kelas ada
        $class = $classModel->find($id);
        if (!$class) {
            return $this->respond(['message' => 'Kelas tidak ditemukan'], 404);
        }
        
        // Ambil input data yang bisa handle JSON dan form-data
        $inputData = $request->getJSON(true) ?? $request->getPost();

        //filter hanya field yang diizinkan dan nilai yang tidak kosong
        $allowedFields = ['class_name', 'schedule', 'day', 'time'];
        $updateData = [];
        
        //cek field yang diupdate
        foreach ($allowedFields as $field) {
            if (isset($inputData[$field]) && $inputData[$field] !== null && $inputData[$field] !== '') {
                $updateData[$field] = $inputData[$field];
            }
        }

        // Jika tidak ada data valid untuk diperbarui
        if (empty($updateData)) {
            return $this->respond(['message' => 'Tidak ada data valid yang diberikan untuk diperbarui'], 400);
        }
        
        // Update data kelas
        $classModel->update($id, $updateData);
        
        // Get updated record
        $updatedClass = $classModel->find($id);
        
        return $this->respond([
            'status' => 200,
            'message' => 'Kelas berhasil diperbarui',
            'data' => $updatedClass
        ]);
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
        // Inisiasi model ClassModel
        $classModel = new ClassModel();

        // Check if kelas ada
        $class = $classModel->find($id);
        if (!$class) {
            return $this->respond(['message' => 'Kelas tidak ditemukan'], 404);
        }

        // Hapus data kelas
        $classModel->delete($id);

        return $this->respond(['message' => 'Kelas dengan id '.$id.' berhasil dihapus']);
    }
}
