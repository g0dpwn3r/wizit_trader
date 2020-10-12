<?php

namespace App\Http\Controllers;

use App\Data;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    protected $title = '';
    protected $content = array('test' => 'test');

    public $data = array();

    public function __construct(Data $data)  {
      $this->data = $data->content;
      $this->setData('title', 'Lorem Ipsum');
      $this->setData('content', array());

    }

    public function index() {
      return view('home', $this->data);
    }

    protected function setData($key, $val) {
      $this->data[$key] = $val;
    }
}
