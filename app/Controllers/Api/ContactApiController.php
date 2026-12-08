<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ContactModel;

class ContactApiController extends BaseController
{
    public function index()
    {
        $model = new ContactModel();
        $contacts = $model->orderBy('id', 'ASC')->findAll();

        return $this->response
            ->setStatusCode(200)
            ->setJSON($contacts);
    }
}