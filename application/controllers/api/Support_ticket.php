<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Support_ticket extends CI_Controller {

    public function supportTickets()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
				if(isset($_REQUEST['user_id']) && $_REQUEST['user_id']!=='')
	    		{	
					$response = [];
					$list = $this->model->getResultData('support_ticket',['user_id'=>$_REQUEST['user_id']]);
					foreach($list as $val){
						if($val['status'] == '1'){
							$status = 'Open';
						}else if($val['status'] == '2'){
							$status = 'In Progress';
						}else if($val['status'] == '0'){
							$status = 'Closed';
						}
						$array = array(
							'id' => $val['id'],
							'ticket_id' => $val['ticket_id'],
							'user_id' => $val['user_id'],
							'subject' => $val['subject'],
							'category' => $val['category'],
							'problem' => $val['problem'],
							'status' => $status,
							'datetime' => date('d-m-Y h:i A',strtotime($val['created'])),
						);
						array_push($response,$array);
					}
					
					echo json_encode(['return'=>true,'list'=>$response]);
				}
				else
				{
					echo json_encode(['return'=>false,'msg'=>'user_id is required']);
				}
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
	public function addSupportTicket()
    {
        if(isset($_POST['api_key']) && $_POST['api_key']!=='')
	    {
    	    if($_POST['api_key'] == get_setting()['api_key'])
    	    {
				if(isset($_POST['user_id']) && $_POST['user_id']!=='')
	    		{	
					if(isset($_POST['subject']) && isset($_POST['category']) && isset($_POST['problem']))
	    			{
						if($this->model->countData('support_ticket',[]) > 0){
							$number = $this->model->getRowData('support_ticket',[],null,'id','DESC')['id'] + 1;
							$number = sprintf('%03d',$number);
							$ticket_id = 'STC'.$number;
						}else{
							$ticket_id = 'STC'.sprintf('%03d',1);
						}
						$array = array(
							'user_id' =>  $_POST['user_id'],
							'subject' => $_POST['subject'],
							'category' => $_POST['category'],
							'problem' => $_POST['problem'],
							'ticket_id' => $ticket_id,
						);
						if($this->model->add('support_ticket',$array))
						{
							echo json_encode(['return'=>true,'msg'=>'Added successfully..']);
						}
					}else
					{
						echo json_encode(['return'=>false,'msg'=>'`subject`,`category`,`problem` is required']);
					}
				}
				else
				{
					echo json_encode(['return'=>false,'msg'=>'user_id is required']);
				}
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
	public function supportTicketConversation()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
				if(isset($_REQUEST['user_id']) && $_REQUEST['user_id']!=='' && isset($_REQUEST['ticket_id']) && $_REQUEST['ticket_id']!=='')
	    		{	
					$response = [];
					$list =$this->support_ticket_model->getSupportTicketChatResultData($_REQUEST['ticket_id'],$_REQUEST['user_id']);
					foreach($list as $val){
						if($val['status'] == 1){
							$status = 'Open';
						}else if($val['status'] == 0){
							$status = 'Closed';
						}else if($val['status'] == 2){
							$status = 'In progress';
						}
						$array = array(
							'id' => $val['id'],
							'primary_ticket_id' => $val['tid'],
							'ticket_id' => $val['ticket_id'],
							'user_id' => $val['user_id'],
							'usertype' => $val['usertype'],
							'message' => $val['message'],
							'subject' => $val['subject'],
							'category' => $val['category'],
							'problem' => $val['problem'],
							'status' => $status,
							'datetime' => date('d-m-Y h:i A',strtotime($val['created'])),
						);
						array_push($response,$array);
					}
					
					echo json_encode(['return'=>true,'list'=>$response]);
				}
				else
				{
					echo json_encode(['return'=>false,'msg'=>'`user_id`,`ticket_id` is required']);
				}
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
	public function replyToConversation()
    {
        if(isset($_POST['api_key']) && $_POST['api_key']!=='')
	    {
    	    if($_POST['api_key'] == get_setting()['api_key'])
    	    {
				if(isset($_POST['user_id']) && $_POST['user_id']!=='' && isset($_POST['ticket_id']) && $_POST['ticket_id']!=='' && isset($_POST['message']) && $_POST['message']!=='')
	    		{	
					$ticketData = $this->model->getRowData('support_ticket',['id'=>$_POST['ticket_id']]);
					$array = array(
						'ticket_id' => $_POST['ticket_id'],
						'user_id' => $_POST['user_id'],
						'usertype' => 'user',
						'message' => $_POST['message'],
					);
					if($ticketData){
					    $ticketStatus = $ticketData['status'];
						// if($ticketStatus == '2'){
							if($this->model->add('support_ticket_chat',$array))
							{
								echo json_encode(['return'=>true,'msg'=>'Added successfully..']);
							}
						// }else
						// {
						// 	echo json_encode(['return'=>false,'msg'=>'ticket status is not in progress']);
						// }
					}else
					{
						echo json_encode(['return'=>false,'msg'=>'ticket not found!']);
					}
					
					
				}
				else
				{
					echo json_encode(['return'=>false,'msg'=>'`user_id`,`ticket_id`,`message` is required']);
				}
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }

}
