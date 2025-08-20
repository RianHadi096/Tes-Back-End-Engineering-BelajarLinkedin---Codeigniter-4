<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
class User extends ResourceController
{
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        //Inisiasi model UserModel
        $model = new UserModel();
        // Cari semua data dari tabel pengguna di database
        $users = $model->findAll();
        //cek kondisi jika tidak ada data
        if (empty($users)) {
            return $this->failNotFound('Tidak ada pengguna ditemukan');
        }else{
            // Kembalikan semua data
            return $this->respond($users);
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
        //Inisiasi model UserModel
        $model = new UserModel();
        // Cari data berdasarkan ID dari tabel pengguna di database
        $user = $model->find($id);
        //Cek jika pengguna ada di dalam database
        if (!$user) {
            // Jika tidak ada, kembalikan response 404
            return $this->failNotFound('Pengguna tidak ditemukan');
        }
        // Jika ada, kembalikan data pengguna
        return $this->respond($user);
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
        //Inisiasi model UserModel
        $model = new UserModel();
        //Inisiasi request
        $request = \Config\Services::request();
        //Cetak nama,email,password dari request
        $data = [
            'name' => $request->getPost('name'),
            'email' => $request->getPost('email'),
            'password' => password_hash($request->getPost('password'), PASSWORD_DEFAULT) // Hash password
        ];
        //Simpan data ke database
        $model->insert($data);
        //Kembalikan response
        return $this->respond(['status' => 200, 'message' => 'Pengguna berhasil dibuat']);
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
        //
    }
}
