<?php

namespace App\Controllers;

use App\Models\TagModel;

class TagController extends BaseController
{
    protected $tagModel;

    public function __construct()
    {
        $this->tagModel = new TagModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $data['tags'] = $this->tagModel->paginate(10, 'default');
        $data['pager'] = $this->tagModel->pager;
        return view('admin/tags/index', $data);
    }

    public function create()
    {
        return view('admin/tags/create');
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[50]|is_unique[tags.name]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $slug = url_title($name, '-', true);

        $this->tagModel->insert([
            'name' => $name,
            'slug' => $slug
        ]);

        return redirect()->to(site_url('admin/tags'))->with('success', 'Tag berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tag = $this->tagModel->find($id);
        if (!$tag) {
            return redirect()->to(site_url('admin/tags'))->with('error', 'Tag tidak ditemukan.');
        }

        $data['tag'] = $tag;
        return view('admin/tags/edit', $data);
    }

    public function update($id)
    {
        $tag = $this->tagModel->find($id);
        if (!$tag) {
            return redirect()->to(site_url('admin/tags'))->with('error', 'Tag tidak ditemukan.');
        }

        $rules = [
            'name' => "required|min_length[2]|max_length[50]|is_unique[tags.name,id,{$id}]"
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $slug = url_title($name, '-', true);

        $this->tagModel->update($id, [
            'name' => $name,
            'slug' => $slug
        ]);

        return redirect()->to(site_url('admin/tags'))->with('success', 'Tag berhasil diperbarui.');
    }

    public function delete($id)
    {
        $tag = $this->tagModel->find($id);
        if (!$tag) {
            return redirect()->to(site_url('admin/tags'))->with('error', 'Tag tidak ditemukan.');
        }

        $this->tagModel->delete($id);
        return redirect()->to(site_url('admin/tags'))->with('success', 'Tag berhasil dihapus.');
    }
}
