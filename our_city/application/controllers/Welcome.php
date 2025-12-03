<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
		$this->load->view('login');
	}
	public function detail()
	{
		$data['users'] =  $this->db->get_where('user',['utype!='=>'admin'])->result_array();
		$data['logged_user'] =  $this->db->get_where('user',['id'=>$this->session->userdata('id')])->row_array();
		$this->load->view('detail',$data);
	}
	public function admin_login()
	{
		if($this->input->post("email")){
			$email = $this->input->post("email");
			$pass = $this->input->post("pass");
			$this->load->model('login_model');
			$return = $this->login_model->login( $email , md5($pass));
	 
			if($return[0] == 0){
				$this->session->set_userdata(array('email' => $email,'logged_in'=>TRUE,'id'=>$return[2]) );
			}
			echo json_encode($return);
		}else{
			redirect(base_url());
		}
	}
	public function save()
	{
		$data = [
			'name'		=> $this->input->post("name"),
			'email'		=> $this->input->post("email"),
			'phone'		=> $this->input->post("phone"),
			'utype'		=> 'user',

		];
		if($this->db->insert('user',$data))
		{
			redirect(base_url('detail'));
		}
	}
	public function edit()
	{
		$id = $this->uri->segment(3);
		$data = [
			'name'		=> $this->input->post("name"),
			'email'		=> $this->input->post("email"),
			'phone'		=> $this->input->post("phone"),

		];
		if($this->db->where('id',$id)->update('user',$data))
		{
			redirect(base_url('detail'));
		}
	}
}
