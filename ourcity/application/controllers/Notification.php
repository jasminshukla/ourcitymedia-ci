<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification extends CI_Controller {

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
	public function header_and_footer($page, $data)
    {
        $this->load->view('includes/header',$data);
		$this->load->view('includes/sidebar',$data);
        $this->load->view($page);
        $this->load->view('includes/footer');
    }
	public function index()
    {
		$data['notifications'] = $this->model->getResultData('notifications',[],'3,0');
        $data['title'] = 'Notification';
        $page = 'notification/index';
        $this->header_and_footer($page, $data);
    }
	public function addNotification()
    {
        if($_POST['title'])
		{
			$array = array(
				'title' => ucfirst($_POST['title']),
				'description' => $_POST['description'],
			);
			if($this->model->add('notifications',$array))
			{
				$this->viewNotification();
			}
			
		}
    }
	public function viewNotification()
    {
    
		$data['list'] = $this->model->getResultData('notifications',[]);
		$this->load->view('notification/tb',$data);
    }
        
}
