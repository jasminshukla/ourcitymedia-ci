<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mail extends CI_Controller {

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
        $data['title'] = 'Mail';
        $page = 'mail/index';
        $this->header_and_footer($page, $data);
    }
	public function previewMail()
    {
		$data['subject'] = $_POST['subject'];
		$data['message'] = $_POST['message'];
		$data['mails'] = array();
		$subscribed_user_ids = array();
        $data['title'] = 'Preview Mail';
		if($_POST['to'] == 'custom'){
			$custom_emails = explode(",",$_POST['to_emails']);
			foreach($custom_emails as $c_email){
				array_push($data['mails'],$c_email);
			}
		}else if($_POST['to'] == 'subscribed'){
			$activeSubscriptions = $this->model->getResultData('subscription',['DATE(expiry_date) >='=>date('Y-m-d'),'is_disable'=>0]);
			foreach($activeSubscriptions as $activeSubs){
				if (!in_array($activeSubs['user_id'], $subscribed_user_ids))
				{
					array_push($subscribed_user_ids,$activeSubs['user_id']);
				}
				
			}
			foreach($subscribed_user_ids as $ids){
				$subscribedUserMail = $this->model->getRowData('user',['id'=>$ids,'emailid!='=>''])['emailid'];
				if($subscribedUserMail){
					array_push($data['mails'],$subscribedUserMail);
				}
			}
		}else if($_POST['to'] == 'all'){
			$usersData = $this->model->getResultData('user',['is_suspended'=>0,'fullname!='=>'','emailid!='=>'']);
			foreach($usersData as $udata){
				array_push($data['mails'],$udata['emailid']);
			}
		}
		$this->load->view('mail/preview',$data);
    }
        
}
