<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;



class Main extends BaseController
{
    //konstruktor vytváří instance třídy BaseController
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        
        //zavolá rodiče (BaseController)
            parent::initController($request, $response, $logger);
    }
    public function index()
    {
        echo view('main_page');
    }   
    public function page2()
    {
       echo view('page2');
    }
    public function page3()
    {
       echo view('page3');
    }
    public function page4()
    {
       echo view('page4');
    }
    public function main_page()
    {
       echo view('main_page');
    }

}
