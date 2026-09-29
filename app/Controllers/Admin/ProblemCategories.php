<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProblemCategoryModel;

class ProblemCategories extends BaseController
{
    protected ProblemCategoryModel $catModel;

    public function __construct()
    {
        $this->catModel = new ProblemCategoryModel();
    }

    public function index(): string
    {
        $categories = $this->catModel->orderBy('id', 'ASC')->findAll();

        return view('admin/problem_categories/index', [
            'title'      => 'Kategori Jenis Gangguan - SILANI POLMAN',
            'activeMenu' => 'problem_categories',
            'categories' => $categories,
        ]);
    }

    public function save()
    {
        $id = $this->request->getPost('id');
        $rules = [
            'name'           => 'required|min_length[3]|max_length[100]',
            'severity_level' => 'required|in_list[rendah,sedang,tinggi,kritis]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'           => trim($this->request->getPost('name')),
            'description'    => trim($this->request->getPost('description') ?? '') ?: null,
            'severity_level' => $this->request->getPost('severity_level'),
            'is_active'      => $this->request->getPost('is_active') ? 1 : 0,
        ];

        if ($id) {
            $this->catModel->update($id, $data);
            $msg = 'Kategori gangguan berhasil diperbarui.';
        } else {
            $this->catModel->insert($data);
            $msg = 'Kategori gangguan baru berhasil ditambahkan.';
        }

        return redirect()->to(site_url('admin/categories'))->with('success', $msg);
    }

    public function delete(int $id)
    {
        $this->catModel->delete($id);
        return redirect()->to(site_url('admin/categories'))->with('success', 'Kategori gangguan berhasil dihapus.');
    }
}
