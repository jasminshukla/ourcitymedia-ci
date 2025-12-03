<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function generateOtp(){
		if(isset($_POST['mobile']) && $_POST['mobile']!==''){
			$check_existing_record = $this->model->getRowData('user',['mobile'=>$_POST['mobile']]);
            $otp=mt_rand(100000, 999999);
            if($check_existing_record){
                if($check_existing_record['is_suspended'] == 0){
                    if($_POST['mobile']!=='+918888888888' && $_POST['mobile']!=='8888888888')
                    {
                        if($this->model->edit('user',['otp'=>$otp],['id'=>$check_existing_record['id']]))
                        {
                            if($this->model->send_otp($_POST['mobile'],$otp))
                            {
                                echo json_encode(['return'=>true,'msg'=>'Otp sent']);
                            }                        
                        }
                        else
                        {
                            echo json_encode(['return'=>false,'msg'=>'Otp could not be generated.']);
                        }
                    }
                    else{
                        // if($this->model->send_otp($_POST['mobile'],$otp))
                        // {
                            echo json_encode(['return'=>true,'msg'=>'Otp sent to your mobile']);
                        // }
                    }
                }else{
                        echo json_encode(['return'=>false,'msg'=>'You have requested deleting your account so you are not able to access this account!']);
                }
            }
            else
            {
                if($this->model->add('user',['mobile'=>$_POST['mobile'],'otp'=>$otp]))
                {
                    if($this->model->send_otp($_POST['mobile'],$otp))
                    {
                        echo json_encode(['return'=>true,'msg'=>'Otp sent']);
                    }
                }
            }
		}
		else
		{
            echo json_encode(['return'=>false,'msg'=>'Mobile number not received']);
		}
	}
	public function verifyOtp(){
		if(isset($_POST['mobile']) && $_POST['mobile']!=='' && isset($_POST['otp']) && $_POST['otp']!==''){
			$countRecord = $this->model->countData('user',['mobile'=>$_POST['mobile'],'otp'=>$_POST['otp']]);
            $countSubmittedRecord = $this->model->countData('user',['mobile'=>$_POST['mobile'],'fullname!='=>'']);
            if($countSubmittedRecord == 0)
            {
                $exist = 'no';
            }
            else
            {
                $exist = 'yes';
            }
            if($countRecord !== 0)
            {
                $userData = $this->model->getRowData('user',['mobile'=>$_POST['mobile']]);
                
                echo json_encode(['return'=>true,'msg'=>'Otp verified','is_exist'=>$exist,'user_id'=>$userData['id'],'api_key'=>get_setting()['api_key']]);
            }
            else
            {
                echo json_encode(['return'=>false,'msg'=>'Incorrect otp']);
            }
		}
		else
		{
            echo json_encode(['return'=>false,'msg'=>'Mobile,otp are required']);
		}
	}
	public function submitRegister()
	{
        if(isset($_POST['fullname']) && $_POST['fullname'] !== '' && isset($_POST['email']) && $_POST['email'] !== '')
        {
            $countData = '';
            if(isset($_POST['mobile']) && $_POST['mobile'] !== '')
            {
                $userData = $this->model->getRowData('user',['mobile'=>$_POST['mobile']]);
                if($_POST['email'] !== '')
                {
                    $countData = $this->model->countData('user',['emailid'=>$_POST['email']]);
                }
                if($countData > 0 && $countData !== '')
                {
                    echo json_encode(['return'=>false,'msg'=>'Email already exist!!']);
                }
                else
                {
                    $array = array(
                        'fullname' => $_POST['fullname'],
                        'emailid' => $_POST['email'],
                        'mobile' => $_POST['mobile'],
                    );
                    if($this->model->edit('user',$array,['id'=>$userData['id']]))
                    {
                        $this->session->set_userdata(array('user_mobile' => $userData['mobile'],'user_logged_in'=>TRUE,'user_id'=>$userData['id']) );
                        echo json_encode(['return'=>true,'msg'=>'Logged in Successfully','user_id'=>$userData['id'],'api_key'=>get_setting()['api_key']]);
                    }
                }
            }
            else
            {
                echo json_encode(['return'=>false,'msg'=>'`mobile` is required']);
            }
            
        }
        else
        {
            echo json_encode(['return'=>false,'msg'=>'Name and Email id are required']);
        }
        
	}
	public function UserLogin()
	{
        if(isset($_POST['mobile']) && $_POST['mobile'] !== '')
        {
            $userData = $this->model->getRowData('user',['mobile'=>$_POST['mobile']]);
            $this->session->set_userdata(array('user_mobile' => $userData['mobile'],'user_logged_in'=>TRUE,'user_id'=>$userData['id']) );
            echo json_encode(['return'=>true,'msg'=>'Logged in Successfully','user_id'=>$userData['id'],'api_key'=>get_setting()['api_key']]);
        }
        else
        {
            echo json_encode(['return'=>false,'msg'=>'mobile is required']);
        }
        
	}
    public function deleteUser()
	{
        if(isset($_POST['user_id']) && $_POST['user_id'] !== '')
        {
            $userData = $this->model->getRowData('user',['id'=>$_POST['user_id']]);
            $array = array(
                'user_id' =>$_POST['user_id'],
                'name' =>$userData['fullname'],
                'mobile' =>$userData['mobile'],
                'reason' =>$_POST['reason'],
            );
            if($this->model->add('user_delete_reason',$array)){
                $this->model->deleteData('event_attendee',['user_id'=>$_POST['user_id']]);
                $this->model->deleteData('event_payments',['user_id'=>$_POST['user_id']]);
                $this->model->deleteData('saved_event',['user_id'=>$_POST['user_id']]);
                $this->model->deleteData('saved_news',['user_id'=>$_POST['user_id']]);
                $this->model->deleteData('user_reaction',['user_id'=>$_POST['user_id']]);
                $this->model->deleteData('user',['id'=>$_POST['user_id']]);
                $this->session->unset_userdata(array('user_logged_in','user_mobile','user_id'));
                echo json_encode(['return'=>true,'msg'=>'Account Deleted Successfully']);
            }
        }
        else
        {
            echo json_encode(['return'=>false,'msg'=>'user_id is required']);
        }
        
	}
	    
}
