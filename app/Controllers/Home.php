<?php

namespace App\Controllers;
use CodeIgniter\Security\CheckPhpIni;

class Home extends BaseController
{
    public function index(): string
    {
        // die(phpinfo());
        
        return view('pages/welcome_message');
        // To check the php.ini settings, uncomment the line below JMS
        // return CheckPhpIni::run(false);
    }

    public function phpInfo(){
        die(phpinfo());
    }

    public function phpInit(){
        return CheckPhpIni::run(false);
    }
}
