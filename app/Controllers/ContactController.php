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

        $data = [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
        ];

        $model = new ContactModel();
        $model->save($data);

        save_audit_log('CREATE_CONTACT', 'Contacts', [
            'id'    => $model->getInsertID(),
            'name'  => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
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

        $data = [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
        ];

        $model = new ContactModel();
        $model->update($id, $data);

        save_audit_log('UPDATE_CONTACT', 'Contacts', [
            'id'    => $id,
            'name'  => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ]);

        return redirect()->to('/contacts')->with('message', 'Kenalan berjaya dikemas kini.');
    }

    public function delete($id)
    {
        $model   = new ContactModel();
        $contact = $model->find($id);

        if ($contact) {
            $model->delete($id);

            save_audit_log('DELETE_CONTACT', 'Contacts', [
                'id'    => $id,
                'name'  => $contact['name'],
                'email' => $contact['email'],
                'phone' => $contact['phone'],
            ]);
        }

        return redirect()->to('/contacts')->with('message', 'Kenalan berjaya dipadam.');
    }
}