<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class Login extends ResourceController
{
    
    public function login()
    {
        //Inisiasi model UserModel
        $model = new UserModel();
        //Inisiasi session
        $session = \Config\Services::session();
        //Inisiasi request
        $request = \Config\Services::request();
        //Cetak email,password dari request
        $data = [
            'email' => $request->getPost('email'),
            'password' => $request->getPost('password'),
        ];
        //cek apakah email dan password sesuai
        $user = $model->where('email', $data['email'])->first();
        if (!$user || !password_verify($data['password'], $user['password'])) {
            return $this->failNotFound('Email atau password salah');
        }else{
            // Jika ada, kembalikan data pengguna dan aktifkan session
            $session->set('id', $user['id']);
            $session->set('name', $user['name']);
            return $this->respond(['status' => 200, 'message' => $session->get('name') . ' berhasil login.' . ' Sesi telah diaktifkan']);
        }
    }
}
