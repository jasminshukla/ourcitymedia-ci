<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	// public function __construct()
    // {
    //     parent::__construct();

    //     $this->isLoggedIn();
    // }

    // public function isLoggedIn(){
    //     $is_logged_in = $this->session->userdata('logged_in');
    //     if(!isset($is_logged_in) || $is_logged_in!==TRUE)
    //     {
    //         redirect(base_url());
    //         exit;
    //     }
    // }
	public function header_and_footer($page, $data)
    {
        $this->load->view('includes/header',$data);
		$this->load->view('includes/sidebar',$data);
        $this->load->view($page);
        $this->load->view('includes/footer');
    }
	public function index()
    {
        $data['title'] = 'Dashboard';
        if($this->session->userdata('usertype') == 'author'){
			$where = ['author_id'=>$this->session->userdata('id')];
		}else{
			$where = [];
		}
		$data['total_news'] = $this->model->countData('news',$where);
// 		$data['total_projects'] = $this->model->countData('projects',[]);
// 		$data['total_inquiry'] = $this->model->countData('inquiry',[]);
// 		$data['total_bookings'] = $this->model->countData('bookings',[]);
//         $data['notifications'] = $this->model->getResultData('notifications',[],'3,0');
        $page = 'dashboard';
        $this->header_and_footer($page, $data);
    }
	public function logout(){
        if($this->session->userdata('usertype') == 'admin'){
            $redirect = 'admin';
        }else if($this->session->userdata('usertype') == 'author'){
            $redirect = 'author-login';
        }else if($this->session->userdata('usertype') == 'staff'){
            $redirect = 'staff-login';
        }
		$this->session->unset_userdata(array('logged_in','email','usertype','id'));
		redirect(base_url($redirect));
	}
	function multipleDel()
    {
		$this->multipleDelete();
    }
    public function fetch_state()
    {
        if ($this->input->post('country_id')) {
            $cid = $this->input->post('country_id');
            $this->model->fetch_state($cid,$this->input->post('state_id'));
        }
    }
    public function fetch_city()
    {
        if ($this->input->post('state_id')) {
            $sid = $this->input->post('state_id');
            $this->model->fetch_city($sid,$this->input->post('city_id'));
        }
    }
    function Status()
    {
		$this->changeStatus();
    }
}
