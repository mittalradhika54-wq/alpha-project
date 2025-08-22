<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hello extends CI_Controller {

    public function index()
    {
        // Data to send to the view
        $data['title'] = "CodeIgniter 3 Second Exercise";
        $data['name']  = "Jitendra Sharma";

        // Load the view file and pass data
        $this->load->view('hello_view', $data);
    }
}
