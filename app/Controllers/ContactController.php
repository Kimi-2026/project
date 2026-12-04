<?php

namespace App\Controllers;

use App\Models\ContactModel;

class ContactController extends BaseController
{
    public function index()
    {
        $model = new ContactModel();
        $data = [
            'contacts' => $model->orderBy('id', 'DESC')->findAll(),
        ];

        return view('contacts/index', $data);
    }

    public function store()
    {
        $rules = [
            'name'  => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[150]',
            'phone' => 'required|min_length[7]|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new ContactModel();
        $model->save([
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
        ]);

        return redirect()->to('/contacts')->with('message', 'Kenalan berjaya ditambah.');
    }

    public function edit($id)
    {
        $model   = new ContactModel();
        $contact = $model->find($id);

        if (! $contact) {
            return redirect()->to('/contacts')->with('errors', ['Kenalan tidak dijumpai.']);
        }

        return view('contacts/edit', ['contact' => $contact]);
    }

    public function update($id)
    {
        $rules = [
            'name'  => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[150]',
            'phone' => 'required|min_length[7]|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new ContactModel();
        $model->update($id, [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
        ]);

        return redirect()->to('/contacts')->with('message', 'Kenalan berjaya dikemas kini.');
    }

    public function delete($id)
    {
        $model = new ContactModel();
        $model->delete($id);

        return redirect()->to('/contacts')->with('message', 'Kenalan berjaya dipadam.');
    }
}