<?php

namespace App\Controllers;

use App\Models\AuditLogModel;

class AuditController extends BaseController
{
    public function index()
    {
        $model = new AuditLogModel();
        $logs  = $model->orderBy('id', 'DESC')->findAll();

        return view('audit/index', [
            'logs' => $logs,
        ]);
    }
}