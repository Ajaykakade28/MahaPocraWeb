<?php

namespace App\Controllers;

use App\Models\ContactModel;

class  ContactController extends BaseController
{
    public function index()
    {
        return view('contact_form');
    }

    public function submit()
    {
        $contactModel = new ContactModel();

        $data = [
            'name'     => $this->request->getPost('name'),
            'subject'  => $this->request->getPost('subject'),
            'comments' => $this->request->getPost('comments'),
        ];

        if ($contactModel->insert($data)) {
            return redirect()->to('/contact')->with('success', 'Your message has been sent.');
        } else {
            return redirect()->to('/contact')->with('error', 'Failed to send message.');
        }
    }
}
