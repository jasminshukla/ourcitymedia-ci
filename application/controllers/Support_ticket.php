<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Support_ticket extends CI_Controller {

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
        $data['title'] = 'Support ticket';
        $page = 'support_ticket/index';
        $this->header_and_footer($page, $data);
    }
    public function viewSupportTicket()
    {
		$data['list'] = $this->support_ticket_model->getSupportTicketResultData();
        // echo "<pre>";print_r($data['list']);exit();
		$this->load->view('support_ticket/tb',$data);
    }
    public function support_ticket_chat(){
        $data['title'] = 'Support ticket chat';
        $ticket_id = $this->uri->segment(2);
        $user_id = $this->model->getRowData('support_ticket',['id'=>$ticket_id])['user_id'];
        $data['ticket_id'] = $this->uri->segment(2);
        $data['ticket'] = $this->model->getRowData('support_ticket',['id'=>$ticket_id]);
        $data['list'] = $this->support_ticket_model->getSupportTicketChatResultData($ticket_id,$user_id);
        $page = 'support_ticket/chat';
        $this->header_and_footer($page, $data);
    }
    public function sendMessage(){
        if(isset($_POST['message'])){
            $ticketData = $this->model->getRowData('support_ticket',['id'=>$_POST['ticket_id']]);
            $user_id = $ticketData['user_id'];
            $ticketId = $ticketData['ticket_id'];
            $array = array(
                'ticket_id' => $_POST['ticket_id'],
                'user_id' => $user_id,
                'usertype' => 'admin',
                'message' =>  $_POST['message'],
            );
            if($this->model->add('support_ticket_chat',$array))
            {
                $noti_array = array(
                    'to' => 'user',
                    'title' =>  'There is new response in support ticket',
                    'description' => $_POST['message'],
                    'user_id' => $user_id,
                );
                if($this->model->add('notifications',$noti_array)){
                    echo json_encode(['return'=>true,'msg'=>'Message sent successfully']);
                }
               
            }
        }
    }
    public function updateTicketInfo(){
        if(isset($_POST['type'])){
            if($_POST['type'] == 'status'){
                if($this->model->edit('support_ticket',['status'=>$_POST['status']],['id'=>$_POST['ticket_id']]))
                {
                    echo json_encode(['return'=>true,'msg'=>'Updated successfully']);
                }
            }else if($_POST['type'] == 'category'){
                if($this->model->edit('support_ticket',['category'=>$_POST['category']],['id'=>$_POST['ticket_id']]))
                {
                    echo json_encode(['return'=>true,'msg'=>'Updated successfully']);
                }
            }
        }
    }
	
   
}
