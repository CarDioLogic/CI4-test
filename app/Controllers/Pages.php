<?php

namespace App\Controllers;
use CodeIgniter\Security\CheckPhpIni;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pages extends BaseController
{
    public function index() 
    {
        return redirect()->to('/');
    }

    public function view(string $page = 'home')
    {
        if (! is_file(APPPATH . 'Views/pages/' . $page . '.php')) {
            throw new PageNotFoundException($page);
        }

        $data['title'] = ucfirst($page); // Capitalize the first letter

        return view('templates/header', $data)
            . view('pages/' . $page)
            . view('templates/footer');
    }
}
