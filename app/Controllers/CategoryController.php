<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $data['categories'] = $this->categoryModel->paginate(10, 'default');
        $data['pager']      = $this->categoryModel->pager;
        return view('admin/categories/index', $data);
    }

    public function create()
    {
        return view('admin/categories/create');
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]|is_unique[categories.name]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $slug = url_title($name, '-', true);

        $this->categoryModel->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => $this->request->getPost('description')
        ]);

        return redirect()->to(site_url('admin/categories'))->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            return redirect()->to(site_url('admin/categories'))->with('error', 'Kategori tidak ditemukan.');
        }

        $data['category'] = $category;
        return view('admin/categories/edit', $data);
    }

    public function update($id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            return redirect()->to(site_url('admin/categories'))->with('error', 'Kategori tidak ditemukan.');
        }

        $rules = [
            'name' => "required|min_length[3]|max_length[100]|is_unique[categories.name,id,{$id}]"
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $slug = url_title($name, '-', true);

        $this->categoryModel->update($id, [
            'name'        => $name,
            'slug'        => $slug,
            'description' => $this->request->getPost('description')
        ]);

        return redirect()->to(site_url('admin/categories'))->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            return redirect()->to(site_url('admin/categories'))->with('error', 'Kategori tidak ditemukan.');
        }

        $this->categoryModel->delete($id);
        return redirect()->to(site_url('admin/categories'))->with('success', 'Kategori berhasil dihapus.');
    }
}
