<?php

namespace App\Controllers;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Models\NewsModel;

class News extends BaseController
{
    public function index(): string
    {
        $model = model(NewsModel::class);

        $data = [
            'news_list' => $model->getNews(),
            'title'     => 'News archive',
        ];

        return view('templates/header', $data)
            . view('news/index')
            . view('templates/footer');
    }

    public function show(?string $slug = null)
    {
        $model = model(NewsModel::class);

        $data['news'] = $model->getNews($slug);

        if ($data['news'] === null) {
            throw new PageNotFoundException('Cannot find the news item: ' . $slug);
        }

        $data['title'] = $data['news']['title'];

        return view('templates/header', $data)
            . view('news/show')
            . view('templates/footer');
    }

    public function create()
    {
        helper('form');

        $data['title'] = 'News Create';
        return view('templates/header', ['title' => 'Create a news item'])
            . view('news/create')
            . view('templates/footer');
    }

    public function edit(int $id)
    {
        helper('form');

        $model = model(NewsModel::class);
        $news = $model->find($id);

        $data['news'] = $news;
        $data['title'] = 'News Edit';

        return view('templates/header', $data)
            . view('news/create')
            . view('templates/footer');
    }
    public function store()
    {
        helper('form');

        $data = $this->request->getPost(['title', 'body']);
        
        if (! $this->validateData($data, [
            'title' => 'required|max_length[255]|min_length[3]',
            'body'  => 'required|max_length[5000]|min_length[10]',
        ])) {       
            DD("VALIDATION FAILED");
            return $this->create();
        }
        
        $post = $this->validator->getValidated();

        $model = model(NewsModel::class);

        $slug = url_title($post['title'], '-', true);
        $model->save([
            'title' => $post['title'],
            'slug'  => $slug,
            'body'  => $post['body'],
        ]);

        $data['news'] = $model->getNews($slug);
        $data['title'] = "Created news!";

        return view('templates/header', $data)
            . view('news/success')
            . view('templates/footer');
    }

    public function update(int $id)
    {
        helper('form');

        $data = $this->request->getPost(['title', 'body']);
        
        if (! $this->validateData($data, [
            'title' => 'required|max_length[255]|min_length[3]',
            'body'  => 'required|max_length[5000]|min_length[10]',
        ])) {       
            DD("VALIDATION FAILED");
            return $this->create();
        }
        
        $post = $this->validator->getValidated();

        $model = model(NewsModel::class);
        $news = $model->find($id);

        if (!$news) {
            throw new PageNotFoundException('News not found');
        }

        $slug = url_title($post['title'], '-', true);
        $model->save([
            'id' => $id,
            'title' => $post['title'],
            'slug'  => $slug,
            'body'  => $post['body'],
        ]);

        $data['news'] = $model->getNews($slug);
        $data['title'] = "Updated news!";

        return view('templates/header', $data)
            . view('news/success')
            . view('templates/footer');
    }

    public function delete(int $id)
    {
        $model = model(NewsModel::class);
        $news = $model->find($id);

        if (!$news) {
            throw new PageNotFoundException('News not found');
        }
        $data['news'] = $model->find($id);
        $model->delete($id);

        $data['title'] = 'News Deleted!';

        return view('templates/header', $data)
            . view('news/success')
            . view('templates/footer');
    }
}
