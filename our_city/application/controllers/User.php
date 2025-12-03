<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

	public function __construct()
    {
        parent::__construct();

        $this->isAdminLoggedIn();
    }

    public function isAdminLoggedIn(){
        $is_logged_in = $this->session->userdata('logged_in');
        if(!isset($is_logged_in) || $is_logged_in!==TRUE && $this->session->userdata('usertype') != 'admin')
        {
            redirect(base_url());
            exit;
        }
    }

	public function header_and_footer($page, $data)
    {
        $this->load->view('includes/header',$data);
		$this->load->view('includes/sidebar',$data);
        $this->load->view($page);
        $this->load->view('includes/footer');
    }
	public function index()
    {
        $data['title'] = 'Ourcity | User';
		$data['user'] = $this->model->getResultData('user',[]);
        $page = 'user/index';
        $this->header_and_footer($page, $data);
    }
	public function adduser()
    {
        if($_POST['fullname'])
		{   
		   $config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/user/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!empty($_FILES['pic']['name'])) {
         
            //upload images
            $_FILES['pics']['name'] = $_FILES['pic']['name'];
            $_FILES['pics']['type'] = $_FILES['pic']['type'];
            $_FILES['pics']['tmp_name'] = $_FILES['pic']['tmp_name'];
            $_FILES['pics']['size'] = $_FILES['pic']['size'];
            $_FILES['pics']['error'] = $_FILES['pic']['error'];
     $this->load->library('upload', $config);
            if ($this->upload->do_upload('pics')) {
                print_R('dfdg');
                $image_data = $this->upload->data();
                
                $fileName = "user/" .  $_FILES['pics']['name'];
            }
            die($this->upload->display_errors());
            $array['profile_pic'] = $fileName;
        } else {
            $array['profile_pic'] = "";
        }

		    
			$array = array(
				'fullname' => ucfirst($_POST['fullname']),
				'emailid' => ucfirst($_POST['emailid']),
				'password' =>md5($_POST['password']),
				'mobile' =>  $_POST['mobile'],
				'address' =>  $_POST['address'],
				'country' => $_POST['country'],
				'state' => $_POST['state'],
				'city' => $_POST['city'],
				'pincode' =>  $_POST['pincode'],
			);
			
			if($this->model->add('user',$array))
			{
				$this->viewuser();
			}
			
		}
    }
	public function viewuser()
    {
		$data['list'] = $this->model->getResultData('user',[]);
		$this->load->view('user/tb',$data);
    }
	public function edituser()
    {
		$data['data'] = $this->model->getRowData('user',['id' => $_POST['id']]);
		$this->load->view('user/edit',$data);
    }
	public function updateuser()
    {
        if($_POST['fullname'])
		{
		     $config['upload_path'] = './uploads/';
        $config['allowed_types'] = '*';
        $config['max_filename'] = '255';
        $config['encrypt_name'] = TRUE;
        $config['max_size'] = '1024'; //1 MB

        if (isset($_FILES['pic']['name'])) {
            if (0 < $_FILES['pic']['error']) {
                echo 'Error during file upload' . $_FILES['pic']['error'];
            } else {
                if (file_exists('./uploads/'. $_FILES['pic']['name'])) {
                    echo 'File already exists : uploads/' . $_FILES['pic']['name'];
                } else {
                    $this->load->library('upload', $config);
                    if (!$this->upload->do_upload('pic')) {
                        echo $this->upload->display_errors();
                    } else {
                        return 'File successfully uploaded : ' . $_FILES['pic']['name'];
                    }
                }
            }
        } else {
            echo 'Please choose a file';
        }
		    
			$array = array(
				'fullname' => ucfirst($_POST['fullname']),
				'emailid' => ucfirst($_POST['emailid']),
				'password' =>md5($_POST['password']),
				'mobile' =>  $_POST['mobile'],
				'address' =>  $_POST['address'],
				'country' => $_POST['country'],
				'state' => $_POST['state'],
				'city' => $_POST['city'],
				'pincode' =>  $_POST['pincode'],
				'profile_pic' =>  $_FILES['pic']['name'],
				
			);

	if($this->model->edit('user',$array,['id' => $_POST['e_id']]))
			{
				$this->viewuser();
			}
			
		}
    }
    	public function suspend()
    {
      
        if($_POST['id'])
		{
			if($this->model->edit('user',['is_suspended' => '1'],['id' => $_POST['id']]))
			{
				$this->viewuser();
			}
			
		}
    }
    
    public function unsuspend()
    {
        if($_POST['id'])
		{
			if($this->model->edit('user',['is_suspended' => '0'],['id' => $_POST['id']]))
			{
				$this->viewuser();
			}
			
		}
    }
    
    	public function detail()
    {
        $id=$this->uri->segment(2);
        $data['title'] = 'user Detail';
		$data['data'] = $this->model->getRowData('user',['id' => $id]);
		
        $page = 'user/detail';
        
        $this->header_and_footer($page, $data);
    }
    
	public function deleteuser()
    {
        if($_POST['id'])
		{
			if($this->model->delete('user',['id' => $_POST['id']]))
			{
				$this->viewuser();
			}
			
		}
    }
}
