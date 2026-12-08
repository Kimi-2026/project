<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ContactModel;

class UserController extends BaseController
{
    public function index()
    {
        $model = new ContactModel();
        $contacts = $model->orderBy('id', 'ASC')->findAll();

        return view('users/index', [
            'contacts' => $contacts,
        ]);
    }
}