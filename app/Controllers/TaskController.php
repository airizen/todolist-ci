<?php

namespace App\Controllers;

use App\Models\TaskModel;

class TaskController extends BaseController
{
    public function index()
    {
        $taskModel = new TaskModel();

        $data['tasks'] = $taskModel
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('tasks/index', $data);
    }

    public function create()
    {
        return view('tasks/create');
    }

    public function store()
    {
        $taskModel = new TaskModel();
        $taskModel->insert([
            'title' => $this->request->getPost('title'),
            'status' => $this->request->getPost('status'),
            'note' => $this->request->getPost('note'),
        ]);
        return redirect()->to('/tasks');
    }
}
